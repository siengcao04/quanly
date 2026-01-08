@extends('layouts.admin')

@section('title', 'Quản Lý Sản Phẩm')
@section('page-title', 'Quản Lý Sản Phẩm')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">Danh Sách Sản Phẩm</h4>
    <div>
        <a href="{{ route('admin.products.trashed') }}" class="btn btn-secondary me-2">
            <i class="bi bi-trash"></i> Thùng Rác
        </a>
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Thêm Sản Phẩm
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Hình Ảnh</th>
                        <th>Tên Sản Phẩm</th>
                        <th>Danh Mục</th>
                        <th>Giá</th>
                        <th>Số Lượng</th>
                        <th>Đơn Vị</th>
                        <th>Hành Động</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                    <tr>
                        <td>{{ $product->id }}</td>
                        <td>
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" 
                                     alt="{{ $product->name }}" 
                                     style="width: 50px; height: 50px; object-fit: cover;"
                                     class="rounded">
                            @else
                                <div class="bg-light d-flex align-items-center justify-content-center rounded" 
                                     style="width: 50px; height: 50px;">
                                    <i class="bi bi-image text-muted"></i>
                                </div>
                            @endif
                        </td>
                        <td><strong>{{ $product->name }}</strong></td>
                        <td>{{ $product->category->name }}</td>
                        <td><strong class="text-primary">{{ number_format($product->price, 0, ',', '.') }}đ</strong></td>
                        <td>
                            @if($product->quantity < 5)
                                <span class="badge bg-danger">{{ $product->quantity }}</span>
                            @elseif($product->quantity < 10)
                                <span class="badge bg-warning">{{ $product->quantity }}</span>
                            @else
                                <span class="badge bg-success">{{ $product->quantity }}</span>
                            @endif
                        </td>
                        <td>{{ $product->unit ? $product->unit->name : '-' }}</td>
                        <td>
                            <a href="{{ route('admin.products.edit', $product->id) }}" 
                               class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('admin.products.destroy', $product->id) }}" 
                                  method="POST" 
                                  class="d-inline"
                                  onsubmit="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center">Chưa có sản phẩm nào.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="mt-4">
    {{ $products->links() }}
</div>
@endsection
