@extends('layouts.admin')

@section('title', 'Sửa Đơn Vị Tính')
@section('page-title', 'Sửa Đơn Vị Tính')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Chỉnh Sửa Đơn Vị: {{ $unit->name }}</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.units.update', $unit->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label for="name" class="form-label">Tên Đơn Vị <span class="text-danger">*</span></label>
                        <input type="text" 
                               class="form-control @error('name') is-invalid @enderror" 
                               id="name" 
                               name="name" 
                               value="{{ old('name', $unit->name) }}"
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
                               value="{{ old('symbol', $unit->symbol) }}">
                        @error('symbol')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.units.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Quay Lại
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle"></i> Cập Nhật
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
