<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticatable
{
    use HasFactory, Notifiable;

    // 👇 tambahkan ini agar kolom dapat diisi massal
    protected $fillable = [
        'nama',
        'email',
        'password',
        'bidang',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];
}
