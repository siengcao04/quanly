@extends('layouts.user')

@section('title', 'Hồ Sơ Cá Nhân')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="bi bi-person-circle"></i> Hồ Sơ Cá Nhân</h4>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('user.profile.update') }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <!-- Avatar Section -->
                        <div class="text-center mb-4">
                            <div class="mb-3">
                                @if($user->avatar)
                                    <img src="{{ asset('storage/' . $user->avatar) }}" 
                                         alt="{{ $user->name }}" 
                                         class="rounded-circle"
                                         width="150" height="150"
                                         id="avatarPreview">
                                @else
                                    <div class="rounded-circle bg-secondary text-white d-inline-flex align-items-center justify-content-center" 
                                         style="width: 150px; height: 150px; font-size: 4rem;"
                                         id="avatarPreview">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                @endif
                            </div>
                            <div>
                                <label for="avatar" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-camera"></i> Thay đổi ảnh đại diện
                                </label>
                                <input type="file" name="avatar" id="avatar" 
                                       class="d-none @error('avatar') is-invalid @enderror"
                                       accept="image/*"
                                       onchange="previewAvatar(event)">
                                @error('avatar')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <hr>

                        <!-- Basic Info -->
                        <h5 class="mb-3"><i class="bi bi-info-circle"></i> Thông tin cơ bản</h5>
                        
                        <div class="mb-3">
                            <label class="form-label">Tên <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                                   value="{{ old('name', $user->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                                   value="{{ old('email', $user->email) }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Vai trò</label>
                            <input type="text" class="form-control" 
                                   value="{{ $user->role == 'admin' ? 'Quản trị viên' : 'Người dùng' }}" 
                                   disabled>
                        </div>

                        <hr>

                        <!-- Change Password -->
                        <h5 class="mb-3"><i class="bi bi-key"></i> Đổi mật khẩu</h5>
                        <p class="text-muted small">Để trống nếu không muốn thay đổi mật khẩu</p>

                        <div class="mb-3">
                            <label class="form-label">Mật khẩu hiện tại</label>
                            <input type="password" name="current_password" 
                                   class="form-control @error('current_password') is-invalid @enderror">
                            @error('current_password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Mật khẩu mới</label>
                                <input type="password" name="new_password" 
                                       class="form-control @error('new_password') is-invalid @enderror">
                                @error('new_password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Xác nhận mật khẩu mới</label>
                                <input type="password" name="new_password_confirmation" class="form-control">
                            </div>
                        </div>

                        <hr>

                        <!-- Submit Buttons -->
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('user.dashboard') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Quay lại
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save"></i> Cập nhật
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Account Info -->
            <div class="card shadow-sm mt-4">
                <div class="card-body">
                    <h6 class="text-muted">Thông tin tài khoản</h6>
                    <p class="mb-1">
                        <i class="bi bi-calendar-check"></i> 
                        Ngày tạo: <strong>{{ $user->created_at->format('d/m/Y H:i') }}</strong>
                    </p>
                    <p class="mb-0">
                        <i class="bi bi-clock-history"></i> 
                        Cập nhật lần cuối: <strong>{{ $user->updated_at->format('d/m/Y H:i') }}</strong>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function previewAvatar(event) {
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const preview = document.getElementById('avatarPreview');
            preview.outerHTML = `<img src="${e.target.result}" 
                                     alt="Avatar Preview" 
                                     class="rounded-circle"
                                     width="150" height="150"
                                     id="avatarPreview">`;
        }
        reader.readAsDataURL(file);
    }
}
</script>
@endsection
