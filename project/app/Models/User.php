<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class User extends Model
{
    protected $table = "users";

    protected $primaryKey = 'user_id'; 
    public $incrementing = true;       
    protected $keyType = 'int';        

    protected $fillable = [
        'username',
        'email',
        'password_hash',
        'display_name',
        'phone',
        'bio',
        'avatar_url',
        'role'
    ];
}