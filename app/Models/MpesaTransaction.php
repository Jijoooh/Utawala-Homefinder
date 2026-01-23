<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MpesaTransaction extends Model
{
    use HasFactory;

    protected $table = 'mpesa_transactions';

    protected $fillable = [
        'user_id',
        'phone_number',
        'amount',
        'checkout_request_id',
        'merchant_request_id',
        'result_code',
        'result_description',
        'transaction_id',
        'transaction_date',
        'account_reference',
        'transaction_description',
        'status',
        'callback_data',
    ];

    protected $casts = [
        'callback_data' => 'json',
        'amount' => 'decimal:2',
        'transaction_date' => 'datetime',
    ];

    /**
     * Get the user that owns the transaction
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope to get completed transactions
     */
    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    /**
     * Scope to get pending transactions
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope to get failed transactions
     */
    public function scopeFailed($query)
    {
        return $query->where('status', 'failed');
    }
}
