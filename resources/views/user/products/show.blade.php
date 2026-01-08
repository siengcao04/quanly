@extends('layouts.user')

@section('title', $product->name)

@section('content')
<div class="row">
    <div class="col-md-12 mb-3">
        <a href="{{ route('user.dashboard') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left"></i> Quay Lại
        </a>
    </div>
</div>

<div class="row">
    <!-- Hình ảnh sản phẩm -->
    <div class="col-md-5">
        <div class="card">
            <div class="card-body text-center">
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" 
                         alt="{{ $product->name }}" 
                         class="img-fluid rounded"
                         style="max-height: 400px;">
                @else
                    <div class="bg-light d-flex align-items-center justify-content-center rounded" 
                         style="height: 400px;">
                        <i class="bi bi-image text-muted" style="font-size: 5rem;"></i>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Thông tin sản phẩm -->
    <div class="col-md-7">
        <div class="card">
            <div class="card-body">
                <h2 class="mb-3">{{ $product->name }}</h2>
                
                <div class="mb-3">
                    <span class="badge bg-primary">{{ $product->category->name }}</span>
                    @if($product->quantity > 0)
                        <span class="badge bg-success">Còn hàng</span>
                    @else
                        <span class="badge bg-danger">Hết hàng</span>
                    @endif
                </div>

                <h3 class="text-primary mb-4">{{ number_format($product->price, 0, ',', '.') }}đ</h3>

                <div class="table-responsive mb-4">
                    <table class="table">
                        <tr>
                            <th style="width: 30%;">Danh mục:</th>
                            <td>{{ $product->category->name }}</td>
                        </tr>
                        @if($product->unit)
                        <tr>
                            <th>Đơn vị tính:</th>
                            <td>{{ $product->unit->name }}</td>
                        </tr>
                        @endif
                        <tr>
                            <th>Số lượng:</th>
                            <td>
                                @if($product->quantity > 0)
                                    <strong class="text-success">{{ $product->quantity }}</strong>
                                @else
                                    <strong class="text-danger">Hết hàng</strong>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Mã sản phẩm:</th>
                            <td><code>SP{{ str_pad($product->id, 5, '0', STR_PAD_LEFT) }}</code></td>
                        </tr>
                    </table>
                </div>

                @if($product->description)
                <div class="mb-4">
                    <h5>Mô Tả Sản Phẩm</h5>
                    <p class="text-muted">{{ $product->description }}</p>
                </div>
                @endif

                <!-- Add to Cart Form -->
                @if($product->quantity > 0)
                    <form method="POST" action="{{ route('user.cart.add', $product) }}" class="mb-3">
                        @csrf
                        <div class="row align-items-end">
                            <div class="col-md-4">
                                <label class="form-label">Số lượng:</label>
                                <input type="number" 
                                       name="quantity" 
                                       value="1" 
                                       min="1" 
                                       max="{{ $product->quantity }}"
                                       class="form-control"
                                       required>
                            </div>
                            <div class="col-md-8">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="bi bi-cart-plus"></i> Thêm Vào Giỏ Hàng
                                </button>
                                <a href="{{ route('user.cart.index') }}" class="btn btn-outline-secondary btn-lg">
                                    <i class="bi bi-cart"></i> Xem Giỏ Hàng
                                </a>
                            </div>
                        </div>
                    </form>
                @else
                    <div class="alert alert-danger">
                        <i class="bi bi-exclamation-triangle"></i> Sản phẩm tạm thời hết hàng
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Sản phẩm liên quan -->
@if($relatedProducts->count() > 0)
<div class="row mt-5">
    <div class="col-md-12">
        <h4 class="mb-4">Sản Phẩm Liên Quan</h4>
    </div>
    @foreach($relatedProducts as $related)
    <div class="col-md-3">
        <div class="card h-100 shadow-sm">
            @if($related->image)
                <img src="{{ asset('storage/' . $related->image) }}" 
                     class="card-img-top" 
                     alt="{{ $related->name }}"
                     style="height: 200px; object-fit: cover;">
            @else
                <div class="bg-light d-flex align-items-center justify-content-center" 
                     style="height: 200px;">
                    <i class="bi bi-image text-muted" style="font-size: 3rem;"></i>
                </div>
            @endif
            <div class="card-body">
                <h6 class="card-title">{{ $related->name }}</h6>
                <p class="text-primary fw-bold mb-2">
                    {{ number_format($related->price, 0, ',', '.') }}đ
                </p>
                <a href="{{ route('user.products.show', $related->id) }}" 
                   class="btn btn-outline-primary btn-sm w-100">
                    <i class="bi bi-eye"></i> Xem Chi Tiết
                </a>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endif
@endsection
