<?php

namespace App\Services\Fiscal;

use App\Models\FiscalDocument;
use App\Models\FiscalOperation;
use Illuminate\Support\Facades\DB;

class SandboxReceiptRecovery
{
    public function __construct(private FiscalSetupService $setup) {}

    public static function eligible(FiscalOperation $operation, FiscalDocument $document): bool
    {
        return config('fiscal.environment') === 'sandbox'
            && config('fiscal.provider') === 'openapi'
            && $document->environment === 'sandbox' && $document->provider === 'openapi'
            && $document->document_kind === 'receipt' && $document->type === 'sale'
            && $document->status === 'unknown' && $document->remote_id === null
            && $operation->fiscal_document_id === $document->id
            && $operation->action === 'issue' && $operation->status === 'unknown'
            && $operation->active_key === 'store:'.$document->fiscal_store_id
            && $operation->getRawOriginal('response') === null;
    }

    public function confirm(string $id): void
    {
        $this->setup->admin();
        $operation = FiscalOperation::findOrFail($id);
        $document = FiscalDocument::findOrFail($operation->fiscal_document_id);
        $error = __('fiscal.messages.recovery_unavailable');
        $this->setup->check(self::eligible($operation, $document), $error);
        $this->setup->check($operation->updated_at->lt(now()->subSeconds((int) config('fiscal.openapi.timeout') + 15)),
            __('fiscal.messages.operation_still_in_progress_wait_before_checking'));

        $request = $operation->request;
        $reference = $request['reference'] ?? null;
        $this->setup->check(filled($reference) && $reference === ($document->snapshot['reference'] ?? null)
            && filled($request['store_id'] ?? null) && filled($request['fiscal_id'] ?? null)
            && $request['fiscal_id'] === $document->fiscal_id, $error);

        // Query the original remote store, even if the workstation has changed.
        $seen = [];
        for ($skip = 0; ; $skip += 100) {
            $this->setup->check($skip <= 1000000, $error);
            $rows = $this->setup->read('receipts', [
                'fiscal_id' => $request['fiscal_id'], 'store_id' => $request['store_id'], 'skip' => $skip,
            ])['documents'] ?? null;
            $this->setup->check(is_array($rows) && array_is_list($rows), $error);
            foreach ($rows as $row) {
                $this->setup->check(filled($row['id'] ?? null) && !isset($seen[$row['id']])
                    && filled($row['additional_text'] ?? null), $error);
                $seen[$row['id']] = true;
                $this->setup->check($row['additional_text'] !== $reference, __('fiscal.messages.receipt_found'));
            }
            if (count($rows) < 100) {
                break;
            }
        }

        DB::transaction(function () use ($operation, $document, $error, $seen) {
            $locked = FiscalOperation::lockForUpdate()->findOrFail($operation->id);
            $receipt = FiscalDocument::lockForUpdate()->findOrFail($document->id);
            $this->setup->check(self::eligible($locked, $receipt), $error);
            // Reuse the retryable document state and keep the original failed call intact.
            $receipt->update(['status' => 'rejected']);
            $locked->update(['active_key' => null, 'status' => 'not_issued', 'response' => [
                'confirmed_by' => auth()->id(), 'confirmed_at' => now()->toIso8601String(),
                'sandbox_receipts_checked' => count($seen),
            ]]);
        });
    }
}
