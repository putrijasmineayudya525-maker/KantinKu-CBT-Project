<?php

namespace App\Models;

use Database\Factories\PetugasP5Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PetugasP5 extends Model
{
    /** @use HasFactory<PetugasP5Factory> */
    use HasFactory;

    protected $table = 'petugas_p5';

    protected $fillable = [
        'nama',
        'nis',
        'rayon',
        'rombel',
    ];
}
