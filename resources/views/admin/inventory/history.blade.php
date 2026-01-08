@extends('layouts.admin')

@section('title', 'Lịch Sử Kho - ' . $product->name)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-clock-history"></i> Lịch Sử Kho Hàng</h2>
    <a href="{{ route('admin.inventory.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Quay lại
    </a>
</div>

<!-- Product Info Card -->
<div class="card mb-4">
    <div class="card-body">
        <div class="row align-items-center">
            <div class="col-md-2 text-center">
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" 
                         alt="{{ $product->name }}" 
                         class="img-thumbnail"
                         width="100">
                @else
                    <div class="bg-secondary text-white d-flex align-items-center justify-content-center mx-auto" 
                         style="width: 100px; height: 100px;">
                        <i class="bi bi-image" style="font-size: 2rem;"></i>
                    </div>
                @endif
            </div>
            <div class="col-md-10">
                <h4>{{ $product->name }}</h4>
                <p class="mb-1">
                    <strong>Danh mục:</strong> {{ $product->category->name }} | 
                    <strong>Đơn vị:</strong> {{ $product->unit->name }}
                </p>
                <p class="mb-1">
                    <strong>Giá:</strong> {{ number_format($product->price, 0, ',', '.') }} đ
                </p>
                <p class="mb-0">
                    <strong>Số lượng hiện tại:</strong> 
                    @if($product->quantity == 0)
                        <span class="badge bg-danger">{{ $product->quantity }}</span>
                    @elseif($product->quantity <= 5)
                        <span class="badge bg-warning">{{ $product->quantity }}</span>
                    @else
                        <span class="badge bg-success">{{ $product->quantity }}</span>
                    @endif
                </p>
            </div>
        </div>
    </div>
</div>

<!-- History Table -->
<div class="card">
    <div class="card-body">
        <h5 class="card-title mb-3">Lịch Sử Giao Dịch</h5>
        
        @if($histories->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="8%">ID</th>
                            <th width="12%">Loại</th>
                            <th width="12%">Số lượng</th>
                            <th width="12%">SL Trước</th>
                            <th width="12%">SL Sau</th>
                            <th width="20%">Ghi chú</th>
                            <th width="15%">Người thực hiện</th>
                            <th width="9%">Thời gian</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($histories as $history)
                            <tr>
                                <td>{{ $history->id }}</td>
                                <td>
                                    @if($history->type == 'nhập')
                                        <span class="badge bg-success">
                                            <i class="bi bi-arrow-down-circle"></i> Nhập
                                        </span>
                                    @elseif($history->type == 'xuất')
                                        <span class="badge bg-danger">
                                            <i class="bi bi-arrow-up-circle"></i> Xuất
                                        </span>
                                    @else
                                        <span class="badge bg-warning">
                                            <i class="bi bi-pencil-square"></i> Điều chỉnh
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    @if($history->quantity > 0)
                                        <span class="text-success fw-bold">+{{ $history->quantity }}</span>
                                    @else
                                        <span class="text-danger fw-bold">{{ $history->quantity }}</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-secondary">{{ $history->quantity_before }}</span>
                                </td>
                                <td>
                                    <span class="badge bg-primary">{{ $history->quantity_after }}</span>
                                </td>
                                <td>
                                    <small>{{ $history->note ?? '-' }}</small>
                                </td>
                                <td>
                                    <i class="bi bi-person-circle"></i> {{ $history->user->name }}
                                </td>
                                <td>
                                    <small>
                                        {{ $history->created_at->format('d/m/Y') }}
                                        <br>
                                        {{ $history->created_at->format('H:i') }}
                                    </small>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-between align-items-center mt-3">
                <div>
                    Hiển thị {{ $histories->firstItem() }} - {{ $histories->lastItem() }} 
                    trong tổng số {{ $histories->total() }} giao dịch
                </div>
                <div>
                    {{ $histories->links() }}
                </div>
            </div>
        @else
            <div class="text-center py-5">
                <i class="bi bi-inbox" style="font-size: 4rem; color: #ccc;"></i>
                <p class="text-muted mt-3">Chưa có giao dịch nào</p>
            </div>
        @endif
    </div>
</div>
@endsection
