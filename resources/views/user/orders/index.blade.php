@extends('layouts.user')

@section('title', 'Đơn Hàng Của Tôi')

@section('content')
<div class="container py-4">
    <h2 class="mb-4"><i class="bi bi-bag-check"></i> Đơn Hàng Của Tôi</h2>

    @if($orders->count() > 0)
        <div class="row">
            @foreach($orders as $order)
                <div class="col-md-12 mb-3">
                    <div class="card">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-md-2">
                                    <h6 class="mb-1">Mã đơn hàng</h6>
                                    <strong class="text-primary">{{ $order->order_number }}</strong>
                                </div>
                                <div class="col-md-2">
                                    <h6 class="mb-1">Ngày đặt</h6>
                                    <small>{{ $order->created_at->format('d/m/Y H:i') }}</small>
                                </div>
                                <div class="col-md-2">
                                    <h6 class="mb-1">Tổng tiền</h6>
                                    <strong class="text-danger">{{ number_format($order->total_amount, 0, ',', '.') }} đ</strong>
                                </div>
                                <div class="col-md-2">
                                    <h6 class="mb-1">Trạng thái</h6>
                                    <span class="badge bg-{{ $order->status_color }}">
                                        {{ $order->status_label }}
                                    </span>
                                </div>
                                <div class="col-md-2">
                                    <h6 class="mb-1">Sản phẩm</h6>
                                    <small>{{ $order->orderItems->count() }} sản phẩm</small>
                                </div>
                                <div class="col-md-2 text-end">
                                    <a href="{{ route('user.orders.show', $order) }}" class="btn btn-sm btn-primary mb-1">
                                        <i class="bi bi-eye"></i> Chi tiết
                                    </a>
                                    @if($order->status === 'pending')
                                        <form method="POST" action="{{ route('user.orders.cancel', $order) }}" 
                                              class="d-inline"
                                              onsubmit="return confirm('Bạn có chắc muốn hủy đơn này?')">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="bi bi-x-circle"></i> Hủy
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-4">
            {{ $orders->links() }}
        </div>
    @else
        <div class="text-center py-5">
            <i class="bi bi-bag-x" style="font-size: 5rem; color: #ccc;"></i>
            <h3 class="mt-3">Bạn chưa có đơn hàng nào</h3>
            <p class="text-muted">Hãy mua sắm và tạo đơn hàng đầu tiên của bạn</p>
            <a href="{{ route('user.dashboard') }}" class="btn btn-primary mt-3">
                <i class="bi bi-shop"></i> Mua Sắm Ngay
            </a>
        </div>
    @endif
</div>
@endsection
