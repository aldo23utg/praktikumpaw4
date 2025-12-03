<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $guarded = [];

    // Relasi: Satu Kategori punya banyak Destinasi
    public function destinations() {
        return $this->hasMany(Destination::class);
    }
}