* Pay for location access
     */
    public function payForLocation(Request $request, Property $property)
    {
        $request->validate([
            'phone_number' => 'required|string|regex:/^254[0-9]{9}$/',
        ]);

        $user = Auth::user();
        $amount = 10; // 10 Ksh for location access

        // Check if user already has access
        if ($property->userHasLocationAccess($user->id)) {
            return redirect()->back()->with('info', 'You already have access to this property location.');
        }

        // Initiate M-Pesa STK Push
        $mpesaService = app(MpesaService::class);
        $response = $mpesaService->stkPush($request->phone_number, $amount, 'Location Access - ' . $property->title);

        if ($response['success']) {
            // Create or update location access record
            LocationAccess::updateOrCreate(
                ['user_id' => $user->id, 'property_id' => $property->id],
                ['has_access' => false] // Will be updated on callback
            );

            // Create transaction record
            MpesaTransaction::create([
                'user_id' => $user->id,
                'phone_number' => $request->phone_number,
                'amount' => $amount,
                'checkout_request_id' => $response['checkout_request_id'],
                'merchant_request_id' => $response['merchant_request_id'],
                'account_reference' => 'Location Access - ' . $property->id,
                'transaction_description' => 'Payment for property location access',
                'status' => 'pending',
            ]);

            return redirect()->back()->with('success', 'Payment initiated. Please check your phone to complete the transaction.');
        } else {
            return redirect()->back()->with('error', 'Failed to initiate payment. Please try again.');
        }
    }
=======
    /**
     * Pay for location access
     */
    public function payForLocation(Request $request, Property $property)
    {
        $request->validate([
            'phone_number' => 'required|string|regex:/^254[0-9]{9}$/',
        ]);

        $user = Auth::user();
        $amount = 10; // 10 Ksh for location access

        // Check if user already has access
        if ($property->userHasLocationAccess($user->id)) {
            return redirect()->back()->with('info', 'You already have access to this property location.');
        }

        // Initiate M-Pesa STK Push
        $mpesaService = app(MpesaService::class);
        $response = $mpesaService->stkPush($request->phone_number, $amount, 'Location Access - ' . $property->title);

        if ($response['success']) {
            // Create or update location access record
            LocationAccess::updateOrCreate(
                ['user_id' => $user->id, 'property_id' => $property->id],
                ['has_access' => false] // Will be updated on callback
            );

            // Create transaction record
            MpesaTransaction::create([
                'user_id' => $user->id,
                'phone_number' => $request->phone_number,
                'amount' => $amount,
                'checkout_request_id' => $response['checkout_request_id'],
                'merchant_request_id' => $response['merchant_request_id'],
                'account_reference' => 'Location Access - ' . $property->id,
                'transaction_description' => 'Payment for property location access',
                'status' => 'pending',
            ]);

            return redirect()->back()->with('success', 'Payment initiated. Please check your phone to complete the transaction.');
        } else {
            return redirect()->back()->with('error', 'Failed to initiate payment. Please try again.');
        }
    }

    /**
     * Pay for advertising
     */
    public function payForAdvertising(Request $request, Property $property)
    {
        $request->validate([
            'phone_number' => 'required|string|regex:/^254[0-9]{9}$/',
            'advertising_type' => 'required|in:image,video',
        ]);

        $user = Auth::user();

        // Check if user owns the property
        if ($property->user_id !== $user->id) {
            return redirect()->back()->with('error', 'You can only pay for advertising your own properties.');
        }

        // Check if already paid
        if ($property->advertising_paid) {
            return redirect()->back()->with('info', 'Advertising fee already paid for this property.');
        }

        $amount = $request->advertising_type === 'image' ? 50 : 100;

        // Initiate M-Pesa STK Push
        $mpesaService = app(MpesaService::class);
        $response = $mpesaService->stkPush($request->phone_number, $amount, 'Advertising Fee - ' . $property->title);

        if ($response['success']) {
            // Update property advertising type
            $property->update([
                'advertising_type' => $request->advertising_type,
            ]);

            // Create transaction record
            MpesaTransaction::create([
                'user_id' => $user->id,
                'phone_number' => $request->phone_number,
                'amount' => $amount,
                'checkout_request_id' => $response['checkout_request_id'],
                'merchant_request_id' => $response['merchant_request_id'],
                'account_reference' => 'Advertising Fee - ' . $property->id,
                'transaction_description' => 'Payment for property advertising (' . $request->advertising_type . ')',
                'status' => 'pending',
            ]);

            return redirect()->back()->with('success', 'Payment initiated. Please check your phone to complete the transaction.');
        } else {
            return redirect()->back()->with('error', 'Failed to initiate payment. Please try again.');
        }
    }

    /**
     * Pay transaction fee
     */
    public function payTransactionFee(Request $request, Property $property)
    {
        $request->validate([
            'phone_number' => 'required|string|regex:/^254[0-9]{9}$/',
        ]);

        $user = Auth::user();

        // Check if user owns the property
        if ($property->user_id !== $user->id) {
            return redirect()->back()->with('error', 'You can only pay transaction fees for your own properties.');
        }

        // Check if transaction fee is required
        if (!$property->transactionFeeRequired()) {
            return redirect()->back()->with('info', 'Transaction fee not required or already paid.');
        }

        $amount = $property->getTransactionFee();

        // Initiate M-Pesa STK Push
        $mpesaService = app(MpesaService::class);
        $response = $mpesaService->stkPush($request->phone_number, $amount, 'Transaction Fee - ' . $property->title);

        if ($response['success']) {
            // Create transaction record
            MpesaTransaction::create([
                'user_id' => $user->id,
                'phone_number' => $request->phone_number,
                'amount' => $amount,
                'checkout_request_id' => $response['checkout_request_id'],
                'merchant_request_id' => $response['merchant_request_id'],
                'account_reference' => 'Transaction Fee - ' . $property->id,
                'transaction_description' => 'Payment for property transaction fee',
                'status' => 'pending',
            ]);

            return redirect()->back()->with('success', 'Payment initiated. Please check your phone to complete the transaction.');
        } else {
            return redirect()->back()->with('error', 'Failed to initiate payment. Please try again.');
        }
    }
