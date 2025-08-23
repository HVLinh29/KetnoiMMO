<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductAff extends Model
{
    use HasFactory;

    protected $table = 'tbl_products_aff';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'name',
        'slug',
        'product_type_id',
        'categories',
        'short_description',
        'full_description',
        'price',
        'commission_rate',
        'url',
        'main_image',
        'gallery_images',
        'main_video',
        'gallery_videos',
        'status',
        'user_id',
        'view',
        'click'
    ];

    protected $casts = [
        'categories' => 'array',
        'gallery_images' => 'array',
        'gallery_videos' => 'array',
    ];

    // Liên kết với Loại sản phẩm
    public function productType()
    {
        return $this->belongsTo(LoaiAff::class, 'product_type_id');
    }

    // Liên kết với User
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    
}
