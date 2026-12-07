<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    // Money columns are intentionally NOT fillable.
    protected $fillable = ['name','email','password','role'];
    protected $hidden = ['password','remember_token'];
    protected $casts = ['password' => 'hashed', 'is_admin' => 'boolean', 'is_demo' => 'boolean'];
}
