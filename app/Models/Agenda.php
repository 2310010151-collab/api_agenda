<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Agenda extends Model
{
    protected $table = 'AGENDA'; 
    protected $fillable = ['judul', 'keterangan']; // Tambahkan judul
    public $timestamps = true; // Aktifkan karena Anda meminta created_at & updated_at
}