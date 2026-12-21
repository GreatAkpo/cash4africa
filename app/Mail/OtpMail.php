<?php
namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Symfony\Component\Mime\Part\DataPart;
use Symfony\Component\Mime\Part\Multipart\RelatedPart;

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
        $this->withSymfonyMessage(function ($msg) {
            $htmlPart  = $msg->getBody();
            $logoPart  = (new DataPart(
                file_get_contents(public_path('assets/img/cash4africa-logo.png')),
                'cash4africa-logo.png',
                'image/png'
            ))->asInline();
            $msg->setBody(new RelatedPart($htmlPart, $logoPart));
        });

        return new Content(view: 'emails.otp');
    }
}
