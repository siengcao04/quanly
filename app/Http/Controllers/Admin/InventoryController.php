<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\InventoryHistory;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index()
    {
        $products = Product::with(['category', 'unit'])
            ->withCount('inventoryHistories')
            ->orderBy('quantity', 'asc')
            ->paginate(15);

        return view('admin.inventory.index', compact('products'));
    }

    public function history(Product $product)
    {
        $histories = InventoryHistory::with('user')
            ->where('product_id', $product->id)
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('admin.inventory.history', compact('product', 'histories'));
    }
}

