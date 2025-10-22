<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CategoriesModel extends Model
{
    protected $table = "categories";
    protected $primaryKey = 'category_id';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = ['name'];

    public function posts(): HasMany
    {
        return $this->hasMany(\App\Models\PostModel::class, 'category_id', 'category_id');
    }
}
