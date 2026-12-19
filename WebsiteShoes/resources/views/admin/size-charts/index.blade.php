@extends('layouts.admin')
@section('title','Bảng size - Admin')
@section('page-title','Quản Lý Bảng Size')
@section('content')
@php
    $groups = collect($groups ?? []);
    $selectedKey = request('chart_key', data_get($selectedGroup, 'chart_key', data_get($groups->first(), 'chart_key')));
    $selectedGroup = $selectedGroup ?? $groups->firstWhere('chart_key', $selectedKey);
@endphp
<div class="grid2" style="align-items:start">
    <section class="card">
        <div class="bar"><h3>Nhóm bảng size</h3><span class="sp"></span>@if(Route::has('admin.size-charts.create'))<a class="btn sm" href="{{ route('admin.size-charts.create') }}">+ Thêm nhóm</a>@endif</div>
        @if(!Route::has('admin.size-charts.create'))<p class="hint" role="status">Thao tác tạo đang chờ backend đăng ký route.</p>@endif
        <form method="GET" action="{{ Route::has('admin.size-charts.index') ? route('admin.size-charts.index') : url()->current() }}" class="bar">
            <label for="chart-key">Chọn nhóm bảng size</label><select id="chart-key" name="chart_key" onchange="this.form.submit()"><option value="">Chọn nhóm</option>@foreach($groups as $group)<option value="{{ data_get($group,'chart_key') }}" @selected((string)$selectedKey === (string)data_get($group,'chart_key'))>{{ data_get($group,'chart_name','') }} ({{ data_get($group,'chart_key') }})</option>@endforeach</select><noscript><button type="submit" class="btn sm">Xem</button></noscript>
        </form>
        <div class="wrap"><table><thead><tr><th>Chart key</th><th>Tên bảng</th><th>Thao tác</th></tr></thead><tbody>
        @forelse($groups as $group)<tr><td>{{ data_get($group,'chart_key') }}</td><td>{{ data_get($group,'chart_name','—') }}</td><td>@if(Route::has('admin.size-charts.edit'))<a class="btn sm" href="{{ route('admin.size-charts.edit',['key'=>data_get($group,'chart_key')]) }}">Sửa</a>@endif @if(Route::has('admin.size-charts.destroy'))<form method="POST" class="inline-form" action="{{ route('admin.size-charts.destroy',['key'=>data_get($group,'chart_key')]) }}" onsubmit="return confirm('Xóa nhóm bảng size này?')">@csrf @method('DELETE')<button class="btn sm gray" type="submit">Xóa</button></form>@endif</td></tr>
        @empty<tr><td colspan="3" class="hint" role="status">{{ isset($backendError) && $backendError ? 'Không tải được các nhóm bảng size.' : 'Chưa có nhóm bảng size.' }}</td></tr>@endforelse
        </tbody></table></div>
    </section>
    <section class="card"><h3>{{ data_get($selectedGroup,'chart_name','Xem trước bảng size') }}</h3>
        @if($selectedGroup)
            <p class="hint">Chart key: {{ data_get($selectedGroup,'chart_key') }}</p>
            <div class="wrap"><table><thead><tr><th>{{ data_get($selectedGroup,'size_column_label','Size') }}</th><th>{{ data_get($selectedGroup,'reference_column_label','Giá trị quy đổi') }}</th><th>Min</th><th>Max</th></tr></thead><tbody>
            @forelse(data_get($selectedGroup,'rows',[]) as $row)<tr><td>{{ data_get($row,'size_label','—') }}</td><td>{{ data_get($row,'reference_value','—') }}</td><td>{{ data_get($row,'min_value','—') }}</td><td>{{ data_get($row,'max_value','—') }}</td></tr>@empty<tr><td colspan="4" class="hint">Nhóm này chưa có dòng size.</td></tr>@endforelse
            </tbody></table></div>
        @else<p class="hint" role="status">Chọn nhóm để xem bảng hướng dẫn.</p>@endif
    </section>
</div>
@endsection
