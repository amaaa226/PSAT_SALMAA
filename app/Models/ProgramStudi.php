<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Fakultas;

class ProgramStudi extends Model
{
    use HasFactory;

    public function Fakultas(){
        return $this->hasMany('Fakultas');
    }
}
