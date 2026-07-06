<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShuDistribution extends Model
{
    protected $fillable = [
        'distributed_at',
        'total_revenue',
        'gaji_karyawan_amount',
        'biaya_pendidikan_amount',
        'shu_nasabah_amount',
        'members_count',
    ];

    protected $casts = [
        'distributed_at' => 'datetime',
    ];
}
