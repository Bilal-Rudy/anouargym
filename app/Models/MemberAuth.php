<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class MemberAuth extends Authenticatable
{
    protected $table = 'members'; // نفس table ديال CRUD

    protected $fillable = ['name', 'email', 'phone', 'password'];

    protected $hidden = ['password', 'remember_token'];
}

