<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Destination extends Model
{
    // PENTING: Ini mengizinkan semua kolom untuk diisi via Controller
    protected $guarded = [];

    // Relasi ke Category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}