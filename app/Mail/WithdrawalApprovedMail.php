<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class WithdrawalApprovedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user_name;
    public $amount;
    public $campaign_title;
    public $request_date;
    public $gross_amount;
    public $platform_fee;
    public $fee_percent;
    public $net_amount;
    public $bank_name;
    public $account_number;
    public $account_holder;

    /**
     * Create a new message instance.
     */
    public function __construct($data)
    {
        $this->user_name = $data['user_name'];
        $this->amount = $data['amount'];
        $this->campaign_title = $data['campaign_title'];
        $this->request_date = $data['request_date'];
        $this->gross_amount = $data['gross_amount'];
        $this->platform_fee = $data['platform_fee'];
        $this->fee_percent = $data['fee_percent'] ?? 5;
        $this->net_amount = $data['net_amount'];
        $this->bank_name = $data['bank_name'];
        $this->account_number = $data['account_number'];
        $this->account_holder = $data['account_holder'];
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '✅ Withdrawal Approved - Funds Being Processed',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.withdrawal_approved',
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
