<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class DonationReceiptMail extends Mailable
{
    use Queueable, SerializesModels;

    public $donor_name;
    public $amount;
    public $transaction_id;
    public $date;
    public $campaign_title;
    public $payment_method;
    public $platform_fee;
    public $impact_message;
    public $message;
    public $campaign_url;
    public $campaign_creator;

    /**
     * Create a new message instance.
     */
    public function __construct($data)
    {
        $this->donor_name = $data['donor_name'];
        $this->amount = $data['amount'];
        $this->transaction_id = $data['transaction_id'];
        $this->date = $data['date'];
        $this->campaign_title = $data['campaign_title'];
        $this->payment_method = $data['payment_method'];
        $this->platform_fee = $data['platform_fee'] ?? 0;
        $this->impact_message = $data['impact_message'] ?? null;
        $this->message = $data['message'] ?? null;
        $this->campaign_url = $data['campaign_url'];
        $this->campaign_creator = $data['campaign_creator'];
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '❤️ Thank You - Donation Receipt',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.donation_receipt',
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
