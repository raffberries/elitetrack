<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\StockLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class InventoryController extends Controller
{
    public function index()
    {
        // Data Barang & Log
        $items = Item::with('category')->get();
        $logs = StockLog::with(['item', 'user'])->latest()->take(5)->get();
        
        // Notifikasi Stok di bawah Minimum
        $lowStockItems = Item::whereColumn('stock', '<', 'min_stock')->get();

        // Data Grafik: Trend Mutasi 7 Hari Terakhir
        $chartData = StockLog::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw("SUM(CASE WHEN type = 'in' THEN quantity ELSE 0 END) as total_in"),
            DB::raw("SUM(CASE WHEN type = 'out' THEN quantity ELSE 0 END) as total_out")
        )->groupBy('date')->orderBy('date', 'ASC')->get();

        // Data Distribusi Stok per Kategori
        $topItems = Item::orderBy('stock', 'desc')->take(5)->get();

        return view('dashboard', compact('items', 'logs', 'chartData', 'lowStockItems', 'topItems'));
    }

    public function storeMutation(Request $request)
    {
        $request->validate(['item_id' => 'required', 'type' => 'required', 'quantity' => 'required|integer|min:1']);
        
        $item = Item::findOrFail($request->item_id);
        
        if ($request->type == 'in') {
            $item->increment('stock', $request->quantity);
        } else {
            if ($item->stock < $request->quantity) return back()->with('error', 'Stok tidak cukup!');
            $item->decrement('stock', $request->quantity);
        }

        StockLog::create([
            'item_id' => $item->id,
            'user_id' => Auth::id(),
            'type' => $request->type,
            'quantity' => $request->quantity
        ]);

        return back()->with('success', 'Sinkronisasi stok berhasil.');
    }
    
    public function exportPDF()
    {
        // Ambil semua riwayat mutasi lengkap dengan nama barang dan operator
        $logs = StockLog::with(['item', 'user'])->latest()->get();
        
        // Load view khusus laporan dan konversi ke PDF
        $pdf = Pdf::loadView('reports.inventory_pdf', [
            'logs' => $logs,
            'date' => date('d F Y'),
            'operator' => Auth::user()->name
        ]);

        return $pdf->download('EliteTrack-Inventory-Report.pdf');
    }

    public function auditTrail()
    {
    // Mengambil semua log mutasi dengan data item dan user yang melakukan transaksi
    $logs = StockLog::with(['item', 'user'])->latest()->paginate(20);
    return view('inventory.audit_trail', compact('logs'));
    }
}