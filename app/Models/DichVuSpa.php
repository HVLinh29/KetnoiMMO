<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DichVuSpa extends Model
{
    protected $table = 'tbl_dichvuspa';

    protected $fillable = [
        'name',
        'price',
        'duration',
        'status',
        'short_description',
        'price_description',
    ];
    public function spas()
    {
        return $this->belongsToMany(Spa::class, 'tbl_spa_dichvu', 'dichvu_id', 'spa_id');
    }
}
