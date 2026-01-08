<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $cartItems = Auth::user()->cartItems()->with('product.category', 'product.unit')->get();
        $total = $cartItems->sum('subtotal');

        return view('user.cart.index', compact('cartItems', 'total'));
    }

    public function add(Request $request, Product $product)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ], [
            'quantity.required' => 'Vui lòng nhập số lượng',
            'quantity.integer' => 'Số lượng phải là số nguyên',
            'quantity.min' => 'Số lượng tối thiểu là 1',
        ]);

        // Kiểm tra số lượng tồn kho
        if ($request->quantity > $product->quantity) {
            return back()->with('error', 'Số lượng yêu cầu vượt quá tồn kho!');
        }

        $cartItem = CartItem::where('user_id', Auth::id())
            ->where('product_id', $product->id)
            ->first();

        if ($cartItem) {
            // Nếu đã có trong giỏ, cập nhật số lượng
            $newQuantity = $cartItem->quantity + $request->quantity;
            
            if ($newQuantity > $product->quantity) {
                return back()->with('error', 'Số lượng trong giỏ vượt quá tồn kho!');
            }

            $cartItem->update(['quantity' => $newQuantity]);
        } else {
            // Thêm mới vào giỏ
            CartItem::create([
                'user_id' => Auth::id(),
                'product_id' => $product->id,
                'quantity' => $request->quantity,
                'price' => $product->price,
            ]);
        }

        return back()->with('success', 'Đã thêm sản phẩm vào giỏ hàng!');
    }

    public function update(Request $request, CartItem $cartItem)
    {
        // Kiểm tra quyền
        if ($cartItem->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        if ($request->quantity > $cartItem->product->quantity) {
            return back()->with('error', 'Số lượng yêu cầu vượt quá tồn kho!');
        }

        $cartItem->update(['quantity' => $request->quantity]);

        return back()->with('success', 'Cập nhật giỏ hàng thành công!');
    }

    public function destroy(CartItem $cartItem)
    {
        // Kiểm tra quyền
        if ($cartItem->user_id !== Auth::id()) {
            abort(403);
        }

        $cartItem->delete();

        return back()->with('success', 'Đã xóa sản phẩm khỏi giỏ hàng!');
    }

    public function clear()
    {
        Auth::user()->cartItems()->delete();

        return back()->with('success', 'Đã xóa toàn bộ giỏ hàng!');
    }
}

