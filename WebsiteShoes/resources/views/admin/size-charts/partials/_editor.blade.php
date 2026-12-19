@php
    $editing = isset($group);
    $routeName = $editing ? 'admin.size-charts.update' : 'admin.size-charts.store';
    $formReady = \Illuminate\Support\Facades\Route::has($routeName);
    $chartKey = $editing ? data_get($group,'chart_key') : old('chart_key');
    $rows = old('rows', $editing ? data_get($group,'rows',[]) : [[]]);
@endphp
<div class="card" style="max-width:1000px;margin:0 auto">
    <div class="bar"><div><h3>{{ $editing ? 'Sửa bảng size' : 'Tạo nhóm bảng size' }}</h3>@if($editing)<span class="hint">Chart key: {{ $chartKey }}</span>@endif</div><span class="sp"></span>@if(Route::has('admin.size-charts.index'))<a class="btn sm gray" href="{{ route('admin.size-charts.index') }}">Quay lại</a>@endif</div>
    @if(!$formReady)<p class="hint" role="status">Biểu mẫu đang chờ backend xác nhận route {{ $routeName }}.</p>@endif
    @if($errors->any())<div role="alert">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
    <form method="POST" action="{{ $formReady ? ($editing ? route($routeName,['key'=>$chartKey]) : route($routeName)) : '#' }}">@csrf @if($editing)@method('PUT')@endif
        <fieldset @disabled(!$formReady) style="border:0;padding:0">
        @unless($editing)<div class="fg"><label for="chart_key">Chart key *</label><input id="chart_key" name="chart_key" value="{{ $chartKey }}" required></div>@endunless
        <div class="fg"><label for="chart_name">Tên bảng size *</label><input id="chart_name" name="chart_name" value="{{ old('chart_name',data_get($group ?? [],'chart_name')) }}" required></div>
        <div class="row2"><div class="fg"><label for="size_column_label">Tên cột size</label><input id="size_column_label" name="size_column_label" value="{{ old('size_column_label',data_get($group ?? [],'size_column_label','Size')) }}"></div><div class="fg"><label for="reference_column_label">Tên cột quy đổi</label><input id="reference_column_label" name="reference_column_label" value="{{ old('reference_column_label',data_get($group ?? [],'reference_column_label','Giá trị quy đổi')) }}"></div></div>
        <div class="fg"><h4>Các dòng size</h4><p class="hint">Giữ nguyên chart key hiện có để bảo toàn liên kết từ danh mục.</p><div class="wrap"><table><thead><tr><th>Size label</th><th>Giá trị tham chiếu</th><th>Min</th><th>Max</th><th>Thứ tự</th><th></th></tr></thead><tbody id="size-chart-rows">
        @foreach($rows as $i=>$row)<tr><td><label class="sr-only" for="size-label-{{ $i }}">Size label</label><input id="size-label-{{ $i }}" name="rows[{{ $i }}][size_label]" value="{{ old("rows.$i.size_label",data_get($row,'size_label')) }}"></td><td><label class="sr-only" for="reference-{{ $i }}">Giá trị tham chiếu</label><input id="reference-{{ $i }}" name="rows[{{ $i }}][reference_value]" value="{{ old("rows.$i.reference_value",data_get($row,'reference_value')) }}"></td><td><label class="sr-only" for="min-{{ $i }}">Giá trị nhỏ nhất</label><input id="min-{{ $i }}" type="number" step="any" name="rows[{{ $i }}][min_value]" value="{{ old("rows.$i.min_value",data_get($row,'min_value')) }}"></td><td><label class="sr-only" for="max-{{ $i }}">Giá trị lớn nhất</label><input id="max-{{ $i }}" type="number" step="any" name="rows[{{ $i }}][max_value]" value="{{ old("rows.$i.max_value",data_get($row,'max_value')) }}"></td><td><label class="sr-only" for="sort-{{ $i }}">Thứ tự</label><input id="sort-{{ $i }}" type="number" name="rows[{{ $i }}][sort_order]" value="{{ old("rows.$i.sort_order",data_get($row,'sort_order',$i+1)) }}"></td><td><button class="btn sm gray" type="button" data-remove-row aria-label="Xóa dòng size">×</button></td></tr>@endforeach
        </tbody></table></div><button class="btn sm dark" id="add-size-row" type="button">+ Thêm dòng</button></div>
        </fieldset>
        <div class="bar"><button class="btn" type="submit" @disabled(!$formReady)>{{ $editing ? 'Lưu bảng size' : 'Tạo bảng size' }}</button>@if(Route::has('admin.size-charts.index'))<a class="btn gray" href="{{ route('admin.size-charts.index') }}">Hủy</a>@endif</div>
    </form>
    <section class="card" aria-live="polite"><h3>Xem trước bảng hướng dẫn</h3><div class="wrap"><table id="size-chart-preview"><thead><tr><th id="preview-size-heading">{{ old('size_column_label',data_get($group ?? [],'size_column_label','Size')) }}</th><th id="preview-reference-heading">{{ old('reference_column_label',data_get($group ?? [],'reference_column_label','Giá trị quy đổi')) }}</th><th>Min</th><th>Max</th></tr></thead><tbody></tbody></table></div></section>
</div>
@push('styles')<style>.sr-only{position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0}@media(max-width:800px){#size-chart-rows input{min-width:110px}}</style>@endpush
@push('scripts')<script>
(() => {
 const body=document.getElementById('size-chart-rows'), preview=document.querySelector('#size-chart-preview tbody'); if(!body||!preview)return;
 const updateHeadings=()=>{document.getElementById('preview-size-heading').textContent=document.getElementById('size_column_label')?.value || 'Size';document.getElementById('preview-reference-heading').textContent=document.getElementById('reference_column_label')?.value || 'Giá trị quy đổi'};
 let next=body.querySelectorAll('tr').length;
 const refresh=()=>{preview.replaceChildren(); body.querySelectorAll('tr').forEach(row=>{const inputs=row.querySelectorAll('input');if(![...inputs].some(input=>input.value.trim()))return;const tr=document.createElement('tr');[0,1,2,3].forEach(index=>{const td=document.createElement('td');td.textContent=inputs[index]?.value || '—';tr.append(td)});preview.append(tr)}); if(!preview.children.length){const tr=document.createElement('tr'),td=document.createElement('td');td.colSpan=4;td.textContent='Chưa có dòng size.';tr.append(td);preview.append(tr)}};
 document.getElementById('add-size-row')?.addEventListener('click',()=>{const i=next++,tr=document.createElement('tr');tr.innerHTML=`<td><input aria-label="Size label" name="rows[${i}][size_label]"></td><td><input aria-label="Giá trị tham chiếu" name="rows[${i}][reference_value]"></td><td><input aria-label="Giá trị nhỏ nhất" type="number" step="any" name="rows[${i}][min_value]"></td><td><input aria-label="Giá trị lớn nhất" type="number" step="any" name="rows[${i}][max_value]"></td><td><input aria-label="Thứ tự" type="number" name="rows[${i}][sort_order]" value="${i+1}"></td><td><button class="btn sm gray" type="button" data-remove-row aria-label="Xóa dòng size">×</button></td>`;body.append(tr);refresh()});
 body.addEventListener('input',refresh);document.getElementById('size_column_label')?.addEventListener('input',updateHeadings);document.getElementById('reference_column_label')?.addEventListener('input',updateHeadings);body.addEventListener('click',event=>{if(event.target.closest('[data-remove-row]')){event.target.closest('tr').remove();refresh()}});refresh();updateHeadings();
})();
</script>@endpush
