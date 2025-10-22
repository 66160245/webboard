<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class AuthModel extends Model
{
    protected $table = "auth_tokens";

    protected $primaryKey = 'token_id'; 
    public $incrementing = false;       
    protected $keyType = 'string';

    protected $fillable = [
        'token_id',
        'user_id',       
        'token',
        'expires_at'
    ];

    protected $casts = [
        'expires_at' => 'datetime',
    ];

    
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->token_id)) {
                $model->token_id = (string) Str::uuid();
            }
        });
    }
    
    
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
}
