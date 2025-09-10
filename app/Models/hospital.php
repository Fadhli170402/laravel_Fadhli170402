<?php

namespace App\Models;

use App\Models\patient;
use Illuminate\Database\Eloquent\Model;

class hospital extends Model
{
    protected $fillable = [
        'name',
        'address',
        'email',
        'telephone',
    ];

    public function patients()
    {
        return $this->hasMany(patient::class);
    }
}
