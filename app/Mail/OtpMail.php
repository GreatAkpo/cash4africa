<?php
namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OtpMail extends Mailable {
    use Queueable, SerializesModels;

    public function __construct(
        public string $otp,
        public string $firstName,
        public string $mode
    ) {}

    public function build(): static {
        $subject = $this->mode === 'login'
            ? 'Your Cash4Africa sign-in code'
            : 'Verify your Cash4Africa account';

        $logoCid = $this->embedData(
            file_get_contents(public_path('assets/img/cash4africa-logo.png')),
            'cash4africa-logo.png',
            'image/png'
        );

        return $this
            ->subject($subject)
            ->view('emails.otp', ['logoCid' => $logoCid]);
    }
}
