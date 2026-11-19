<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Voucher extends Model
{
    protected $table = 'voucher';

    protected $fillable = [
        'nama_voucher',
        'kode_voucher',
        'jenis_diskon',
        'nilai_diskon',
        'minimal_belanja'
    ];

    public $timestamps = false;
}