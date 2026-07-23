<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;

    // 1. Deklarasi nama tabel (Opsional)
    // Secara default, Laravel sudah otomatis mencocokkan model 'Post' ke tabel 'posts'.
    // Tapi jika nama tabel kamu berbeda (misal: 'tb_post'), tulis seperti di bawah ini:
    // protected $table = 'posts';

    // 2. Kolom mana saja yang BISA diisi secara mass-assignment (Create/Update)
    // Daftarkan nama kolom di tabel 'posts' kamu di dalam array ini
    protected $fillable = ['title', 'author', 'slug', 'body'];

    // ATANTAU kamu bisa pakai $guarded untuk mengizinkan SEMUA kolom diisi kecuali ID:
    // protected $guarded = ['id'];
}