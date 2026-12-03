<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessSetting extends Model
{
    protected $fillable = [
        'business_id',
        'setting_key',
        'setting_value',
    ];

    public function business()
    {
        return $this->belongsTo(Business::class);
    }
}
