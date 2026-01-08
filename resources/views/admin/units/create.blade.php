@extends('layouts.admin')

@section('title', 'Thêm Đơn Vị Tính')
@section('page-title', 'Thêm Đơn Vị Tính Mới')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Thông Tin Đơn Vị Tính</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.units.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="name" class="form-label">Tên Đơn Vị <span class="text-danger">*</span></label>
                        <input type="text" 
                               class="form-control @error('name') is-invalid @enderror" 
                               id="name" 
                               name="name" 
                               value="{{ old('name') }}"
                               placeholder="Ví dụ: Cái, Hộp, Bộ..."
                               required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="symbol" class="form-label">Ký Hiệu</label>
                        <input type="text" 
                               class="form-control @error('symbol') is-invalid @enderror" 
                               id="symbol" 
                               name="symbol" 
                               value="{{ old('symbol') }}"
                               placeholder="Ví dụ: cái, hộp, bộ...">
                        @error('symbol')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Tùy chọn - ký hiệu rút gọn của đơn vị</small>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.units.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Quay Lại
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle"></i> Lưu Đơn Vị
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
