@extends('admin.layouts.app')
@section('page_title', 'Cấu hình Website')

@section('topbar_actions')
    <button type="submit" form="admin-main-form" class="btn btn-primary btn-sm d-inline-flex align-items-center gap-1">
        <i class="ri-save-line"></i>
        <span>Lưu cấu hình</span>
    </button>
@endsection

@section('content')
<form id="admin-main-form" method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
    @csrf @method('PUT')
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card p-4 mb-4">
                @include('admin.partials.lang_tabs', [
                    'tabPrefix' => 'setting',
                    'model' => $item,
                    'fields' => [
                        ['name' => 'name', 'label' => 'Tên công ty / Website', 'type' => 'text'],
                        ['name' => 'address', 'label' => 'Địa chỉ văn phòng', 'type' => 'text'],
                        ['name' => 'title', 'label' => 'SEO Title mặc định', 'type' => 'text'],
                        ['name' => 'description', 'label' => 'SEO Description mặc định', 'type' => 'textarea', 'rows' => 2],
                        ['name' => 'header', 'label' => 'Mã nhúng Header', 'type' => 'textarea', 'rows' => 3],
                        ['name' => 'footer', 'label' => 'Mã nhúng Footer', 'type' => 'textarea', 'rows' => 3],
                    ],
                ])
            </div>

            <div class="card p-4">
                <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                    <div>
                        <h5 class="mb-1 fw-bold"><i class="ri-key-2-line text-primary me-1"></i> Mã khóa &amp; Cấu hình API (API Keys)</h5>
                        <p class="text-muted small mb-0">Lưu trữ tập trung các khóa bảo mật trong Database thay vì ghi cứng trong source code.</p>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label fw-semibold">Mapbox Access Token</label>
                        <div class="input-group">
                            <input type="password" id="api-mapbox-token" name="mapbox_token" value="{{ old('mapbox_token', $item->mapbox_token) }}" class="form-control font-monospace" placeholder="pk.eyJ1Ijoi..." autocomplete="off">
                            <button class="btn btn-outline-secondary js-toggle-secret" type="button" data-target="api-mapbox-token" title="Hiện / Ẩn mã khóa">
                                <i class="ri-eye-line"></i>
                            </button>
                        </div>
                        <div class="form-text">Gọi trong code: <code>site_setting('mapbox_token')</code> hoặc <code>config('services.mapbox.token')</code></div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Google Client ID (OAuth / SSO)</label>
                        <input type="text" name="google_client_id" value="{{ old('google_client_id', $item->google_client_id) }}" class="form-control font-monospace" placeholder="xxxx.apps.googleusercontent.com" autocomplete="off">
                        <div class="form-text">Gọi trong code: <code>site_setting('google_client_id')</code> hoặc <code>config('services.google.client_id')</code></div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Google Client Secret</label>
                        <div class="input-group">
                            <input type="password" id="api-google-secret" name="google_client_secret" value="{{ old('google_client_secret', $item->google_client_secret) }}" class="form-control font-monospace" placeholder="GOCSPX-..." autocomplete="off">
                            <button class="btn btn-outline-secondary js-toggle-secret" type="button" data-target="api-google-secret" title="Hiện / Ẩn mã khóa">
                                <i class="ri-eye-line"></i>
                            </button>
                        </div>
                        <div class="form-text">Gọi trong code: <code>site_setting('google_client_secret')</code> hoặc <code>config('services.google.client_secret')</code></div>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Google Callback / Redirect URI</label>
                        <input type="text" name="google_redirect" value="{{ old('google_redirect', $item->google_redirect ?: '/auth/google/callback') }}" class="form-control font-monospace" placeholder="/auth/google/callback">
                        <div class="form-text">Mặc định: <code>/auth/google/callback</code> (hệ thống tự động ghép theo tên miền hiện tại).</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card p-4">
                <div class="mb-3"><label class="form-label fw-semibold">Hotline</label><input type="text" name="hotline" value="{{ $item->hotline }}" class="form-control"></div>
                <div class="mb-3"><label class="form-label fw-semibold">Zalo</label><input type="text" name="zalo" value="{{ $item->zalo }}" class="form-control"></div>
                <div class="mb-3"><label class="form-label fw-semibold">Email</label><input type="text" name="email" value="{{ $item->email }}" class="form-control"></div>
                <div class="mb-3"><label class="form-label fw-semibold">Facebook URL</label><input type="text" name="facebook" value="{{ $item->facebook }}" class="form-control"></div>
                <div class="mb-3"><label class="form-label fw-semibold">YouTube URL</label><input type="text" name="youtube" value="{{ $item->youtube }}" class="form-control"></div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Logo</label>
                    @if($item->img)<div class="mb-2"><img src="{{ asset('data/images/' . $item->img) }}" style="max-height:60px;"></div>@endif
                    <input type="file" name="img" class="form-control" accept="image/*">
                </div>
                <div>
                    <label class="form-label fw-semibold">Favicon</label>
                    @if($item->favicon)<div class="mb-2"><img src="{{ asset('data/images/' . $item->favicon) }}" style="max-height:32px;"></div>@endif
                    <input type="file" name="favicon" class="form-control" accept="image/*">
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
document.querySelectorAll('.js-toggle-secret').forEach(function (btn) {
    btn.addEventListener('click', function () {
        const input = document.getElementById(btn.getAttribute('data-target'));
        if (!input) return;
        const icon = btn.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            if (icon) icon.className = 'ri-eye-off-line';
        } else {
            input.type = 'password';
            if (icon) icon.className = 'ri-eye-line';
        }
    });
});
</script>
@endpush
