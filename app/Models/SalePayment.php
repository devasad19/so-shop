<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalePayment extends Model
{
    protected $fillable = [
        'sale_id',
        'amount',
        'payment_method',
    'customer_due_collection_id',
        'note',
        'received_by',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
    ];

    public function sale()
    {
        return $this->belongsTo(Sale::class);
    }

    public function receivedBy()
    {
        return $this->belongsTo(User::class, 'received_by');
    }

public function customerDueCollection()
{
    return $this->belongsTo(
        \App\Models\CustomerDueCollection::class,
        'customer_due_collection_id'
    );
}


}
