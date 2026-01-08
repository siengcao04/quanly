@extends('layouts.admin')

@section('title', 'Lịch Sử Kho Hàng')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-clock-history"></i> Lịch Sử Kho Hàng</h2>
</div>

<!-- Filter Form -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.inventory-histories.index') }}" class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Sản phẩm</label>
                <select name="product_id" class="form-select">
                    <option value="">-- Tất cả --</option>
                    @foreach($products as $product)
                        <option value="{{ $product->id }}" {{ request('product_id') == $product->id ? 'selected' : '' }}>
                            {{ $product->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2">
                <label class="form-label">Người thực hiện</label>
                <select name="user_id" class="form-select">
                    <option value="">-- Tất cả --</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                            {{ $user->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2">
                <label class="form-label">Loại giao dịch</label>
                <select name="type" class="form-select">
                    <option value="">-- Tất cả --</option>
                    <option value="nhập" {{ request('type') == 'nhập' ? 'selected' : '' }}>Nhập</option>
                    <option value="xuất" {{ request('type') == 'xuất' ? 'selected' : '' }}>Xuất</option>
                    <option value="điều chỉnh" {{ request('type') == 'điều chỉnh' ? 'selected' : '' }}>Điều chỉnh</option>
                </select>
            </div>

            <div class="col-md-2">
                <label class="form-label">Từ ngày</label>
                <input type="date" name="from_date" class="form-control" value="{{ request('from_date') }}">
            </div>

            <div class="col-md-2">
                <label class="form-label">Đến ngày</label>
                <input type="date" name="to_date" class="form-control" value="{{ request('to_date') }}">
            </div>

            <div class="col-md-1 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-search"></i> Lọc
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Histories Table -->
<div class="card">
    <div class="card-body">
        @if($histories->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="5%">ID</th>
                            <th width="20%">Sản phẩm</th>
                            <th width="10%">Loại</th>
                            <th width="10%">Số lượng</th>
                            <th width="12%">SL Trước</th>
                            <th width="12%">SL Sau</th>
                            <th width="15%">Người thực hiện</th>
                            <th width="16%">Thời gian</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($histories as $history)
                            <tr>
                                <td>{{ $history->id }}</td>
                                <td>
                                    <strong>{{ $history->product->name }}</strong>
                                    @if($history->note)
                                        <br>
                                        <small class="text-muted">
                                            <i class="bi bi-info-circle"></i> {{ $history->note }}
                                        </small>
                                    @endif
                                </td>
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
                                    <i class="bi bi-person-circle"></i> {{ $history->user->name }}
                                </td>
                                <td>
                                    <small>
                                        <i class="bi bi-calendar3"></i> 
                                        {{ $history->created_at->format('d/m/Y') }}
                                        <br>
                                        <i class="bi bi-clock"></i> 
                                        {{ $history->created_at->format('H:i:s') }}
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
                    trong tổng số {{ $histories->total() }} bản ghi
                </div>
                <div>
                    {{ $histories->links() }}
                </div>
            </div>
        @else
            <div class="text-center py-5">
                <i class="bi bi-inbox" style="font-size: 4rem; color: #ccc;"></i>
                <p class="text-muted mt-3">Không có lịch sử giao dịch nào</p>
            </div>
        @endif
    </div>
</div>
@endsection
