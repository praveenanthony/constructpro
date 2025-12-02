<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ResetPasswordMail extends Mailable
{
    use Queueable, SerializesModels;

    public $otp;
    public $resetLink;

    /**
     * Create a new message instance.
     */
    public function __construct($otp, $resetLink)
    {
        $this->otp = $otp;
        $this->resetLink = $resetLink;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject('Password Reset Request')
                    ->view('emails.reset-password')
                    ->with([
                        'otp' => $this->otp,
                        'resetLink' => $this->resetLink,
                    ]);
    }
}
