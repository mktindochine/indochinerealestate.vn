@extends('admin.layouts.app')
@section('page_title', 'Quản lý Menu')

@section('topbar_actions')
    <button type="button"
            class="btn btn-soft-info btn-sm d-inline-flex align-items-center gap-1 js-auto-translate-bulk"
            data-model="menu"
            data-label="menu"
            title="Tự động dịch tất cả menu chưa đủ 5 ngôn ngữ">
        <i class="ri-translate-2"></i>
        <span>Dịch tự động</span>
    </button>
    <a href="{{ route('admin.menus.create') }}" class="btn btn-success btn-sm d-inline-flex align-items-center gap-1">
        <i class="ri-add-circle-line"></i>
        <span>Thêm Menu</span>
    </a>
@endsection

@section('content')
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body py-3">
        <div class="row g-2 align-items-center">
            <div class="col-12 col-md-6 col-lg-4">
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0 text-muted">
                        <i class="ri-search-line"></i>
                    </span>
                    <input type="text" id="menuSearchInput" class="form-control border-start-0 ps-0" placeholder="Tìm nhanh theo tên menu...">
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-transparent d-flex align-items-center justify-content-between py-2">
        <span class="text-muted small">
            Tổng cộng: <strong class="text-dark">{{ $items->count() }}</strong> menu điều hướng (5 ngôn ngữ)
        </span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" id="menusTable">
            <thead class="table-light">
                <tr>
                    <th style="width: 70px;">ID</th>
                    <th>Tên (VI)</th>
                    <th>Slug</th>
                    <th style="width: 90px;">Thứ tự</th>
                    <th>Ngôn ngữ</th>
                    <th class="text-end" style="width: 220px;">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @php $supportedLocaleKeys = array_keys(supported_locales()); @endphp
                @forelse($items as $item)
                    @php
                        $hasAllLocales = collect($supportedLocaleKeys)->every(fn($l) => $item->hasTranslation($l));
                    @endphp
                    <tr data-name="{{ mb_strtolower($item->translate('vi')?->name ?? '') }}">
                        <td class="text-muted fw-medium">#{{ $item->id }}</td>
                        <td class="{{ ($item->tree_depth ?? 0) > 0 ? 'fw-normal text-secondary' : 'fw-semibold text-dark' }}" style="padding-left: {{ 12 + (($item->tree_depth ?? 0) * 22) }}px;">
                            @if(($item->tree_depth ?? 0) > 0)
                                <span class="text-muted me-1">{{ str_repeat('— ', $item->tree_depth) }}</span>
                            @endif
                            {{ $item->translate('vi')?->name }}
                        </td>
                        <td class="small text-muted">{{ $item->translate('vi')?->slug }}</td>
                        <td>
                            <input type="number"
                                   class="form-control form-control-sm text-center js-menu-order"
                                   value="{{ $item->view }}"
                                   data-url="{{ route('admin.menus.order', $item) }}"
                                   style="width: 68px;"
                                   title="Nhập STT rồi nhấn Enter hoặc click ra ngoài để lưu">
                        </td>
                        <td data-locale-badges="menu:{{ $item->id }}">
                            @foreach($supportedLocaleKeys as $loc)
                                <span class="badge {{ $item->hasTranslation($loc) ? 'bg-success-subtle text-success' : 'bg-light text-muted border' }}" data-locale-badge="{{ $loc }}">{{ strtoupper($loc) }}</span>
                            @endforeach
                        </td>
                        <td class="text-end text-nowrap">
                            <div class="d-inline-flex gap-1">
                                <button type="button"
                                        class="btn btn-sm btn-soft-info d-inline-flex align-items-center gap-1 js-auto-translate-item"
                                        data-model="menu"
                                        data-id="{{ $item->id }}"
                                        data-has-all="{{ $hasAllLocales ? '1' : '0' }}"
                                        title="{{ $hasAllLocales ? 'Đã đủ 5 ngôn ngữ (Bấm để dịch lại từ Tiếng Việt)' : 'Tự động dịch sang EN, ZH, KO, JA' }}">
                                    <i class="ri-translate-2"></i>
                                    <span>Dịch</span>
                                </button>
                                <a href="{{ route('admin.menus.edit', $item) }}" class="btn btn-sm btn-soft-primary d-inline-flex align-items-center gap-1" title="Chỉnh sửa">
                                    <i class="ri-pencil-line"></i>
                                    <span>Sửa</span>
                                </a>
                                <form method="POST" action="{{ route('admin.menus.destroy', $item) }}" class="d-inline" data-confirm="Xóa menu này?">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-soft-danger d-inline-flex align-items-center gap-1" title="Xóa">
                                        <i class="ri-delete-bin-line"></i>
                                        <span>Xóa</span>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="ri-inbox-line fs-1 d-block mb-2"></i>
                            Chưa có menu nào.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const search = document.getElementById('menuSearchInput');
    const rows = document.querySelectorAll('#menusTable tbody tr[data-name]');
    search?.addEventListener('input', function () {
        const q = search.value.trim().toLowerCase();
        rows.forEach(tr => {
            tr.style.display = (q === '' || tr.dataset.name.includes(q)) ? '' : 'none';
        });
    });

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';
    document.querySelectorAll('.js-menu-order').forEach(input => {
        const saveOrder = async () => {
            const url = input.dataset.url;
            input.disabled = true;
            try {
                const res = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ view: parseInt(input.value || '0', 10) })
                });
                if (res.ok) {
                    input.classList.add('border-success');
                    setTimeout(() => input.classList.remove('border-success'), 1000);
                }
            } finally {
                input.disabled = false;
            }
        };
        input.addEventListener('change', saveOrder);
        input.addEventListener('keydown', e => {
            if (e.key === 'Enter') {
                e.preventDefault();
                input.blur();
            }
        });
    });
});
</script>
@endpush
