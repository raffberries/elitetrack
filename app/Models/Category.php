<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug']; // Sesuai migration yang kamu miliki

    /**
     * Relasi: Satu Kategori memiliki banyak Item
     */
    public function items()
    {
        return $this->hasMany(Item::class);
    }
}