<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    protected $fillable = [
        'business_id',
        'name',
        'company',
        'phone',
        'email',
        'address',
        'note',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    public function business()
    {
        return $this->belongsTo(Business::class);
    }

public function purchases()
{
    return $this->hasMany(ShopPurchase::class);
}

public function payments()
{
    return $this->hasMany(SupplierPayment::class);
}
 

 








}