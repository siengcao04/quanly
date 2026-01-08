<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InventoryHistory;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;

class InventoryHistoryController extends Controller
{
    public function index(Request $request)
    {
        $query = InventoryHistory::with(['product', 'user'])
            ->orderBy('created_at', 'desc');

        // Filter theo sản phẩm
        if ($request->filled('product_id')) {
            $query->where('product_id', $request->product_id);
        }

        // Filter theo người dùng
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        // Filter theo loại giao dịch
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Filter theo khoảng thời gian
        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }

        $histories = $query->paginate(15)->withQueryString();

        // Lấy danh sách sản phẩm và users cho filter
        $products = Product::orderBy('name')->get();
        $users = User::where('role', 'admin')->orderBy('name')->get();

        return view('admin.inventory-histories.index', compact('histories', 'products', 'users'));
    }
}
