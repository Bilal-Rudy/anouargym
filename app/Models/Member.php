<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable; // مهم
use Illuminate\Notifications\Notifiable;

class Member extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'members';

    protected $fillable = [
        'image',       
        'name',
        'gender', 
        'email',
        'phone',
        'age',
        'registration_date',
        'renewal_date',
        'end_date',
    ];
}
