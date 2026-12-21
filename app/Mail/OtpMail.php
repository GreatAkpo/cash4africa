<?php
namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OtpMail extends Mailable {
    use Queueable, SerializesModels;

    public function __construct(
        public string $otp,
        public string $firstName,
        public string $mode
    ) {}

    public function envelope(): Envelope {
        $subject = $this->mode === 'login'
            ? 'Your Cash4Africa sign-in code'
            : 'Verify your Cash4Africa account';
        return new Envelope(subject: $subject);
    }

    public function content(): Content {
        return new Content(
            view: 'emails.otp',
            with: ['logoCid' => 'cash4africa-logo'],
        );
    }

    public function attachments(): array {
        return [
            \Illuminate\Mail\Mailables\Attachment::fromPath(public_path('assets/img/cash4africa-logo.png'))
                ->as('cash4africa-logo.png')
                ->withMime('image/png')
                ->inline('cash4africa-logo'),
        ];
    }
}
