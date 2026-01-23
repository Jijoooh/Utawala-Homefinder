<?php

namespace App\Http\Controllers\Payment;

use App\Http\Controllers\Controller;
use App\Services\MpesaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class MpesaController extends Controller
{
    protected $mpesaService;

    public function __construct(MpesaService $mpesaService)
    {
        $this->mpesaService = $mpesaService;
    }

    /**
     * Initiate STK Push payment
     */
    public function initiatePayment(Request $request)
    {
        try {
            $validated = $request->validate([
                'phone_number' => 'required|string|min:10',
                'amount' => 'required|numeric|min:1',
                'account_reference' => 'required|string',
                'transaction_description' => 'required|string',
            ]);

            $response = $this->mpesaService->initiateSTKPush(
                $validated['phone_number'],
                $validated['amount'],
                $validated['account_reference'],
                $validated['transaction_description']
            );

            return response()->json([
                'success' => true,
                'message' => 'Payment initiated successfully',
                'data' => $response,
            ]);
        } catch (\Exception $e) {
            Log::error('Payment initiation error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Payment initiation failed',
                'error' => $e->getMessage(),
            ], 400);
        }
    }

    /**
     * Query transaction status
     */
    public function queryStatus(Request $request)
    {
        try {
            $validated = $request->validate([
                'checkout_request_id' => 'required|string',
            ]);

            $response = $this->mpesaService->queryTransactionStatus(
                $validated['checkout_request_id']
            );

            return response()->json([
                'success' => true,
                'data' => $response,
            ]);
        } catch (\Exception $e) {
            Log::error('Status query error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Status query failed',
                'error' => $e->getMessage(),
            ], 400);
        }
    }

    /**
     * Handle M-Pesa callback for STK Push
     */
    public function handleCallback(Request $request)
    {
        try {
            $data = $request->json()->all();
            
            Log::info('M-Pesa Callback Received:', $data);

            // Validate callback
            if ($this->mpesaService->validateCallback($data)) {
                $body = $data['Body']['stkCallback'] ?? [];
                
                if ($body['ResultCode'] == 0) {
                    // Payment successful
                    $this->processSuccessfulPayment($body);
                } else {
                    // Payment failed
                    $this->processFailedPayment($body);
                }
            }

            return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Success']);
        } catch (\Exception $e) {
            Log::error('Callback processing error: ' . $e->getMessage());
            return response()->json(['ResultCode' => 1, 'ResultDesc' => 'Error'], 400);
        }
    }

    /**
     * Handle C2B validation
     */
    public function c2bValidation(Request $request)
    {
        try {
            $data = $request->json()->all();
            Log::info('C2B Validation Request:', $data);

            // Perform validation logic here
            // Return validation response

            return response()->json([
                'ResultCode' => 0,
                'ResultDesc' => 'Success',
            ]);
        } catch (\Exception $e) {
            Log::error('C2B Validation error: ' . $e->getMessage());
            return response()->json([
                'ResultCode' => 1,
                'ResultDesc' => 'Failed',
            ], 400);
        }
    }

    /**
     * Handle C2B confirmation
     */
    public function c2bConfirmation(Request $request)
    {
        try {
            $data = $request->json()->all();
            Log::info('C2B Confirmation Request:', $data);

            // Process confirmed payment
            $this->processC2BPayment($data);

            return response()->json([
                'ResultCode' => 0,
                'ResultDesc' => 'Success',
            ]);
        } catch (\Exception $e) {
            Log::error('C2B Confirmation error: ' . $e->getMessage());
            return response()->json([
                'ResultCode' => 1,
                'ResultDesc' => 'Failed',
            ], 400);
        }
    }

    /**
     * Send B2C payment
     */
    public function sendB2CPayment(Request $request)
    {
        try {
            $validated = $request->validate([
                'phone_number' => 'required|string|min:10',
                'amount' => 'required|numeric|min:1',
                'remarks' => 'nullable|string',
            ]);

            $response = $this->mpesaService->sendB2CPayment(
                $validated['phone_number'],
                $validated['amount'],
                $validated['remarks'] ?? 'Payment'
            );

            return response()->json([
                'success' => true,
                'message' => 'B2C payment initiated successfully',
                'data' => $response,
            ]);
        } catch (\Exception $e) {
            Log::error('B2C payment error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'B2C payment failed',
                'error' => $e->getMessage(),
            ], 400);
        }
    }

    /**
     * Process successful payment
     */
    protected function processSuccessfulPayment($data)
    {
        $merchantRequestId = $data['MerchantRequestID'] ?? null;
        $checkoutRequestId = $data['CheckoutRequestID'] ?? null;

        // Find the transaction
        $transaction = \App\Models\MpesaTransaction::where('checkout_request_id', $checkoutRequestId)->first();

        if ($transaction) {
            $transaction->update([
                'status' => 'completed',
                'result_code' => $data['ResultCode'] ?? null,
                'result_description' => $data['ResultDesc'] ?? null,
                'transaction_id' => $data['CallbackMetadata']['Item'][1]['Value'] ?? null,
                'transaction_date' => now(),
            ]);

            // Check payment type and process accordingly
            if (str_contains($transaction->account_reference, 'Location Access')) {
                $propertyId = str_replace('Location Access - ', '', $transaction->account_reference);
                \App\Models\LocationAccess::updateOrCreate(
                    ['user_id' => $transaction->user_id, 'property_id' => $propertyId],
                    ['has_access' => true]
                );
            } elseif (str_contains($transaction->account_reference, 'Advertising Fee')) {
                $propertyId = str_replace('Advertising Fee - ', '', $transaction->account_reference);
                $property = \App\Models\Property::find($propertyId);
                if ($property) {
                    $property->update(['advertising_paid' => true]);
                }
            } elseif (str_contains($transaction->account_reference, 'Transaction Fee')) {
                $propertyId = str_replace('Transaction Fee - ', '', $transaction->account_reference);
                $property = \App\Models\Property::find($propertyId);
                if ($property) {
                    $property->update(['transaction_fee_paid' => true]);
                }
            }
        }

        Log::info('Payment successful:', [
            'merchant_request_id' => $merchantRequestId,
            'checkout_request_id' => $checkoutRequestId,
        ]);
    }

    /**
     * Process failed payment
     */
    protected function processFailedPayment($data)
    {
        // Log failed payment
        // Notify user
        
        Log::warning('Payment failed:', [
            'result_code' => $data['ResultCode'] ?? null,
            'result_description' => $data['ResultDesc'] ?? null,
        ]);
    }

    /**
     * Process C2B payment
     */
    protected function processC2BPayment($data)
    {
        // Process incoming C2B payment
        Log::info('C2B Payment processed:', $data);
    }
}
