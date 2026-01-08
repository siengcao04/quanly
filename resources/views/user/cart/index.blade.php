@extends('layouts.user')

@section('title', 'Giỏ Hàng')

@section('content')
<div class="container py-4">
    <h2 class="mb-4"><i class="bi bi-cart"></i> Giỏ Hàng Của Bạn</h2>

    @if($cartItems->count() > 0)
        <div class="row">
            <!-- Cart Items -->
            <div class="col-md-8">
                <div class="card">
                    <div class="card-body">
                        @foreach($cartItems as $item)
                            <div class="row align-items-center border-bottom py-3">
                                <!-- Product Image -->
                                <div class="col-md-2">
                                    @if($item->product->image)
                                        <img src="{{ asset('storage/' . $item->product->image) }}" 
                                             alt="{{ $item->product->name }}" 
                                             class="img-fluid rounded">
                                    @else
                                        <div class="bg-secondary text-white d-flex align-items-center justify-content-center rounded" 
                                             style="height: 80px;">
                                            <i class="bi bi-image"></i>
                                        </div>
                                    @endif
                                </div>

                                <!-- Product Info -->
                                <div class="col-md-4">
                                    <h5>{{ $item->product->name }}</h5>
                                    <p class="text-muted mb-0">
                                        <small>{{ $item->product->category->name }}</small>
                                    </p>
                                    <p class="text-primary fw-bold mb-0">
                                        {{ number_format($item->price, 0, ',', '.') }} đ
                                    </p>
                                </div>

                                <!-- Quantity -->
                                <div class="col-md-3">
                                    <form method="POST" action="{{ route('user.cart.update', $item) }}" class="d-flex align-items-center">
                                        @csrf
                                        @method('PUT')
                                        <input type="number" 
                                               name="quantity" 
                                               value="{{ $item->quantity }}" 
                                               min="1" 
                                               max="{{ $item->product->quantity }}"
                                               class="form-control form-control-sm me-2"
                                               style="width: 80px;"
                                               onchange="this.form.submit()">
                                        <small class="text-muted">
                                            / {{ $item->product->quantity }} có sẵn
                                        </small>
                                    </form>
                                </div>

                                <!-- Subtotal & Remove -->
                                <div class="col-md-3 text-end">
                                    <p class="fw-bold mb-2">
                                        {{ number_format($item->subtotal, 0, ',', '.') }} đ
                                    </p>
                                    <form method="POST" action="{{ route('user.cart.destroy', $item) }}" 
                                          onsubmit="return confirm('Xóa sản phẩm này?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i> Xóa
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach

                        <!-- Clear Cart -->
                        <div class="text-end mt-3">
                            <form method="POST" action="{{ route('user.cart.clear') }}" 
                                  class="d-inline"
                                  onsubmit="return confirm('Xóa toàn bộ giỏ hàng?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-secondary">
                                    <i class="bi bi-trash"></i> Xóa Toàn Bộ
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Tổng Đơn Hàng</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Tạm tính:</span>
                            <strong>{{ number_format($total, 0, ',', '.') }} đ</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Phí vận chuyển:</span>
                            <strong class="text-success">Miễn phí</strong>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between mb-3">
                            <h5>Tổng cộng:</h5>
                            <h5 class="text-danger">{{ number_format($total, 0, ',', '.') }} đ</h5>
                        </div>

                        <a href="{{ route('user.checkout.index') }}" class="btn btn-primary w-100 mb-2">
                            <i class="bi bi-credit-card"></i> Tiến Hành Thanh Toán
                        </a>
                        <a href="{{ route('user.dashboard') }}" class="btn btn-outline-secondary w-100">
                            <i class="bi bi-arrow-left"></i> Tiếp Tục Mua Hàng
                        </a>
                    </div>
                </div>

                <!-- Cart Info -->
                <div class="card mt-3">
                    <div class="card-body">
                        <h6><i class="bi bi-info-circle"></i> Thông tin</h6>
                        <ul class="small mb-0">
                            <li>Miễn phí vận chuyển toàn quốc</li>
                            <li>Thanh toán khi nhận hàng (COD)</li>
                            <li>Đổi trả trong 7 ngày</li>
                            <li>Bảo hành chính hãng</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    @else
        <!-- Empty Cart -->
        <div class="text-center py-5">
            <i class="bi bi-cart-x" style="font-size: 5rem; color: #ccc;"></i>
            <h3 class="mt-3">Giỏ hàng của bạn đang trống</h3>
            <p class="text-muted">Hãy thêm sản phẩm vào giỏ hàng để tiếp tục mua sắm</p>
            <a href="{{ route('user.dashboard') }}" class="btn btn-primary mt-3">
                <i class="bi bi-shop"></i> Khám Phá Sản Phẩm
            </a>
        </div>
    @endif
</div>
@endsection
