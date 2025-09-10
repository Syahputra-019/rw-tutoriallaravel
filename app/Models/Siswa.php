<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Siswa extends Model
{
    use HasFactory;

    // nama tabel di database
    protected $table = 'siswa';

    // kolom yang dapat diiisi secara massal
    protected $fillable = ['nama', 'alamat'];
}
