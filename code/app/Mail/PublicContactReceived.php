<?php

namespace App\Mail;

use App\Models\PublicContactSubmission;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PublicContactReceived extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public PublicContactSubmission $submission) {}

    public function build(): self
    {
        return $this->subject('Ristora.app · New contact request · ' . $this->submission->subject)
            ->replyTo($this->submission->email, $this->submission->name)
            ->view('emails.public-contact-received');
    }
}
