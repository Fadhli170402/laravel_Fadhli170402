<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class patient extends Model
{
    protected $fillable = [
        'name',
        'address',
        'phone_number',
        'hospital_id'
    ];

    public function hospital()
    {
        return $this->belongsTo(hospital::class);
    }
}
