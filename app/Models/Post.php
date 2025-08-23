<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;

    protected $table = 'tbl_post';

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'short_description',
        'description',
        'image',
        'status',
    ];

    // Quan hệ với danh mục
    public function category()
    {
        return $this->belongsTo(CategoryPost::class, 'category_id');
    }
}
