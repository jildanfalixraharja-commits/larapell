<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    // Daftarkan kolom yang boleh diisi massal
    protected $fillable = ['name', 'slug'];

    // Relasi: Satu kategori memiliki BANYAK buku (One to Many)
    public function books()
    {
        return $this->hasMany(Book::class);
    }
}