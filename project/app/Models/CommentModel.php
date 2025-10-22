<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CommentModel extends Model
{
    protected $table = 'comments';
    protected $primaryKey = 'comment_id';
    public $timestamps = true;

    protected $fillable = [
        'post_id',
        'user_id',
        'content',
        'image_url',
    ];

    
    public function post()
    {
        return $this->belongsTo(Post::class, 'post_id', 'post_id');
    }

    
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    
}

