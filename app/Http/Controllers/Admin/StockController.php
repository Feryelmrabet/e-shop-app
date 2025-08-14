<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;

class StockController extends Controller
{
    public function index()
    {
        $lowStockProducts = Product::where('quantity', '<=', 10)->get();
        return view('admin.stock.index', compact('lowStockProducts'));
    }
}