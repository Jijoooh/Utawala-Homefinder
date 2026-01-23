* Check if user has access to location
     */
    public function userHasLocationAccess($userId)
    {
        return $this->locationAccesses()->where('user_id', $userId)->where('has_access', true)->exists();
    }
=======
    /**
     * Check if user has access to location
     */
    public function userHasLocationAccess($userId)
    {
        return $this->locationAccesses()->where('user_id', $userId)->where('has_access', true)->exists();
    }

    /**
     * Get advertising fee amount
     */
    public function getAdvertisingFee()
    {
        return match($this->advertising_type) {
            'image' => 50, // 50 Ksh for image advertising
            'video' => 100, // 100 Ksh for video advertising
            default => 0,
        };
    }

    /**
     * Get transaction fee amount
     */
    public function getTransactionFee()
    {
        return $this->price * 0.01; // 1% of property price as transaction fee
    }

    /**
     * Check if property can be displayed (advertising paid)
     */
    public function canBeDisplayed()
    {
        return $this->advertising_paid || $this->advertising_type === 'none';
    }

    /**
     * Check if transaction fee is required and paid
     */
    public function transactionFeeRequired()
    {
        return in_array($this->status, ['sold', 'rented']) && !$this->transaction_fee_paid;
    }
