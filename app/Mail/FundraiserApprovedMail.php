<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class FundraiserApprovedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user_name;
    public $campaign_title;
    public $goal_amount;
    public $category;
    public $campaign_url;
    public $settings_url;

    /**
     * Create a new message instance.
     */
    public function __construct($data)
    {
        $this->user_name = $data['user_name'];
        $this->campaign_title = $data['campaign_title'];
        $this->goal_amount = $data['goal_amount'];
        $this->category = $data['category'];
        $this->campaign_url = $data['campaign_url'];
        $this->settings_url = $data['settings_url'] ?? url('/user/settings');
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '🎉 Your Fundraiser Has Been Approved!',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.fundraiser_approved',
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
