<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewDonationNotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public $campaign_owner;
    public $campaign_title;
    public $amount;
    public $donor_name;
    public $is_anonymous;
    public $message;
    public $total_raised;
    public $goal;
    public $progress;
    public $donors_count;
    public $campaign_url;

    /**
     * Create a new message instance.
     */
    public function __construct($data)
    {
        $this->campaign_owner = $data['campaign_owner'];
        $this->campaign_title = $data['campaign_title'];
        $this->amount = $data['amount'];
        $this->donor_name = $data['donor_name'] ?? 'Anonymous';
        $this->is_anonymous = $data['is_anonymous'] ?? false;
        $this->message = $data['message'] ?? null;
        $this->total_raised = $data['total_raised'];
        $this->goal = $data['goal'];
        $this->progress = $data['progress'];
        $this->donors_count = $data['donors_count'];
        $this->campaign_url = $data['campaign_url'];
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '💰 New Donation Received for Your Campaign!',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.new_donation_notification',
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
