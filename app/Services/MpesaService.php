<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Exception;

class MpesaService
{
    protected $consumerKey;
    protected $consumerSecret;
    protected $businessShortCode;
    protected $passKey;
    protected $callbackUrl;
    protected $sandboxUrl = 'https://sandbox.safaricom.co.ke';
    protected $productionUrl = 'https://api.safaricom.co.ke';
    protected $baseUrl;

    public function __construct()
    {
        $this->consumerKey = config('services.mpesa.consumer_key');
        $this->consumerSecret = config('services.mpesa.consumer_secret');
        $this->businessShortCode = config('services.mpesa.business_short_code');
        $this->passKey = config('services.mpesa.pass_key');
        $this->callbackUrl = config('services.mpesa.callback_url');
        $this->baseUrl = config('app.env') === 'production' ? $this->productionUrl : $this->sandboxUrl;
    }

    /**
     * Get access token from M-Pesa API
     */
    public function getAccessToken()
    {
        try {
            $auth = base64_encode("{$this->consumerKey}:{$this->consumerSecret}");
            
            $response = Http::withHeaders([
                'Authorization' => "Basic {$auth}",
            ])->get("{$this->baseUrl}/oauth/v1/generate?grant_type=client_credentials");

            if ($response->successful()) {
                return $response->json()['access_token'];
            }

            throw new Exception('Failed to generate access token');
        } catch (Exception $e) {
            Log::error('M-Pesa Access Token Error: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Initiate STK Push (Lipa Na M-Pesa Online)
     */
    public function initiateSTKPush($phoneNumber, $amount, $accountReference, $transactionDescription)
    {
        try {
            $token = $this->getAccessToken();
            
            // Format phone number to 254XXXXXXXXX format
            $phoneNumber = $this->formatPhoneNumber($phoneNumber);
            
            // Generate timestamp and password
            $timestamp = now()->format('YmdHis');
            $password = base64_encode($this->businessShortCode . $this->passKey . $timestamp);

            $response = Http::withHeaders([
                'Authorization' => "Bearer {$token}",
                'Content-Type' => 'application/json',
            ])->post("{$this->baseUrl}/mpesa/stkpush/v1/processrequest", [
                'BusinessShortCode' => $this->businessShortCode,
                'Password' => $password,
                'Timestamp' => $timestamp,
                'TransactionType' => 'CustomerPayBillOnline',
                'Amount' => (int) $amount,
                'PartyA' => $phoneNumber,
                'PartyB' => $this->businessShortCode,
                'PhoneNumber' => $phoneNumber,
                'CallBackURL' => $this->callbackUrl,
                'AccountReference' => $accountReference,
                'TransactionDesc' => $transactionDescription,
            ]);

            if ($response->successful()) {
                return $response->json();
            }

            throw new Exception('STK Push initiation failed: ' . $response->body());
        } catch (Exception $e) {
            Log::error('M-Pesa STK Push Error: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Process B2C payment (Business to Customer)
     */
    public function sendB2CPayment($phoneNumber, $amount, $remarks = 'Payment')
    {
        try {
            $token = $this->getAccessToken();
            $phoneNumber = $this->formatPhoneNumber($phoneNumber);

            $response = Http::withHeaders([
                'Authorization' => "Bearer {$token}",
                'Content-Type' => 'application/json',
            ])->post("{$this->baseUrl}/mpesa/b2c/v3/paymentrequest", [
                'OriginatorConversationID' => $this->generateUniqueId(),
                'InitiatorName' => config('services.mpesa.initiator_name'),
                'SecurityCredential' => $this->encryptSecurityCredential(),
                'CommandID' => 'SalaryPayment',
                'Amount' => (int) $amount,
                'PartyA' => $this->businessShortCode,
                'PartyB' => $phoneNumber,
                'Remarks' => $remarks,
                'QueueTimeOutURL' => config('services.mpesa.callback_url'),
                'ResultURL' => config('services.mpesa.callback_url'),
            ]);

            if ($response->successful()) {
                return $response->json();
            }

            throw new Exception('B2C payment failed: ' . $response->body());
        } catch (Exception $e) {
            Log::error('M-Pesa B2C Payment Error: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Query transaction status
     */
    public function queryTransactionStatus($checkoutRequestId)
    {
        try {
            $token = $this->getAccessToken();
            $timestamp = now()->format('YmdHis');
            $password = base64_encode($this->businessShortCode . $this->passKey . $timestamp);

            $response = Http::withHeaders([
                'Authorization' => "Bearer {$token}",
                'Content-Type' => 'application/json',
            ])->post("{$this->baseUrl}/mpesa/stkpushquery/v1/query", [
                'BusinessShortCode' => $this->businessShortCode,
                'Password' => $password,
                'Timestamp' => $timestamp,
                'CheckoutRequestID' => $checkoutRequestId,
            ]);

            if ($response->successful()) {
                return $response->json();
            }

            throw new Exception('Transaction query failed: ' . $response->body());
        } catch (Exception $e) {
            Log::error('M-Pesa Query Error: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Process C2B payment (Customer to Business)
     */
    public function registerC2BUrl()
    {
        try {
            $token = $this->getAccessToken();

            $response = Http::withHeaders([
                'Authorization' => "Bearer {$token}",
                'Content-Type' => 'application/json',
            ])->post("{$this->baseUrl}/mpesa/c2b/v1/registerurl", [
                'ShortCode' => $this->businessShortCode,
                'ResponseType' => 'Completed',
                'ConfirmationURL' => route('mpesa.c2b.confirmation'),
                'ValidationURL' => route('mpesa.c2b.validation'),
            ]);

            if ($response->successful()) {
                return $response->json();
            }

            throw new Exception('C2B registration failed: ' . $response->body());
        } catch (Exception $e) {
            Log::error('M-Pesa C2B Registration Error: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Format phone number to 254XXXXXXXXX format
     */
    protected function formatPhoneNumber($phoneNumber)
    {
        // Remove any non-numeric characters
        $phoneNumber = preg_replace('/[^0-9]/', '', $phoneNumber);

        // If starts with 0, replace with 254
        if (strpos($phoneNumber, '0') === 0) {
            $phoneNumber = '254' . substr($phoneNumber, 1);
        }

        // If doesn't start with 254, add it
        if (strpos($phoneNumber, '254') !== 0) {
            $phoneNumber = '254' . $phoneNumber;
        }

        return $phoneNumber;
    }

    /**
     * Generate unique ID for transactions
     */
    protected function generateUniqueId()
    {
        return uniqid() . time();
    }

    /**
     * Encrypt security credential (for B2C)
     */
    protected function encryptSecurityCredential()
    {
        // This requires OpenSSL certificate from Safaricom
        // For now, returning a placeholder
        // In production, implement proper encryption
        return config('services.mpesa.security_credential');
    }

    /**
     * Validate M-Pesa callback
     */
    public function validateCallback($data)
    {
        // Validate callback signature if needed
        return true;
    }
}
