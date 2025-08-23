<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Thongtin extends Model
{
    use HasFactory;

    protected $table = 'tbl_thongtin';

    protected $fillable = [
        'ten_thong_tin',
        'noi_dung',
        'luu_y',
        'cau_hoi',
        'cau_tra_loi',
    ];
}
