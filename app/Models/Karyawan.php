<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Karyawan extends Model
{
    use HasFactory;
    protected $table = 'karyawan';

    protected $fillable = ['karyawan_nama', 'karyawan_jabatan', 'karyawan_umur', 'karyawan_alamat'];
    protected $primaryKey = 'karyawan_id';
}
