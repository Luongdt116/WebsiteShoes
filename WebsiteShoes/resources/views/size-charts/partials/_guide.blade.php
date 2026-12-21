@php
    $rows = data_get($group, 'rows', []);
    $sizeLabel = data_get($group, 'size_column_label', 'Size');
    $referenceLabel = data_get($group, 'reference_column_label', 'Giá trị tham chiếu');
@endphp

<section aria-labelledby="size-guide-title">
    <h2 id="size-guide-title">{{ data_get($group, 'chart_name', 'Hướng dẫn chọn size') }}</h2>

    <div class="wrap">
        <table>
            <caption>Bảng hướng dẫn chọn size</caption>
            <thead>
                <tr>
                    <th scope="col">{{ $sizeLabel }}</th>
                    <th scope="col">{{ $referenceLabel }}</th>
                    <th scope="col">Min</th>
                    <th scope="col">Max</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rows as $row)
                    <tr>
                        <th scope="row">{{ data_get($row, 'size_label', '—') }}</th>
                        <td>{{ data_get($row, 'reference_value', '—') }}</td>
                        <td>{{ data_get($row, 'min_value') ?? '—' }}</td>
                        <td>{{ data_get($row, 'max_value') ?? '—' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">Bảng size này hiện chưa có dữ liệu.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
