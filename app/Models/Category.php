<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $table = 'tbl_category';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'name',
        'keywords',
        'description',
        'product_type_id',
        'product_count',
        'status',
        'image',
        'sale'
    ];

    // Liên kết tới loại sản phẩm (LoaiAff)
    public function productType()
    {
        return $this->belongsTo(LoaiAff::class, 'product_type_id');
    }

    // Getter hiển thị trạng thái dạng chữ
    public function getStatusTextAttribute()
    {
        return $this->status ? 'Hoạt động' : 'Tạm dừng';
    }
}
