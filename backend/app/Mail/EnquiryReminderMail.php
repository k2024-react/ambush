<?php

namespace App\Mail;

use App\Models\Enquiry;
use Illuminate\Bus\Queueable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class EnquiryReminderMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Collection $enquiries, public int $thresholdDays)
    {
        $this->enquiries->load('product');
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $count = $this->enquiries->count();

        return new Envelope(
            subject: "SLA Reminder: {$count} enquiry".($count === 1 ? '' : 'ies').' pending',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'emails.enquiries.reminder',
            with: [
                'enquiries' => $this->enquiries,
                'thresholdDays' => $this->thresholdDays,
            ],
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
