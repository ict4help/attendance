<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PayslipMail extends Mailable
{
    use Queueable, SerializesModels;

    public $filePath;
    public $user;
    public $month;
    public $year;

    /**
     * Create a new message instance.
     */
    public function __construct($filePath, $user, $month, $year)
    {
        //
        $this->filePath = $filePath;
        $this->user = $user;
        $this->month = $month;
        $this->year = $year;
    }

    public function build()
    {
        return $this->subject("Payslip {$this->month}/{$this->year}")
            ->view('emails.payslip')
            ->attach($this->filePath, [
                'as' => 'payslip.pdf',
                'mime' => 'application/pdf',
            ]);
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Payslip Mail',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'view.name',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
