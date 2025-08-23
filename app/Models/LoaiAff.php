<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoaiAff extends Model
{
    use HasFactory;

    // Tên bảng
    protected $table = 'tbl_loaiaff';

    // Khóa chính
    protected $primaryKey = 'id';

    // Tự động quản lý created_at và updated_at
    public $timestamps = true;

    // Các cột được phép gán giá trị hàng loạt
    protected $fillable = [
        'name',
        'description',
        'so_san_pham',
        'status',
    ];
    // Quan hệ: LoaiAff có nhiều Category
    public function categories()
    {
        return $this->hasMany(Category::class, 'product_type_id');
    }
}
