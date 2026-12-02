<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'jenjang',
    'kelas',
    'rombel',
    'nama_lengkap',
    'no_kk',
    'nama_orang_tua_1',
    'nama_orang_tua_2',
    'email',
    'whatsapp',
])]
class SchoolStudent extends Model {}
