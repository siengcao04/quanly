@extends('layouts.admin')

@section('title', 'Quản Lý Kho Hàng')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-clipboard-data"></i> Quản Lý Kho Hàng</h2>
    <a href="{{ route('admin.inventory-histories.index') }}" class="btn btn-outline-primary">
        <i class="bi bi-clock-history"></i> Xem Lịch Sử
    </a>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <h5 class="card-title">Tổng Sản Phẩm</h5>
                <h2>{{ $products->total() }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h5 class="card-title">Còn Hàng</h5>
                <h2>{{ $products->where('quantity', '>', 5)->count() }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <h5 class="card-title">Sắp Hết</h5>
                <h2>{{ $products->where('quantity', '>', 0)->where('quantity', '<=', 5)->count() }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-danger">
            <div class="card-body">
                <h5 class="card-title">Hết Hàng</h5>
                <h2>{{ $products->where('quantity', 0)->count() }}</h2>
            </div>
        </div>
    </div>
</div>

<!-- Products Inventory Table -->
<div class="card">
    <div class="card-body">
        @if($products->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="5%">ID</th>
                            <th width="10%">Hình ảnh</th>
                            <th width="25%">Sản phẩm</th>
                            <th width="15%">Danh mục</th>
                            <th width="10%">Đơn vị</th>
                            <th width="10%">Số lượng</th>
                            <th width="10%">Giá</th>
                            <th width="10%">Giao dịch</th>
                            <th width="5%">Chi tiết</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $product)
                            <tr>
                                <td>{{ $product->id }}</td>
                                <td>
                                    @if($product->image)
                                        <img src="{{ asset('storage/' . $product->image) }}" 
                                             alt="{{ $product->name }}" 
                                             class="img-thumbnail"
                                             width="50" height="50">
                                    @else
                                        <div class="bg-secondary text-white d-flex align-items-center justify-content-center" 
                                             style="width: 50px; height: 50px;">
                                            <i class="bi bi-image"></i>
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <strong>{{ $product->name }}</strong>
                                </td>
                                <td>{{ $product->category->name }}</td>
                                <td>{{ $product->unit->name }}</td>
                                <td>
                                    @if($product->quantity == 0)
                                        <span class="badge bg-danger">{{ $product->quantity }}</span>
                                    @elseif($product->quantity <= 5)
                                        <span class="badge bg-warning">{{ $product->quantity }}</span>
                                    @else
                                        <span class="badge bg-success">{{ $product->quantity }}</span>
                                    @endif
                                </td>
                                <td>{{ number_format($product->price, 0, ',', '.') }} đ</td>
                                <td>
                                    <span class="badge bg-info">
                                        {{ $product->inventory_histories_count }} giao dịch
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('admin.inventory.history', $product) }}" 
                                       class="btn btn-sm btn-primary">
                                        <i class="bi bi-clock-history"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-between align-items-center mt-3">
                <div>
                    Hiển thị {{ $products->firstItem() }} - {{ $products->lastItem() }} 
                    trong tổng số {{ $products->total() }} sản phẩm
                </div>
                <div>
                    {{ $products->links() }}
                </div>
            </div>
        @else
            <div class="text-center py-5">
                <i class="bi bi-inbox" style="font-size: 4rem; color: #ccc;"></i>
                <p class="text-muted mt-3">Không có sản phẩm nào trong kho</p>
            </div>
        @endif
    </div>
</div>
@endsection
