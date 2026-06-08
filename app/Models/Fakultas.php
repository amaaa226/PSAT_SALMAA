<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\ProgramStudi;

class Fakultas extends Model
{
    use HasFactory;

    public function ProgramStudi(){
        return $this->belongsTo('ProgramStudi');
    }
}
