@php
    $ftHotlineRaw = $setting->hotline ?? '';
    $ftHotlineClean = preg_replace('/[^0-9+]/', '', $ftHotlineRaw);
    $ftHotlineFmt = strlen($ftHotlineClean) === 10
        ? substr($ftHotlineClean, 0, 4) . '.' . substr($ftHotlineClean, 4, 3) . '.' . substr($ftHotlineClean, 7)
        : $ftHotlineRaw;
@endphp
<footer class="gh-footer">
    <div class="gh-container">
        <div class="gh-footer-grid">
            <div>
                <div class="mb-3">
                    <img src="data/images/logo_-02.png" alt="Indochine Real Estate" style="height: 52px; width: auto;">
                </div>
                <p>
                    Công ty Cổ phần Bất động sản Indochine — đơn vị phát triển kinh doanh và phân phối dự án căn hộ, biệt thự, nhà phố và bất động sản nghỉ dưỡng trên khắp ba miền Bắc – Trung – Nam.
                </p>
                <p class="mb-0"><strong style="color:#f3eee5;">{{ __('site.headquarters') }}:</strong> {{ __('site.headquarters_address') }}</p>
            </div>

            <div>
                <h5>Văn phòng</h5>
                <p>{{ $setting->address }}</p>
                <p>08:30 – 17:30, Thứ Hai đến Thứ Bảy</p>
                <a href="{{ locale_url('lien-he') }}" class="gh-link-underline mt-2" style="font-size:14px;">Xem đường đi trên bản đồ →</a>
            </div>

            <div>
                <h5>Liên hệ</h5>
                <ul class="gh-footer-links">
                    @if($ftHotlineClean)
                        <li><a href="tel:{{ $ftHotlineClean }}" class="gh-num">Hotline &amp; Zalo: <strong>{{ $ftHotlineFmt }}</strong></a></li>
                    @endif
                    @if(!empty($setting->email))
                        <li><a href="mailto:{{ $setting->email }}">{{ $setting->email }}</a></li>
                    @endif
                    @if(!empty($setting->facebook))
                        <li><a href="{{ $setting->facebook }}" target="_blank" rel="noopener">Facebook Indochine</a></li>
                    @endif
                    @if(!empty($setting->youtube))
                        <li><a href="{{ $setting->youtube }}" target="_blank" rel="noopener">YouTube Indochine</a></li>
                    @endif
                </ul>
            </div>

            <div>
                <h5>Khám phá</h5>
                <ul class="gh-footer-links">
                    <li><a href="{{ locale_url('du-an') }}">Dự án đang mở bán</a></li>
                    <li><a href="{{ locale_url('gioi-thieu') }}">Giới thiệu</a></li>
                    <li><a href="{{ locale_url('tin-tuc') }}">{{ __('site.news_title') }}</a></li>
                    <li><a href="{{ locale_url('lien-he') }}">Liên hệ</a></li>
                </ul>
            </div>
        </div>

        <div class="gh-footer-bottom">
            <span>Copyright © {{ date('Y') }} INDOCHINE Real Estate. All Rights Reserved.</span>
            <span>{{ $setting->title ?? 'Công ty Cổ Phần Bất Động Sản INDOCHINE' }}</span>
        </div>
    </div>
</footer>

@hasSection('gh_layout')
<div class="gh-float-bar" id="ghFloatBar">
    @if($ftHotlineClean)
        <a href="tel:{{ $ftHotlineClean }}">Gọi</a>
    @endif
    @if(!empty($setting->zalo))
        <a href="https://zalo.me/{{ $setting->zalo }}" target="_blank" rel="noopener">Zalo</a>
    @endif
    <a href="#gh-contact" class="gh-float-gold">{{ __('site.get_price_list') }}</a>
    <button type="button" class="gh-float-top" id="ghScrollTop" aria-label="Scroll to top">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="18 15 12 9 6 15"></polyline></svg>
    </button>
</div>
@endif
