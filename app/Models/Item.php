<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Item extends Model
{
    use HasFactory;

    protected $fillable = [
    'name', 'part_number', 'stock', 'min_stock', 
    'unit', 'location', 'category_id', 'supplier_id'
];

    /**
     * Relasi ke Kategori
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Relasi ke Riwayat Transaksi/Mutasi
     */
    public function mutations(): HasMany
    {
        return $this->hasMany(StockMutation::class);
    }
    
    /**
     * Scope untuk memfilter barang yang stoknya kritis
     */
    public function scopeLowStock($query)
    {
        return $query->whereRaw('stock <= min_stock');
    }
    
}