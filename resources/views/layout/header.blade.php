@php
    $curLoc = current_locale();
    $locales = supported_locales();
    $ssoLoggedIn = session()->has('sso_employee_code') || request()->hasCookie('sso_remember') || Auth::check();
    $headerAvatar = $ssoLoggedIn
        ? app(\App\Services\SsoAuthService::class)->getHeaderAvatar($hccUser ?? null, $hccEmployee ?? null, $localUser ?? null)
        : ['primary' => null, 'fallback' => null];
    $hotlineRaw = $setting->hotline ?? '';
    $hotlineClean = preg_replace('/[^0-9+]/', '', $hotlineRaw);
    $hotlineFmt = strlen($hotlineClean) === 10
        ? substr($hotlineClean, 0, 4) . '.' . substr($hotlineClean, 4, 3) . '.' . substr($hotlineClean, 7)
        : $hotlineRaw;
    $topMenu = $menu->where('parent', 0)->filter(function ($item) {
        return strtolower(trim((string) $item->slug)) !== 'logo'
            && strtolower(trim((string) $item->name)) !== 'logo';
    });
    $navPath = trim(request()->path(), '/');
    $navSegs = explode('/', $navPath);
    if (isset($locales[$navSegs[0]])) { array_shift($navSegs); }
    $navPath = implode('/', $navSegs);
    $isActive = function ($slug) use ($navPath) {
        $s = trim((string) $slug, '/');
        return $s !== '' && ($navPath === $s || str_starts_with($navPath, $s . '/'));
    };
@endphp
<header class="gh-nav" id="ghNav">
    <a class="gh-nav-logo" href="{{ locale_url('/') }}" aria-label="{{ $setting->name ?? 'Indochine Real Estate' }}">
        <span class="gh-nav-logo-box">
            <img src="data/images/logo_-02.png" alt="{{ $setting->name ?? 'INDOCHINE' }}">
        </span>
    </a>

    <ul class="gh-nav-menu">
        <li class="{{ $navPath === '' ? 'active' : '' }}">
            <a href="{{ locale_url('/') }}">{{ __('site.home') }}</a>
        </li>
        @foreach($topMenu as $val)
            @php $subs = $menu->where('parent', $val->id); $act = $isActive($val->slug) || $subs->contains(fn($s) => $isActive($s->slug)); @endphp
            <li class="{{ $act ? 'active' : '' }}">
                <a {{ menu_link_attrs($val->slug, (bool) ($val->new_tab ?? false)) }}>
                    <span>{{ $val->name }}</span>
                    @if($subs->count() > 0)
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"></polyline></svg>
                    @endif
                </a>
                @if($subs->count() > 0)
                    <ul class="gh-nav-dropdown">
                        @foreach($subs as $sub)
                            <li class="{{ $isActive($sub->slug) ? 'active' : '' }}"><a {{ menu_link_attrs($sub->slug, (bool) ($sub->new_tab ?? false)) }}>{{ $sub->name }}</a></li>
                        @endforeach
                    </ul>
                @endif
            </li>
        @endforeach
    </ul>

    <div class="gh-nav-actions">
        @if($ssoLoggedIn)
            <a href="{{ route('sso.apps') }}" class="gh-nav-icon-btn" title="{{ __('site.sso_choose_app') }}">
                @if(!empty($headerAvatar['primary']))
                    <img src="{{ $headerAvatar['primary'] }}"
                         alt="user"
                         class="header-sso-avatar"
                         @if(!empty($headerAvatar['fallback'])) data-fallback="{{ $headerAvatar['fallback'] }}" @endif
                         onerror="if(this.dataset.fallback){const fb=this.dataset.fallback;this.dataset.fallback='';this.src=fb;return;}this.classList.add('d-none');this.nextElementSibling.classList.remove('d-none');">
                    <span class="cms-avatar-badge d-none">SSO</span>
                @else
                    <span class="cms-avatar-badge">SSO</span>
                @endif
            </a>
        @else
            <a href="{{ route('sso.login') }}" class="gh-nav-icon-btn" title="{{ __('site.sso_login') }}" aria-label="{{ __('site.sso_login') }}">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
            </a>
        @endif

        <div class="dropdown lang-switcher">
            <a href="#" class="lang-toggle dropdown-toggle" data-bs-toggle="dropdown" data-bs-display="static" aria-expanded="false" aria-label="Language">
                <svg class="lang-globe" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="2" y1="12" x2="22" y2="12"></line>
                    <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path>
                </svg>
                <span class="lang-current">{{ $locales[$curLoc]['short'] ?? strtoupper($curLoc) }}</span>
                <svg class="lang-chevron" width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <polyline points="6 9 12 15 18 9"></polyline>
                </svg>
            </a>
            <ul class="dropdown-menu dropdown-menu-end lang-dropdown-menu">
                @foreach($locales as $locCode => $locMeta)
                    <li>
                        <a class="dropdown-item lang-item {{ $curLoc === $locCode ? 'active' : '' }}"
                           href="{{ switch_locale_url($locCode, $post ?? null, $data ?? null) }}">
                            <span class="lang-item-left">
                                <span class="lang-code">{{ $locMeta['short'] }}</span>
                                <span class="lang-name">{{ $locMeta['native'] }}</span>
                            </span>
                            @if($curLoc === $locCode)
                                <svg class="lang-check" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>
                            @endif
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>

        @if($hotlineClean)
            <a href="tel:{{ $hotlineClean }}" class="gh-nav-tel">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                <span>{{ $hotlineFmt }}</span>
            </a>
        @endif

        <button type="button" class="gh-nav-mobile-toggle" id="ghMobileOpen" aria-label="Menu">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>
            <span>Menu</span>
        </button>
    </div>
</header>

<div class="gh-drawer-backdrop" id="ghDrawerBackdrop"></div>
<aside class="gh-drawer" id="ghDrawer" aria-hidden="true">
    <div class="gh-drawer-head">
        <span class="gh-nav-logo-box"><img src="data/images/logo_-02.png" alt="{{ $setting->name ?? 'INDOCHINE' }}"></span>
        <button type="button" class="gh-drawer-close" id="ghMobileClose" aria-label="Close">&times;</button>
    </div>
    <ul class="gh-drawer-list">
        <li class="{{ $navPath === '' ? 'active' : '' }}"><a href="{{ locale_url('/') }}">{{ __('site.home') }}</a></li>
        @foreach($topMenu as $val)
            @php $subs = $menu->where('parent', $val->id); $act = $isActive($val->slug) || $subs->contains(fn($s) => $isActive($s->slug)); @endphp
            <li class="{{ $subs->count() > 0 ? 'has-sub' : '' }} {{ $act ? 'active open' : '' }}">
                @if($subs->count() > 0)
                    <div class="gh-drawer-row">
                        <a {{ menu_link_attrs($val->slug, (bool) ($val->new_tab ?? false)) }}>{{ $val->name }}</a>
                        <button type="button" class="gh-drawer-sub-toggle" aria-label="Toggle submenu" aria-expanded="{{ $act ? 'true' : 'false' }}">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg>
                        </button>
                    </div>
                    <ul class="gh-drawer-sub">
                        @foreach($subs as $sub)
                            <li class="{{ $isActive($sub->slug) ? 'active' : '' }}"><a {{ menu_link_attrs($sub->slug, (bool) ($sub->new_tab ?? false)) }}>{{ $sub->name }}</a></li>
                        @endforeach
                    </ul>
                @else
                    <a {{ menu_link_attrs($val->slug, (bool) ($val->new_tab ?? false)) }}>{{ $val->name }}</a>
                @endif
            </li>
        @endforeach
    </ul>
    @if($hotlineClean)
        <a href="tel:{{ $hotlineClean }}" class="gh-drawer-hotline mt-auto">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
            <span>{{ $hotlineFmt }}</span>
        </a>
    @endif
</aside>