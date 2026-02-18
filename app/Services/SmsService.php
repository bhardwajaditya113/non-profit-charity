<?php

namespace App\Services;

use Exception;
use Illuminate\Support\Facades\Log;

/**
 * SMS Notification Service
 * Supports multiple providers: Twilio, Nexmo/Vonage, SNS
 */
class SmsService
{
    private $provider;
    private $client;

    public function __construct()
    {
        $this->provider = config('services.sms.provider', 'twilio');
        $this->initializeProvider();
    }

    /**
     * Initialize SMS provider client
     */
    private function initializeProvider()
    {
        switch ($this->provider) {
            case 'twilio':
                if (class_exists('\Twilio\Rest\Client')) {
                    $sid = config('services.twilio.sid');
                    $token = config('services.twilio.token');
                    if ($sid && $token) {
                        $this->client = new \Twilio\Rest\Client($sid, $token);
                    }
                }
                break;

            case 'nexmo':
            case 'vonage':
                // Vonage/Nexmo implementation
                // Can be added when needed: composer require vonage/client
                break;

            case 'sns':
                // AWS SNS implementation
                // Can be added when needed: composer require aws/aws-sdk-php
                break;
        }
    }

    /**
     * Send SMS notification
     */
    public function send($to, $message)
    {
        try {
            if (!$this->client) {
                Log::warning('SMS service not configured. Skipping SMS: ' . $message);
                return false;
            }

            switch ($this->provider) {
                case 'twilio':
                    return $this->sendViaTwilio($to, $message);

                default:
                    Log::warning('Unsupported SMS provider: ' . $this->provider);
                    return false;
            }
        } catch (Exception $e) {
            Log::error('SMS sending failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Send SMS via Twilio
     */
    private function sendViaTwilio($to, $message)
    {
        $from = config('services.twilio.from');
        
        $response = $this->client->messages->create($to, [
            'from' => $from,
            'body' => $message
        ]);

        Log::info('SMS sent via Twilio', [
            'to' => $to,
            'sid' => $response->sid,
            'status' => $response->status
        ]);

        return $response->sid;
    }

    /**
     * Send donation notification SMS
     */
    public function sendDonationNotification($phone, $campaignTitle, $amount)
    {
        $message = "New donation received! $$amount donated to '$campaignTitle'. Thank you for using our platform!";
        return $this->send($phone, $message);
    }

    /**
     * Send campaign approval SMS
     */
    public function sendCampaignApprovalNotification($phone, $campaignTitle)
    {
        $message = "Great news! Your campaign '$campaignTitle' has been approved and is now live. Start sharing!";
        return $this->send($phone, $message);
    }

    /**
     * Send withdrawal approval SMS
     */
    public function sendWithdrawalApprovalNotification($phone, $amount, $campaignTitle)
    {
        $message = "Your withdrawal request for $$amount from '$campaignTitle' has been approved. Funds will arrive in 3-5 business days.";
        return $this->send($phone, $message);
    }

    /**
     * Send OTP/verification code
     */
    public function sendVerificationCode($phone, $code)
    {
        $message = "Your verification code is: $code. Valid for 10 minutes. Do not share this code.";
        return $this->send($phone, $message);
    }

    /**
     * Send recurring donation reminder
     */
    public function sendRecurringDonationReminder($phone, $amount, $nextBillingDate)
    {
        $message = "Reminder: Your monthly donation of $$amount will be processed on $nextBillingDate. Thank you for your continued support!";
        return $this->send($phone, $message);
    }

    /**
     * Format phone number (basic formatting)
     */
    public function formatPhoneNumber($phone)
    {
        // Remove all non-numeric characters
        $phone = preg_replace('/[^0-9]/', '', $phone);

        // Add country code if not present (default to US +1)
        if (strlen($phone) === 10) {
            $phone = '+1' . $phone;
        } elseif (!str_starts_with($phone, '+')) {
            $phone = '+' . $phone;
        }

        return $phone;
    }

    /**
     * Validate phone number
     */
    public function isValidPhoneNumber($phone)
    {
        $formatted = $this->formatPhoneNumber($phone);
        // Basic validation: must start with + and have 10-15 digits
        return preg_match('/^\+[1-9]\d{9,14}$/', $formatted);
    }

    /**
     * Check if SMS service is enabled
     */
    public function isEnabled()
    {
        return !empty($this->client) && config('services.sms.enabled', false);
    }
}
