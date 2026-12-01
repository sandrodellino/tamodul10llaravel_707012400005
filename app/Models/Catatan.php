<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Catatan extends Model
{
    // Nama tabel di Supabase adalah "catatan" (bukan "catatans")
    protected $table = 'catatan';

    protected $fillable = ['judul', 'isi', 'tanggal', 'kategori'];
}
