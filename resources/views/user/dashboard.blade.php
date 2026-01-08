@extends('layouts.user')

@section('title', 'Danh Sách Sản Phẩm')

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <h2><i class="bi bi-box-seam"></i> Danh Sách Sản Phẩm</h2>
        <p class="text-muted">Khám phá các sản phẩm của chúng tôi</p>
    </div>
</div>

<!-- Filter & Search -->
<div class="card mb-4">
    <div class="card-body">
        <form action="{{ route('user.dashboard') }}" method="GET">
            <div class="row g-3">
                <div class="col-md-4">
                    <input type="text" 
                           class="form-control" 
                           name="search" 
                           placeholder="Tìm kiếm sản phẩm..."
                           value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <select class="form-select" name="category_id">
                        <option value="">Tất cả danh mục</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" 
                                    {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <select class="form-select" name="sort">
                        <option value="">Mặc định</option>
                        <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>
                            Giá tăng dần
                        </option>
                        <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>
                            Giá giảm dần
                        </option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search"></i> Tìm kiếm
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Products Grid -->
@if($products->count() > 0)
<div class="row g-4 mb-4">
    @foreach($products as $product)
    <div class="col-md-3">
        <div class="card h-100 shadow-sm">
            @if($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" 
                     class="card-img-top" 
                     alt="{{ $product->name }}"
                     style="height: 200px; object-fit: cover;">
            @else
                <div class="bg-light d-flex align-items-center justify-content-center" 
                     style="height: 200px;">
                    <i class="bi bi-image text-muted" style="font-size: 3rem;"></i>
                </div>
            @endif
            <div class="card-body">
                <h6 class="card-title">{{ $product->name }}</h6>
                <p class="text-muted small mb-2">
                    <i class="bi bi-tag"></i> {{ $product->category->name }}
                </p>
                <div class="d-flex justify-content-between align-items-center">
                    <span class="text-primary fw-bold">
                        {{ number_format($product->price, 0, ',', '.') }}đ
                    </span>
                    @if($product->quantity > 0)
                        <span class="badge bg-success">Còn hàng</span>
                    @else
                        <span class="badge bg-danger">Hết hàng</span>
                    @endif
                </div>
            </div>
            <div class="card-footer bg-white">
                <a href="{{ route('user.products.show', $product->id) }}" 
                   class="btn btn-outline-primary btn-sm w-100">
                    <i class="bi bi-eye"></i> Xem Chi Tiết
                </a>
            </div>
        </div>
    </div>
    @endforeach
</div>

<!-- Pagination -->
<div class="d-flex justify-content-center">
    {{ $products->links() }}
</div>
@else
<div class="alert alert-info text-center">
    <i class="bi bi-info-circle"></i> Không tìm thấy sản phẩm nào.
</div>
@endif
@endsection
