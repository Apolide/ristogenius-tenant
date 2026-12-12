<?php

namespace App\Services\Fiscal;

use App\Contracts\Fiscal\FiscalProvider;
use App\Models\FiscalDocument;
use App\Models\FiscalOperation;
use App\Support\UiLabels;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class FiscalOperationRunner
{
    public function __construct(private FiscalProvider $provider) {}

    public function run(string $resource, string $action, callable $prepare, callable $apply): FiscalOperation
    {
        $this->provider->assertAvailable();
        try {
            $operation = DB::transaction(function () use ($resource, $action, $prepare) {
                $operation = FiscalOperation::create(['resource_key' => $resource, 'active_key' => $resource, 'action' => $action,
                    'user_id' => auth()->id(), 'request' => []]);
                $operation->update(['request' => $prepare($operation)]);

                return $operation->fresh();
            });
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages(['fiscal' => $this->conflictMessage($resource, $action)]);
        }
        try {
            $result = $this->provider->execute($action, $operation->request, $operation->id);
        } catch (FiscalFailure $error) {
            $this->failure($operation, $error->uncertain, $error->getMessage());
            throw ValidationException::withMessages(['fiscal' => $error->getMessage()]);
        } catch (\Throwable $error) {
            // Unexpected transport/decoding failures must never unlock a write.
            $this->failure($operation, true, __('fiscal.messages.outcome_unavailable_check_the_fiscal_service'));
            throw ValidationException::withMessages(['fiscal' => __('fiscal.messages.unavailable_outcome_blocks_fiscal_operation')]);
        }
        // A durable response also covers a crash between the API reply and local commit.
        $operation->update(['response' => $result, 'status' => 'received']);
        try {
            DB::transaction(function () use ($operation, $result, $apply) {
                $locked = FiscalOperation::lockForUpdate()->findOrFail($operation->id);
                $apply($result, $locked);
                $locked->update(['status' => 'succeeded', 'active_key' => null, 'error' => null]);
            });
        } catch (\Throwable $error) {
            $this->failure($operation, true, __('fiscal.messages.response_received_local_reconciliation_required'));
            throw ValidationException::withMessages(['fiscal' => __('fiscal.messages.response_received_reconciliation_pending')]);
        }

        return $operation->fresh();
    }

    private function conflictMessage(string $resource, string $action): string
    {
        $operation = FiscalOperation::where('active_key', $resource)->first();
        if (! $operation) {
            return __('fiscal.messages.resource_operation_already_exists');
        }

        $document = FiscalDocument::find($operation->fiscal_document_id);
        $details = UiLabels::code($operation->action, 'actions');
        if ($document) {
            $type = match ($document->type) {
                'sale' => $document->document_kind,
                'credit' => 'credit_note',
                default => $document->type,
            };
            $details = UiLabels::code($type, 'types').' · '.number_format($document->total_cents / 100, 2, ',', '.').' €';
        }

        $message = __('fiscal.messages.operation_blocked', [
            'action' => UiLabels::code($action, 'actions'),
            'details' => $details,
            'date' => $operation->created_at->format('d/m/Y H:i'),
            'status' => UiLabels::code($operation->status),
        ]);

        if ($document?->order_id) {
            if (auth()->user()?->hasRole('admin') && SandboxReceiptRecovery::eligible($operation, $document)) {
                request()->attributes->set('fiscalRecoveryLinks', [$message => route('settings.fiscal').'#operation-'.$operation->id]);
            }
            request()->attributes->set('fiscalConflictLinks', [$message => route('cash-desk.fiscal', $document->order_id).'#document-'.$document->id]);
        }

        return $message;
    }

    private function failure(FiscalOperation $operation, bool $uncertain, string $message): void
    {
        DB::transaction(function () use ($operation, $uncertain, $message) {
            $operation->update(['status' => $uncertain ? 'unknown' : 'rejected', 'error' => mb_substr($message, 0, 255),
                'active_key' => $uncertain ? $operation->resource_key : null]);
            if ($operation->fiscal_document_id) {
                FiscalDocument::whereKey($operation->fiscal_document_id)->update(['status' => $uncertain ? 'unknown' : 'rejected']);
            }
        });
    }
}
