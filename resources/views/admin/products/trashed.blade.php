@extends('layouts.admin')

@section('title', 'Thùng Rác - Sản Phẩm')
@section('page-title', 'Thùng Rác - Sản Phẩm Đã Xóa')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">Sản Phẩm Đã Xóa</h4>
    <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Quay Lại
    </a>
</div>

<div class="card">
    <div class="card-body">
        @if($products->count() > 0)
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
                        <th>Ngày Xóa</th>
                        <th>Hành Động</th>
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
                        <td><span class="badge bg-secondary">{{ $product->quantity }}</span></td>
                        <td>{{ $product->deleted_at->format('d/m/Y H:i') }}</td>
                        <td>
                            <form action="{{ route('admin.products.restore', $product->id) }}" 
                                  method="POST" 
                                  class="d-inline"
                                  onsubmit="return confirm('Bạn có chắc chắn muốn khôi phục sản phẩm này?');">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-success">
                                    <i class="bi bi-arrow-counterclockwise"></i> Khôi Phục
                                </button>
                            </form>
                            <form action="{{ route('admin.products.forceDelete', $product->id) }}" 
                                  method="POST" 
                                  class="d-inline"
                                  onsubmit="return confirm('CẢNH BÁO: Sản phẩm sẽ bị xóa vĩnh viễn và không thể khôi phục! Bạn có chắc chắn?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="bi bi-trash-fill"></i> Xóa Vĩnh Viễn
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="alert alert-info text-center mb-0">
            <i class="bi bi-info-circle"></i> Thùng rác trống.
        </div>
        @endif
    </div>
</div>

@if($products->count() > 0)
<div class="mt-4">
    {{ $products->links() }}
</div>
@endif
@endsection
