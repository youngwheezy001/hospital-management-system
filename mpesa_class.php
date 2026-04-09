<?php
/**
 * Safaricom M-Pesa STK Push (Lipa Na M-Pesa Online) Class
 * AfyaSmart HMS Integrated Billing
 */
class Mpesa {
    private $consumerKey;
    private $consumerSecret;
    private $shortCode;
    private $passkey;
    private $baseUrl;

    public function __construct() {
        $this->consumerKey = MPESA_CONSUMER_KEY;
        $this->consumerSecret = MPESA_CONSUMER_SECRET;
        $this->shortCode = MPESA_SHORTCODE;
        $this->passkey = MPESA_PASSKEY;
        $this->baseUrl = "https://sandbox.safaricom.co.ke"; // Sandbox URL
    }

    /**
     * Generate OAuth Token from Safaricom
     */
    private function get_token() {
        $credentials = base64_encode($this->consumerKey . ":" . $this->consumerSecret);
        $url = $this->baseUrl . "/oauth/v1/generate?grant_type=client_credentials";
        
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_HTTPHEADER, array("Authorization: Basic $credentials", "Content-Type: application/json"));
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
        
        $response = curl_exec($curl);
        $result = json_decode($response);
        return $result->access_token ?? null;
    }

    /**
     * Send STK Push Request
     */
    public function stk_push($phone, $amount, $account_ref, $transaction_desc) {
        $token = $this->get_token();
        if (!$token) return ["status" => "error", "message" => "Authentication Failed"];

        $timestamp = date('YmdHis');
        $password = base64_encode($this->shortCode . $this->passkey . $timestamp);
        $url = $this->baseUrl . "/mpesa/stkpush/v1/processrequest";
        
        // Industrial Phone Normalization: +07... -> 2547...
        $phone = preg_replace('/[+\s-]/', '', $phone); // Remove +, spaces, dashes
        if (str_starts_with($phone, '0')) {
            $phone = '254' . substr($phone, 1);
        } elseif (!str_starts_with($phone, '254')) {
            $phone = '254' . $phone;
        }
        
        $curl_post_data = [
            "BusinessShortCode" => $this->shortCode,
            "Password" => $password,
            "Timestamp" => $timestamp,
            "TransactionType" => "CustomerPayBillOnline",
            "Amount" => (int)$amount,
            "PartyA" => $phone,
            "PartyB" => $this->shortCode,
            "PhoneNumber" => $phone,
            "CallBackURL" => MPESA_CALLBACK_URL,
            "AccountReference" => $account_ref,
            "TransactionDesc" => $transaction_desc
        ];

        $curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_HTTPHEADER, array("Authorization: Bearer $token", "Content-Type: application/json"));
        curl_setopt($curl, CURLOPT_POST, true);
        curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($curl_post_data));
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
        
        $response = curl_exec($curl);
        return json_decode($response, true);
    }
}
