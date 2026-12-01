<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerDueCollection extends Model
{
    protected $fillable = [
        'business_id',
        'customer_id',
        'receipt_number',
        'due_after',
        'amount',
        'payment_method',
        'note',
        'received_by',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
    ];

    public function business()
    {
        return $this->belongsTo(Business::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function receiver()
    {
        return $this->belongsTo(User::class, 'received_by');
    }

    public function payments()
    {
        return $this->hasMany(SalePayment::class, 'customer_due_collection_id');
    }
}
