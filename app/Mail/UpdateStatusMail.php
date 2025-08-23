<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class UpdateStatusMail extends Mailable
{
    use Queueable, SerializesModels;
    public $user;
    public $newStatus;
    /**
     * Create a new message instance.
     */
    public function __construct($user, $newStatus)
    {
        $this->user = $user;
        $this->newStatus = $newStatus;
    }
    public function build()
    {
        return $this->subject('Cập nhật trạng thái tài khoản')
            ->view('emails.update_status');
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Update Status Mail',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.update_status',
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
