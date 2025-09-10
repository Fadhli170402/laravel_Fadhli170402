<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class admin extends Authenticatable
{
    use Notifiable;

    protected $table = 'admin'; // nama tabel
    protected $fillable = ['username', 'password'];
    protected $hidden = ['password'];
}
