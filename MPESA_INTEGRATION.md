# M-Pesa API Integration Guide

This Laravel application includes a complete M-Pesa API integration for Kenyan payment processing. The implementation supports multiple M-Pesa transaction types including STK Push, B2C, and C2B payments.

## Features

- **STK Push (Lipa Na M-Pesa Online)** - Prompt users for payment via M-Pesa
- **B2C Payments** - Send money from business to customers
- **C2B Payments** - Receive payments from customers to business
- **Transaction Query** - Check status of transactions
- **Callback Handling** - Process M-Pesa payment confirmations
- **Security** - Encrypted credentials and secure API communication

## Installation & Setup

### 1. Environment Configuration

Add the following to your `.env` file with your M-Pesa credentials:

```env
MPESA_CONSUMER_KEY=your_consumer_key
MPESA_CONSUMER_SECRET=your_consumer_secret
MPESA_BUSINESS_SHORT_CODE=your_business_short_code
MPESA_PASS_KEY=your_pass_key
MPESA_CALLBACK_URL=http://yourdomain.com/api/mpesa/callback
MPESA_INITIATOR_NAME=testapi
MPESA_SECURITY_CREDENTIAL=your_security_credential
```

### 2. Register Service Provider

Add the M-Pesa service provider to your `config/app.php` in the `providers` array:

```php
'providers' => [
    // ... other providers
    App\Providers\MpesaServiceProvider::class,
],
```

Also add the facade:

```php
'aliases' => [
    // ... other aliases
    'Mpesa' => App\Facades\Mpesa::class,
],
```

### 3. Run Migrations

```bash
php artisan migrate
```

This creates the `mpesa_transactions` table to track all payments.

## API Endpoints

### 1. Initiate STK Push Payment

**POST** `/api/mpesa/initiate-payment`

Initiates an STK Push prompt on the customer's phone.

**Request:**
```json
{
    "phone_number": "254712345678",
    "amount": 100,
    "account_reference": "ORD123",
    "transaction_description": "Payment for order"
}
```

**Response:**
```json
{
    "success": true,
    "message": "Payment initiated successfully",
    "data": {
        "ResponseCode": "0",
        "ResponseDescription": "Success. Request accepted for processing",
        "MerchantRequestID": "...",
        "CheckoutRequestID": "..."
    }
}
```

### 2. Query Transaction Status

**POST** `/api/mpesa/query-status`

Check the status of a previous STK Push transaction.

**Request:**
```json
{
    "checkout_request_id": "ws_CO_123456789"
}
```

**Response:**
```json
{
    "success": true,
    "data": {
        "ResponseCode": "0",
        "ResponseDescription": "The service was successfully invoked",
        "ResultCode": "0",
        "ResultDesc": "The service request has been processed successfully"
    }
}
```

### 3. Send B2C Payment

**POST** `/api/mpesa/b2c-payment`

Send money from your business to a customer (requires admin/special permissions).

**Request:**
```json
{
    "phone_number": "254712345678",
    "amount": 100,
    "remarks": "Salary payment"
}
```

**Response:**
```json
{
    "success": true,
    "message": "B2C payment initiated successfully",
    "data": {
        "ConversationID": "...",
        "OriginatorConversationID": "...",
        "ResponseCode": "0"
    }
}
```

### 4. Receive Payment Callback

**POST** `/api/mpesa/callback`

M-Pesa will POST to this endpoint with payment confirmation. No authentication required for callback.

### 5. Pay for Location Access

**POST** `/properties/{id}/pay-for-location`

Initiates payment for accessing property location details. Requires user authentication.

**Request:**
```json
{
    "phone_number": "254712345678"
}
```

**Response:**
```json
{
    "success": true,
    "message": "Payment initiated. Check your phone for M-Pesa prompt.",
    "checkout_request_id": "..."
}
```

## Usage Examples

### Using the Facade

```php
use Mpesa;

// Initiate STK Push
$response = Mpesa::initiateSTKPush(
    '254712345678',
    100,
    'ORD123',
    'Payment for order'
);

// Query transaction status
$status = Mpesa::queryTransactionStatus($checkoutRequestId);

// Send B2C payment
$payment = Mpesa::sendB2CPayment('254712345678', 100, 'Refund');
```

### Using Service Container

```php
use App\Services\MpesaService;

public function __construct(MpesaService $mpesaService)
{
    $this->mpesaService = $mpesaService;
}

$response = $this->mpesaService->initiateSTKPush(
    '254712345678',
    100,
    'ORD123',
    'Payment for order'
);
```

### In Controller

```php
public function initiatePayment(Request $request)
{
    $validated = $request->validate([
        'phone_number' => 'required|string|min:10',
        'amount' => 'required|numeric|min:1',
    ]);

    $response = app('mpesa')->initiateSTKPush(
        $validated['phone_number'],
        $validated['amount'],
        'ORD123',
        'Payment for order'
    );

    return response()->json($response);
}
```

## Database Schema

The `mpesa_transactions` table stores transaction records:

```
id                      - Primary key
user_id                 - Associated user (nullable)
phone_number            - Customer phone number
amount                  - Transaction amount
checkout_request_id     - Unique STK Push identifier
merchant_request_id     - M-Pesa merchant request ID
result_code             - M-Pesa result code
result_description      - M-Pesa result description
transaction_id          - M-Pesa receipt number
transaction_date        - When transaction completed
account_reference       - Your reference (order ID, etc.)
transaction_description - Description of transaction
status                  - pending, completed, failed
callback_data           - Full callback JSON response
created_at              - Record creation time
updated_at              - Record update time
```

## Phone Number Formatting

The service automatically formats phone numbers to the required 254XXXXXXXXX format:

- `0712345678` → `254712345678`
- `+254712345678` → `254712345678`
- `254712345678` → `254712345678`

## Error Handling

All methods throw exceptions on failure. Wrap calls in try-catch:

```php
try {
    $response = Mpesa::initiateSTKPush(
        $phoneNumber,
        $amount,
        $reference,
        $description
    );
} catch (\Exception $e) {
    \Log::error('M-Pesa Error: ' . $e->getMessage());
    return response()->json([
        'success' => false,
        'error' => $e->getMessage()
    ], 400);
}
```

## Security Considerations

1. **API Credentials** - Store in `.env` file, never commit to repository
2. **Callback Validation** - Always validate callback signatures in production
3. **HTTPS** - Use HTTPS for production callback URLs
4. **Access Control** - Protect payment endpoints with authentication middleware
5. **Rate Limiting** - Consider implementing rate limiting on payment endpoints

## Getting M-Pesa Credentials

1. Register at [Safaricom Developer Portal](https://developer.safaricom.co.ke/)
2. Create an app to get Consumer Key and Consumer Secret
3. Configure your business shortcode and passkey
4. Request security credentials for B2C operations
5. Register callback URLs in your app configuration

## Testing

For testing, use sandbox credentials from Safaricom. The service automatically switches between sandbox and production based on `APP_ENV`.

```env
APP_ENV=local  # Uses sandbox
APP_ENV=production  # Uses production
```

## Troubleshooting

**Issue:** "Failed to generate access token"
- Verify MPESA_CONSUMER_KEY and MPESA_CONSUMER_SECRET are correct
- Check that your app is approved on Safaricom portal

**Issue:** "STK Push initiation failed"
- Verify phone number format (starts with 254)
- Check business short code is correct
- Ensure amount is within allowed limits (minimum 1)

**Issue:** Callback not received
- Verify MPESA_CALLBACK_URL is publicly accessible
- Check firewall/routing configuration
- Review M-Pesa dashboard callback logs

## Support

For issues with the Safaricom M-Pesa API, visit:
- [Safaricom Developer Portal](https://developer.safaricom.co.ke/)
- [M-Pesa API Documentation](https://developer.safaricom.co.ke/mpesa_online)
