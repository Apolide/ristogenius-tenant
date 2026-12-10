<?php

namespace App\Services\Shopping;

use App\Models\ShoppingDocument;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Throwable;

class SupplierDelivery
{
    public const CHANNELS = ['email' => true, 'whatsapp' => false, 'sms' => false];

    public function link(ShoppingDocument $document): string
    {
        return $document->kind === 'order'
            ? URL::signedRoute('shopping.public.order', ['uuid' => $document->order->uuid, 'key' => $document->link_key])
            : URL::signedRoute('shopping.public.receipt', ['uuid' => $document->uuid, 'key' => $document->link_key]);
    }

    public function email(ShoppingDocument $document, ?string $recipient = null): void
    {
        $recipient ??= $document->recipient;
        $claimed = ShoppingDocument::whereKey($document->id)
            ->where(fn ($query) => $query->whereIn('email_status', ['pending', 'failed'])
                ->orWhere(fn ($query) => $query->where('email_status', 'sending')->where('updated_at', '<', now()->subMinutes(15))))
            ->update(['email_status' => 'sending', 'recipient' => $recipient]);

        if (!$claimed) {
            return;
        }

        $order = $document->order;
        $subject = $document->kind === 'order'
            ? "Ordine #{$order->id} · {$order->requester['name']}"
            : "Ricezione ordine #{$order->id} · {$order->requester['name']}";

        try {
            $body = "Buongiorno {$order->supplier_name},\n\n";
            if ($document->kind === 'order') {
                $body .= "È stato confermato un nuovo ordine.\n";
            } else {
                $issues = collect($document->receipt)->filter(fn ($row) => $row['damaged'] || $row['note'] || $row['missing']);
                $body .= "È stata registrata una ricezione.\n";
                foreach ($issues as $row) {
                    $body .= "{$order->lines[$row['line']]['name']}: mancanti {$row['missing']}, danneggiati {$row['damaged']}. {$row['note']}\n";
                }
            }

            $body .= "\nConsulta il documento:\n" . $this->link($document);
            $sent = Mail::raw($body, fn ($message) => $message->to($recipient)->subject(str_replace(["\r", "\n"], ' ', $subject)));
            if (!$sent) {
                $document->update(['email_status' => 'failed']);

                return;
            }
        } catch (Throwable $exception) {
            $document->update(['email_status' => 'failed']);
            report($exception);

            return;
        }

        $document->update(['email_status' => 'sent']);
    }
}
