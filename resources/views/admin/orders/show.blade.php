@extends('layouts.admin')

@section('title', 'Chi Tiết Đơn Hàng #' . $order->order_number)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-receipt"></i> Chi Tiết Đơn Hàng</h2>
    <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Quay Lại
    </a>
</div>

<div class="row">
    <!-- Left Column -->
    <div class="col-md-8">
        <!-- Order Info Card -->
        <div class="card mb-3">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-info-circle"></i> Thông Tin Đơn Hàng</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Mã đơn hàng:</strong> <span class="text-primary">{{ $order->order_number }}</span></p>
                        <p><strong>Ngày đặt:</strong> {{ $order->created_at->format('d/m/Y H:i') }}</p>
                        <p><strong>Khách hàng:</strong> 
                            @if($order->user)
                                <a href="#" class="text-decoration-none">{{ $order->user->name }}</a>
                            @else
                                <span class="text-muted">Khách vãng lai</span>
                            @endif
                        </p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Trạng thái:</strong> 
                            <span class="badge bg-{{ $order->status_color }}">{{ $order->status_label }}</span>
                        </p>
                        <p><strong>Phương thức TT:</strong> 
                            @if($order->payment_method === 'cod')
                                <span class="badge bg-info">Thanh toán khi nhận hàng</span>
                            @else
                                <span class="badge bg-success">Chuyển khoản ngân hàng</span>
                            @endif
                        </p>
                        <p><strong>Trạng thái TT:</strong> 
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
                                                    <small class="text-muted">ID: {{ $item->product->id }}</small>
                                                @else
                                                    <br>
                                                    <small class="text-danger">Sản phẩm đã bị xóa</small>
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

    <!-- Right Column -->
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
        @if($order->note)
            <div class="card mb-3">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-sticky"></i> Ghi Chú</h5>
                </div>
                <div class="card-body">
                    <p class="mb-0">{{ $order->note }}</p>
                </div>
            </div>
        @endif

        <!-- Update Status -->
        <div class="card mb-3 border-primary">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-arrow-repeat"></i> Cập Nhật Trạng Thái Đơn</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.orders.updateStatus', $order) }}">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">Trạng thái đơn hàng</label>
                        <select name="status" class="form-select" required>
                            <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Chờ xác nhận</option>
                            <option value="confirmed" {{ $order->status === 'confirmed' ? 'selected' : '' }}>Đã xác nhận</option>
                            <option value="shipping" {{ $order->status === 'shipping' ? 'selected' : '' }}>Đang giao hàng</option>
                            <option value="completed" {{ $order->status === 'completed' ? 'selected' : '' }}>Hoàn thành</option>
                            <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Đã hủy</option>
                        </select>
                        <small class="text-muted">
                            <strong>Lưu ý:</strong> Chỉ có thể chuyển theo quy trình:
                            Chờ xác nhận → Đã xác nhận → Đang giao → Hoàn thành
                        </small>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-check-circle"></i> Cập Nhật Trạng Thái
                    </button>
                </form>
            </div>
        </div>

        <!-- Update Payment Status -->
        <div class="card border-success">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="bi bi-cash"></i> Cập Nhật Thanh Toán</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.orders.updatePaymentStatus', $order) }}">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">Trạng thái thanh toán</label>
                        <select name="payment_status" class="form-select" required>
                            <option value="unpaid" {{ $order->payment_status === 'unpaid' ? 'selected' : '' }}>Chưa thanh toán</option>
                            <option value="paid" {{ $order->payment_status === 'paid' ? 'selected' : '' }}>Đã thanh toán</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-success w-100">
                        <i class="bi bi-check-circle"></i> Cập Nhật Thanh Toán
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
