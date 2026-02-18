<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class RecurringSubscriptionCreatedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $donor_name;
    public $amount;
    public $interval;
    public $cause;
    public $first_payment_date;
    public $next_billing_date;
    public $subscription_id;
    public $annual_amount;
    public $lives_impacted;
    public $meals_provided;
    public $dashboard_url;
    public $manage_url;
    public $contact_url;

    /**
     * Create a new message instance.
     */
    public function __construct($data)
    {
        $this->donor_name = $data['donor_name'];
        $this->amount = $data['amount'];
        $this->interval = $data['interval'];
        $this->cause = $data['cause'] ?? null;
        $this->first_payment_date = $data['first_payment_date'];
        $this->next_billing_date = $data['next_billing_date'];
        $this->subscription_id = $data['subscription_id'];
        $this->annual_amount = $data['annual_amount'];
        $this->lives_impacted = $data['lives_impacted'];
        $this->meals_provided = $data['meals_provided'];
        $this->dashboard_url = $data['dashboard_url'] ?? url('/user/recurring-donations');
        $this->manage_url = $data['manage_url'] ?? url('/user/recurring-donations');
        $this->contact_url = $data['contact_url'] ?? url('/contact');
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '🎉 Welcome to Monthly Giving!',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.recurring_subscription_created',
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
