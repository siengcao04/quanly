@extends('layouts.user')

@section('title', 'Chi Tiết Đơn Hàng #' . $order->order_number)

@section('content')
<div class="container py-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-receipt"></i> Chi Tiết Đơn Hàng</h2>
        <a href="{{ route('user.orders.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Quay Lại
        </a>
    </div>

    <div class="row">
        <!-- Order Information -->
        <div class="col-md-8">
            <!-- Order Status Card -->
            <div class="card mb-3">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h5 class="mb-3">Thông Tin Đơn Hàng</h5>
                            <p><strong>Mã đơn hàng:</strong> <span class="text-primary">{{ $order->order_number }}</span></p>
                            <p><strong>Ngày đặt:</strong> {{ $order->created_at->format('d/m/Y H:i') }}</p>
                            <p><strong>Trạng thái:</strong> 
                                <span class="badge bg-{{ $order->status_color }}">{{ $order->status_label }}</span>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <h5 class="mb-3">Thanh Toán</h5>
                            <p><strong>Phương thức:</strong> 
                                @if($order->payment_method === 'cod')
                                    <span class="badge bg-info">Thanh toán khi nhận hàng</span>
                                @else
                                    <span class="badge bg-success">Chuyển khoản ngân hàng</span>
                                @endif
                            </p>
                            <p><strong>Trạng thái thanh toán:</strong> 
                                @if($order->payment_status === 'paid')
                                    <span class="badge bg-success">Đã thanh toán</span>
                                @else
                                    <span class="badge bg-warning">Chưa thanh toán</span>
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Order Items -->
            <div class="card mb-3">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-cart3"></i> Sản Phẩm Trong Đơn</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Sản phẩm</th>
                                    <th>Đơn giá</th>
                                    <th>Số lượng</th>
                                    <th>Thành tiền</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->orderItems as $item)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @if($item->product && $item->product->image)
                                                    <img src="{{ asset('storage/' . $item->product->image) }}" 
                                                         alt="{{ $item->product_name }}" 
                                                         class="rounded me-2"
                                                         style="width: 50px; height: 50px; object-fit: cover;">
                                                @else
                                                    <div class="bg-light rounded me-2 d-flex align-items-center justify-content-center" 
                                                         style="width: 50px; height: 50px;">
                                                        <i class="bi bi-image text-muted"></i>
                                                    </div>
                                                @endif
                                                <div>
                                                    <strong>{{ $item->product_name }}</strong>
                                                    @if($item->product)
                                                        <br>
                                                        <small class="text-muted">SKU: {{ $item->product->id }}</small>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{ number_format($item->price, 0, ',', '.') }} đ</td>
                                        <td>{{ $item->quantity }}</td>
                                        <td><strong>{{ number_format($item->subtotal, 0, ',', '.') }} đ</strong></td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="table-light">
                                <tr>
                                    <td colspan="3" class="text-end"><strong>Tổng cộng:</strong></td>
                                    <td><strong class="text-danger fs-5">{{ number_format($order->total_amount, 0, ',', '.') }} đ</strong></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Customer & Shipping Info -->
        <div class="col-md-4">
            <!-- Customer Info -->
            <div class="card mb-3">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-person"></i> Thông Tin Khách Hàng</h5>
                </div>
                <div class="card-body">
                    <p><strong>Họ và tên:</strong><br>{{ $order->customer_name }}</p>
                    <p><strong>Email:</strong><br>{{ $order->customer_email }}</p>
                    <p><strong>Số điện thoại:</strong><br>{{ $order->customer_phone }}</p>
                </div>
            </div>

            <!-- Shipping Address -->
            <div class="card mb-3">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-geo-alt"></i> Địa Chỉ Giao Hàng</h5>
                </div>
                <div class="card-body">
                    <p class="mb-0">{{ $order->shipping_address }}</p>
                </div>
            </div>

            <!-- Notes -->
            @if($order->notes)
                <div class="card mb-3">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-sticky"></i> Ghi Chú</h5>
                    </div>
                    <div class="card-body">
                        <p class="mb-0">{{ $order->notes }}</p>
                    </div>
                </div>
            @endif

            <!-- Cancel Button -->
            @if($order->status === 'pending')
                <div class="card border-danger">
                    <div class="card-body text-center">
                        <h6 class="card-title">Hủy Đơn Hàng</h6>
                        <p class="card-text small text-muted">Bạn có thể hủy đơn hàng nếu đơn đang ở trạng thái chờ xử lý</p>
                        <form method="POST" action="{{ route('user.orders.cancel', $order) }}" 
                              onsubmit="return confirm('Bạn có chắc chắn muốn hủy đơn hàng này?')">
                            @csrf
                            <button type="submit" class="btn btn-danger w-100">
                                <i class="bi bi-x-circle"></i> Hủy Đơn Hàng
                            </button>
                        </form>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
