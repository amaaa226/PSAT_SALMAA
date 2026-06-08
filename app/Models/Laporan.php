<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Pembayaran;

class Laporan extends Model
{
    use HasFactory;

    public function Pembayaran(){
        return $this->belongsTo('Pembayaran');
    }
}
