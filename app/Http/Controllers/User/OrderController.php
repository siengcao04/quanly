<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Auth::user()->orders()
            ->with('orderItems')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('user.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        // Kiểm tra quyền
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        $order->load('orderItems.product');

        return view('user.orders.show', compact('order'));
    }

    public function cancel(Order $order)
    {
        // Kiểm tra quyền
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        // Chỉ được hủy nếu đơn đang chờ xác nhận
        if ($order->status !== 'pending') {
            return back()->with('error', 'Chỉ có thể hủy đơn hàng đang chờ xác nhận!');
        }

        // Hoàn lại số lượng vào kho
        foreach ($order->orderItems as $item) {
            $product = $item->product;
            $product->quantity += $item->quantity;
            $product->save();

            // Lưu lịch sử kho
            $product->inventoryHistories()->create([
                'user_id' => Auth::id(),
                'type' => 'nhập',
                'quantity' => $item->quantity,
                'quantity_before' => $product->quantity - $item->quantity,
                'quantity_after' => $product->quantity,
                'note' => "Hoàn kho do hủy đơn #{$order->order_number}",
            ]);
        }

        $order->update(['status' => 'cancelled']);

        return back()->with('success', 'Đã hủy đơn hàng thành công!');
    }
}

