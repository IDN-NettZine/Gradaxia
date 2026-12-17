<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class CampusEmailOtpMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $otp
    ) {
    }

    public function build(): static
    {
        return $this->subject('Kode Verifikasi Email - Gradexia')
            ->view('emails.campus-email-otp');
    }
}
