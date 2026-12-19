@extends('layouts.admin')
@section('title','Người dùng - Admin')
@section('page-title','Quản Lý Người Dùng')
@section('content')
@php
    $userItems = $users ?? collect();
    $statusOptions = $statusOptions ?? ['active' => 'Đang hoạt động', 'locked' => 'Đã khóa'];
    $indexReady = \Illuminate\Support\Facades\Route::has('admin.users.index');
@endphp
<div class="card">
    @if(isset($backendError) && $backendError)<p role="alert">{{ $backendError }}</p>@endif
    @if($errors->any())<div role="alert">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
    <form method="GET" action="{{ $indexReady ? route('admin.users.index') : url()->current() }}" class="bar">
        <label class="sr-only" for="user-search">Tìm theo tên hoặc email</label><input id="user-search" type="search" name="q" value="{{ request('q') }}" placeholder="Tìm theo tên / email">
        <label class="sr-only" for="user-status">Trạng thái tài khoản</label><select id="user-status" name="status"><option value="">Tất cả tài khoản</option>@foreach($statusOptions as $key=>$label)<option value="{{ $key }}" @selected((string)request('status') === (string)$key)>{{ $label }}</option>@endforeach</select>
        <button class="btn sm dark" type="submit">Lọc</button><a class="btn sm gray" href="{{ $indexReady ? route('admin.users.index') : url()->current() }}">Xóa lọc</a>
    </form>
    <div class="wrap"><table><thead><tr><th>Họ tên</th><th>Email</th><th>Vai trò</th><th>Trạng thái</th><th>Ngày tạo</th><th>Thao tác</th></tr></thead><tbody>
    @forelse($userItems as $user)
        @php($isLocked = (bool)data_get($user,'is_locked',false))
        <tr><td>{{ data_get($user,'name',data_get($user,'full_name','—')) }}</td><td>{{ data_get($user,'email','—') }}</td><td>{{ data_get($user,'role','—') }}</td>
            <td><span class="badge {{ $isLocked ? 'locked' : 'on-s' }}">{{ $isLocked ? 'Đã khóa' : 'Đang hoạt động' }}</span></td><td>{{ data_get($user,'created_at') ? data_get($user,'created_at')->format('d/m/Y') : '—' }}</td><td>
                @if($isLocked && Route::has('admin.users.unlock'))<form class="inline-form" method="POST" action="{{ route('admin.users.unlock',data_get($user,'id')) }}">@csrf @method('PATCH')<button class="btn sm" type="submit">Mở khóa</button></form>
                @elseif(!$isLocked && Route::has('admin.users.lock'))<form class="inline-form" method="POST" action="{{ route('admin.users.lock',data_get($user,'id')) }}" onsubmit="return confirm('Khóa tài khoản này?')">@csrf @method('PATCH')<button class="btn sm gray" type="submit">Khóa</button></form>
                @else<span class="hint">—</span>@endif
            </td>
        </tr>
    @empty<tr><td colspan="6" class="hint" role="status">{{ isset($backendError) && $backendError ? 'Không tải được danh sách người dùng.' : 'Chưa có người dùng phù hợp.' }}</td></tr>@endforelse
    </tbody></table></div>
    @if(method_exists($userItems,'links'))<div class="pagination-box">{{ $userItems->withQueryString()->links() }}</div>@endif
    @if(!Route::has('admin.users.lock') && !Route::has('admin.users.unlock'))<p class="hint">Thao tác khóa/mở khóa chỉ hiển thị khi backend đăng ký route tương ứng.</p>@endif
</div>
@endsection
@push('styles')<style>.sr-only{position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0}</style>@endpush
