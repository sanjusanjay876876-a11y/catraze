<?php
// Razorpay configuration
define('RAZORPAY_KEY_ID', 'rzp_test_RIZ6VfQgTUV4t6');
define('RAZORPAY_KEY_SECRET', 'GYCQW1U2WARvDxoTLQpdisZm');

// Download Razorpay PHP SDK from: https://github.com/razorpay/razorpay-php
// Or install via Composer: composer require razorpay/razorpay
// For now, we'll use direct API calls

class RazorpayHelper {
    private $key_id;
    private $key_secret;
    
    public function __construct() {
        $this->key_id = RAZORPAY_KEY_ID;
        $this->key_secret = RAZORPAY_KEY_SECRET;
    }
    
    public function createOrder($amount, $currency = 'INR', $receipt = null) {
        $url = 'https://api.razorpay.com/v1/orders';
        
        $data = [
            'amount' => $amount * 100, // Amount in paise
            'currency' => $currency,
            'receipt' => $receipt,
            'payment_capture' => 1
        ];
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/x-www-form-urlencoded'
        ]);
        curl_setopt($ch, CURLOPT_USERPWD, $this->key_id . ':' . $this->key_secret);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        
        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($http_code === 200) {
            return json_decode($response, true);
        } else {
            throw new Exception('Error creating Razorpay order: ' . $response);
        }
    }
    
    public function verifyPaymentSignature($razorpay_order_id, $razorpay_payment_id, $razorpay_signature) {
        $body = $razorpay_order_id . "|" . $razorpay_payment_id;
        $expected_signature = hash_hmac('sha256', $body, $this->key_secret);
        
        return hash_equals($expected_signature, $razorpay_signature);
    }
    
    public function fetchPayment($payment_id) {
        $url = 'https://api.razorpay.com/v1/payments/' . $payment_id;
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_USERPWD, $this->key_id . ':' . $this->key_secret);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        
        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($http_code === 200) {
            return json_decode($response, true);
        } else {
            throw new Exception('Error fetching payment: ' . $response);
        }
    }
}
?>