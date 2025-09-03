<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class FonepayController extends Controller
{
    private $fonepayConfig;
    
    public function __construct()
    {
        $this->fonepayConfig = [
            'merchant_code' => env('FONEPAY_MERCHANT_CODE', 'fonepay123'),
            'secret_key' => env('FONEPAY_SECRET_KEY', 'fonepay'),
            'dev_mode' => env('FONEPAY_DEV_MODE', true),
            'dev_url' => 'https://dev-clientapi.fonepay.com/api/merchantRequest',
            'live_url' => 'https://clientapi.fonepay.com/api/merchantRequest',
        ];
    }
    
    /**
     * Show the payment form
     */
    public function showPaymentForm()
    {
        return view('payment_form');
    }
    
    /**
     * Initiate payment request to Fonepay
     */
    public function initiatePayment(Request $request)
    {
        // Validate payment data
        $validated = $request->validate([
            'amount' => 'required|numeric|min:1',
            'product_reference' => 'required|string|min:3|max:25',
            'payment_info' => 'required|string|max:160',
        ]);
        
        // Generate payment parameters
        $paymentData = [
            'PID' => $this->fonepayConfig['merchant_code'],
            'MD' => 'P', // Payment
            'PRN' => $validated['product_reference'],
            'AMT' => $validated['amount'],
            'CRN' => 'NPR', // Currency code (Nepalese Rupee)
            'DT' => date('m/d/Y'), // Current date in MM/DD/YYYY format
            'R1' => $validated['payment_info'],
            'R2' => 'N/A', // Additional info (N/A if not available)
            'RU' => url('/payment/fonepay/callback'), // Return URL for callback
        ];
        
        // Generate data validation hash
        $concatString = implode(',', [
            $paymentData['PID'],
            $paymentData['MD'],
            $paymentData['PRN'],
            $paymentData['AMT'],
            $paymentData['CRN'],
            $paymentData['DT'],
            $paymentData['R1'],
            $paymentData['R2'],
            $paymentData['RU']
        ]);
        
        $paymentData['DV'] = $this->generateHash($concatString, $this->fonepayConfig['secret_key']);
        
        // Determine which URL to use (dev or live)
        $paymentUrl = $this->fonepayConfig['dev_mode'] 
            ? $this->fonepayConfig['dev_url'] 
            : $this->fonepayConfig['live_url'];
        
        // Redirect to Fonepay payment page
        return view('fonepay_redirect', [
            'paymentUrl' => $paymentUrl,
            'paymentData' => $paymentData
        ]);
    }
    
    /**
     * Handle callback from Fonepay after payment
     */
    public function handleCallback(Request $request)
    {
        try {
            // Extract all parameters from the callback
            $responseData = $request->all();
            
            Log::info('Fonepay callback received:', $responseData);
            
            // Verify the data validation hash
            $concatString = implode(',', [
                $responseData['PRN'] ?? '',
                $responseData['PID'] ?? '',
                $responseData['PS'] ?? '',
                $responseData['RC'] ?? '',
                $responseData['UID'] ?? '',
                $responseData['BC'] ?? '',
                $responseData['INI'] ?? '',
                $responseData['P_AMT'] ?? '',
                $responseData['R_AMT'] ?? ''
            ]);
            
            $calculatedDV = $this->generateHash($concatString, $this->fonepayConfig['secret_key']);
            $receivedDV = $responseData['DV'] ?? '';
            
            // Verify if the hash matches
            if ($calculatedDV !== $receivedDV) {
                Log::error('Fonepay DV mismatch: Calculated - ' . $calculatedDV . ', Received - ' . $receivedDV);
                return redirect('/payment/failure')->with('error', 'Payment verification failed.');
            }
            
            // Check payment status
            $paymentStatus = $responseData['PS'] ?? 'false';
            $responseCode = $responseData['RC'] ?? '';
            
            if ($paymentStatus === 'true' && strtolower($responseCode) === 'successful') {
                // Payment successful
                return redirect('/payment/success')->with([
                    'success' => 'Payment completed successfully.',
                    'transaction_id' => $responseData['UID'] ?? '',
                    'amount_paid' => $responseData['P_AMT'] ?? '',
                    'bank_code' => $responseData['BC'] ?? ''
                ]);
            } else {
                // Payment failed
                return redirect('/payment/failure')->with('error', 'Payment failed or was cancelled.');
            }
            
        } catch (\Exception $e) {
            Log::error('Fonepay callback error: ' . $e->getMessage());
            return redirect('/payment/failure')->with('error', 'An error occurred during payment processing.');
        }
    }
    
    /**
     * Show payment success page
     */
    public function paymentSuccess()
    {
        return view('payment_success');
    }
    
    /**
     * Show payment failure page
     */
    public function paymentFailure()
    {
        return view('payment_failure');
    }
    
    /**
     * Generate HMAC SHA512 hash
     */
    private function generateHash($data, $secretKey)
    {
        return hash_hmac('sha512', $data, $secretKey);
    }
}