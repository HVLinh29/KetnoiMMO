<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Spa extends Model
{
    protected $table = 'tbl_spa';

    protected $fillable = [
        'name',
        'slug',
        'address',
        'description',
        'price',
        'image',
        'email',
        'phone',
        'open_time',
        'close_time',
        'open_day',
        'close_day',
        'video',
       
    ];

    // Quan hệ nhiều-nhiều với dịch vụ spa
    public function dichvus()
    {
        return $this->belongsToMany(DichVuSpa::class, 'tbl_spa_dichvu', 'spa_id', 'dichvu_id');
    }
}
