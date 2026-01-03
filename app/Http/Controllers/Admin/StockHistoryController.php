<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StockHistory;

class StockHistoryController extends Controller
{
    public function index()
    {
        $histories = StockHistory::with('product')
            ->orderByDesc('created_at')
            ->paginate(20);

        return view('admin.stock.history', compact('histories'));
    }
}
