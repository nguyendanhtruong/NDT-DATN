<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StockHistory;

class StockHistoryController extends Controller
{
    // ============================
    // LỊCH SỬ KHO TOÀN HỆ THỐNG
    // ============================
    public function index()
    {
        $histories = StockHistory::with(['product', 'creator'])
            ->orderByDesc('created_at')
            ->paginate(20);

        return view('admin.stock.history_all', compact('histories'));
    }
}
