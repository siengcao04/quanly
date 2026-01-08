@extends('layouts.admin')

@section('title', 'Quản Lý Đơn Vị Tính')
@section('page-title', 'Quản Lý Đơn Vị Tính')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">Danh Sách Đơn Vị Tính</h4>
    <a href="{{ route('admin.units.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Thêm Đơn Vị Tính
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Tên Đơn Vị</th>
                        <th>Ký Hiệu</th>
                        <th>Số Sản Phẩm</th>
                        <th>Hành Động</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($units as $unit)
                    <tr>
                        <td>{{ $unit->id }}</td>
                        <td><strong>{{ $unit->name }}</strong></td>
                        <td>
                            @if($unit->symbol)
                                <span class="badge bg-secondary">{{ $unit->symbol }}</span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-info">{{ $unit->products_count }}</span>
                        </td>
                        <td>
                            <a href="{{ route('admin.units.edit', $unit->id) }}" 
                               class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('admin.units.destroy', $unit->id) }}" 
                                  method="POST" 
                                  class="d-inline"
                                  onsubmit="return confirm('Bạn có chắc chắn muốn xóa đơn vị tính này?');">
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
                        <td colspan="5" class="text-center">Chưa có đơn vị tính nào.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="mt-4">
    {{ $units->links() }}
</div>
@endsection
