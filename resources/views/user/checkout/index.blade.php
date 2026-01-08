@extends('layouts.user')

@section('title', 'Thanh Toán')

@section('content')
<div class="container py-4">
    <h2 class="mb-4"><i class="bi bi-credit-card"></i> Thanh Toán</h2>

    <form method="POST" action="{{ route('user.checkout.store') }}">
        @csrf
        
        <div class="row">
            <!-- Thông tin khách hàng -->
            <div class="col-md-7">
                <div class="card mb-3">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Thông Tin Khách Hàng</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Họ và tên <span class="text-danger">*</span></label>
                            <input type="text" name="customer_name" 
                                   class="form-control @error('customer_name') is-invalid @enderror" 
                                   value="{{ old('customer_name', auth()->user()->name) }}" 
                                   required>
                            @error('customer_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" name="customer_email" 
                                       class="form-control @error('customer_email') is-invalid @enderror" 
                                       value="{{ old('customer_email', auth()->user()->email) }}" 
                                       required>
                                @error('customer_email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Số điện thoại <span class="text-danger">*</span></label>
                                <input type="tel" name="customer_phone" 
                                       class="form-control @error('customer_phone') is-invalid @enderror" 
                                       value="{{ old('customer_phone') }}" 
                                       required>
                                @error('customer_phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Địa chỉ giao hàng <span class="text-danger">*</span></label>
                            <textarea name="shipping_address" 
                                      rows="3" 
                                      class="form-control @error('shipping_address') is-invalid @enderror" 
                                      required>{{ old('shipping_address') }}</textarea>
                            @error('shipping_address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Ghi chú</label>
                            <textarea name="note" 
                                      rows="2" 
                                      class="form-control" 
                                      placeholder="Ghi chú cho đơn hàng (nếu có)">{{ old('note') }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Phương thức thanh toán <span class="text-danger">*</span></label>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="payment_method" 
                                       id="cod" value="cod" 
                                       {{ old('payment_method', 'cod') == 'cod' ? 'checked' : '' }}>
                                <label class="form-check-label" for="cod">
                                    <i class="bi bi-cash"></i> Thanh toán khi nhận hàng (COD)
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="payment_method" 
                                       id="bank_transfer" value="bank_transfer"
                                       {{ old('payment_method') == 'bank_transfer' ? 'checked' : '' }}>
                                <label class="form-check-label" for="bank_transfer">
                                    <i class="bi bi-bank"></i> Chuyển khoản ngân hàng
                                </label>
                            </div>
                            @error('payment_method')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Đơn hàng -->
            <div class="col-md-5">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">Đơn Hàng Của Bạn</h5>
                    </div>
                    <div class="card-body">
                        @foreach($cartItems as $item)
                            <div class="d-flex justify-content-between mb-2 pb-2 border-bottom">
                                <div class="flex-grow-1">
                                    <strong>{{ $item->product->name }}</strong>
                                    <br>
                                    <small class="text-muted">{{ number_format($item->price, 0, ',', '.') }} đ × {{ $item->quantity }}</small>
                                </div>
                                <div class="text-end">
                                    <strong>{{ number_format($item->subtotal, 0, ',', '.') }} đ</strong>
                                </div>
                            </div>
                        @endforeach

                        <div class="d-flex justify-content-between mt-3 pt-3 border-top">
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

                        <button type="submit" class="btn btn-primary w-100 btn-lg">
                            <i class="bi bi-check-circle"></i> Đặt Hàng
                        </button>
                        <a href="{{ route('user.cart.index') }}" class="btn btn-outline-secondary w-100 mt-2">
                            <i class="bi bi-arrow-left"></i> Quay Lại Giỏ Hàng
                        </a>
                    </div>
                </div>

                <div class="alert alert-info mt-3">
                    <small>
                        <i class="bi bi-info-circle"></i> 
                        Bằng việc đặt hàng, bạn đồng ý với 
                        <a href="#">Điều khoản sử dụng</a> của chúng tôi.
                    </small>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
