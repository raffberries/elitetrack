<?php

namespace App\Services;

use App\Models\Item;
use App\Models\StockMutation;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Exception;

class InventoryService
{
    /**
     * Mencatat mutasi stok dan mengupdate stok di tabel Item secara otomatis.
     */
    public function recordMutation(int $itemId, int $quantity, string $type, ?string $reference = null, ?string $note = null)
    {
        return DB::transaction(function () use ($itemId, $quantity, $type, $reference, $note) {
            // Lock record untuk mencegah Race Condition (keamanan data)
            $item = Item::lockForUpdate()->findOrFail($itemId);

            if ($type === 'out' && $item->stock < $quantity) {
                throw new Exception("Stok tidak mencukupi untuk item: {$item->name}");
            }

            // 1. Buat catatan mutasi
            StockMutation::create([
                'item_id'   => $itemId,
                'user_id'   => Auth::id() ?? 1, // Default ke ID 1 jika testing tanpa login
                'type'      => $type,
                'quantity'  => $quantity,
                'reference' => $reference,
                'note'      => $note
            ]);

            // 2. Update kolom stock di tabel items
            if ($type === 'in') {
                $item->increment('stock', $quantity);
            } else {
                $item->decrement('stock', $quantity);
            }

            return $item;
        });
    }
}