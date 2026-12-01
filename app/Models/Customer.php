<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = [
        'business_id',
        'name',
        'phone',
        'email',
        'address',
        'note',
        'status',
    ];

    public function business()
    {
        return $this->belongsTo(Business::class);
    }

public function sales()
{
    return $this->hasMany(\App\Models\Sale::class);
}

public function dueCollections()
{
    return $this->hasMany(\App\Models\CustomerDueCollection::class);
}




}