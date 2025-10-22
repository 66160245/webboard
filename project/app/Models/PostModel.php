<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PostModel extends Model
{
    protected $table = 'posts';
    protected $primaryKey = 'post_id';
    public $timestamps = true;

    protected $fillable = [
        'user_id',
        'category_id', 
        'title',
        'content',
        'image_url',
    ];

    
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
    
    
    public function category(): BelongsTo
    {
        return $this->belongsTo(CategoriesModel::class, 'category_id', 'category_id');
    }
    
    
    
    public function comments()
{
    return $this->hasMany(CommentModel::class, 'post_id', 'post_id');
}

    




}
