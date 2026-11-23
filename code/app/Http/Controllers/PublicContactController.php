<?php

namespace App\Http\Controllers;

use App\Mail\PublicContactReceived;
use App\Models\PublicContactSubmission;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class PublicContactController extends Controller
{
    private const LOCALES = ['it', 'en', 'de', 'gr'];

    public function show(string $locale): View
    {
        $this->locale($locale);

        return view('public-contact.show', compact('locale'));
    }

    public function store(Request $request, string $locale): RedirectResponse
    {
        $this->locale($locale);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email:rfc', 'max:254'],
            'phone' => ['nullable', 'string', 'max:40'],
            'company' => ['nullable', 'string', 'max:180'],
            'subject' => ['required', 'string', 'max:180'],
            'message' => ['required', 'string', 'min:10', 'max:10000'],
            'privacy' => ['accepted'],
            'website' => ['nullable', 'max:0'],
        ]);
        unset($data['privacy'], $data['website']);
        $submission = PublicContactSubmission::create($data + ['locale' => $locale]);

        try {
            Mail::to(config('public_contact.recipient'))->send(new PublicContactReceived($submission));
            $submission->update(['emailed_at' => now()]);
        } catch (\Throwable $exception) {
            report($exception);
            $submission->update(['mail_error' => mb_substr($exception->getMessage(), 0, 5000)]);
        }

        return redirect()->route('contact.show', $locale)->with('contact_sent', true);
    }

    private function locale(string $locale): void
    {
        abort_unless(in_array($locale, self::LOCALES, true), 404);
        app()->setLocale($locale);
    }
}
