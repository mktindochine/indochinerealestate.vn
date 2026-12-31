@extends('layout.index')

@section('title') {{ $data->title ? $data->title : $data->name }} @endsection
@section('description') {{ $data->description }} @endsection
@section('robots') index, follow @endsection
@section('url'){{ url()->current() }}@endsection

@section('css')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">
<link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.css" crossorigin="">
<style>
.split-cat-page {
    display: grid;
    grid-template-columns: 54% 46%;
    height: calc(100vh - 76px);
    min-height: 500px;
    background: #071226;
    margin-top: 0;
    overflow: hidden;
    border-top: 1px solid rgba(212, 175, 55, 0.2);
}

/* LEFT: INTERACTIVE MAP */
.split-map-pane {
    position: relative;
    height: 100%;
    background: #e9eef5;
    border-right: 1px solid rgba(212, 175, 55, 0.22);
}
.split-map-canvas {
    width: 100%;
    height: 100%;
    z-index: 1;
}
.split-map-bottombar {
    position: absolute;
    bottom: 18px;
    right: 16px;
    z-index: 450;
    display: flex;
    align-items: center;
    gap: 4px;
    background: rgba(8, 20, 42, 0.9);
    backdrop-filter: blur(12px);
    border: 1px solid rgba(212, 175, 55, 0.35);
    border-radius: 999px;
    padding: 5px;
}
.split-region-btn {
    border: 0;
    background: transparent;
    color: rgba(255, 255, 255, 0.82);
    font-size: 12.5px;
    font-weight: 600;
    padding: 6px 13px;
    border-radius: 999px;
    cursor: pointer;
    transition: all 0.18s;
    white-space: nowrap;
}
.split-region-btn:hover { color: #fff; background: rgba(255, 255, 255, 0.08); }
.split-region-btn.active {
    background: linear-gradient(135deg, #f3d27a, #d4af37);
    color: #071226;
}
.split-style-switch {
    position: absolute;
    left: 14px;
    bottom: 18px;
    z-index: 450;
    display: flex;
    gap: 3px;
    background: rgba(8, 20, 42, 0.9);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(212, 175, 55, 0.35);
    border-radius: 999px;
    padding: 4px;
}
.split-style-btn {
    border: 0;
    background: transparent;
    color: rgba(255, 255, 255, 0.8);
    font-size: 11.5px;
    font-weight: 600;
    padding: 5px 10px;
    border-radius: 999px;
    cursor: pointer;
}
.split-style-btn.active {
    background: linear-gradient(135deg, #f3d27a, #d4af37);
    color: #071226;
}

/* Circular Dot Markers */
.split-dot-wrap { background: transparent !important; border: 0 !important; }
.split-dot {
    width: 13px;
    height: 13px;
    border-radius: 50%;
    background: #0b2247;
    border: 2px solid #ffffff;
    box-shadow: 0 0 0 3px rgba(11, 34, 71, 0.28), 0 2px 6px rgba(0, 0, 0, 0.45);
    transition: transform 0.16s ease, background 0.16s ease;
    cursor: pointer;
}
@keyframes splitHotPulse {
    0% { box-shadow: 0 0 0 0 rgba(220, 38, 38, 0.72), 0 2px 10px rgba(220, 38, 38, 0.55); }
    70% { box-shadow: 0 0 0 11px rgba(220, 38, 38, 0), 0 2px 10px rgba(220, 38, 38, 0.55); }
    100% { box-shadow: 0 0 0 0 rgba(220, 38, 38, 0), 0 2px 10px rgba(220, 38, 38, 0.55); }
}
.split-dot.is-hot {
    width: 17px;
    height: 17px;
    background: radial-gradient(circle at 35% 35%, #ff5a5a, #dc2626);
    border: 2.5px solid #fef08a;
    animation: splitHotPulse 1.8s infinite;
}
.split-dot:hover,
.split-dot.is-active {
    transform: scale(1.45);
    background: #2563eb;
    border-color: #ffffff;
    box-shadow: 0 0 0 6px rgba(37, 99, 235, 0.45);
}
.split-cluster {
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: linear-gradient(135deg, #0f2d5e, #071226);
    color: #f3d27a;
    font-weight: 800;
    font-size: 13px;
    border: 2.5px solid #ffffff;
    box-shadow: 0 0 0 4px rgba(11, 34, 71, 0.3), 0 4px 12px rgba(0, 0, 0, 0.4);
}
.vn-island-label {
    background: transparent !important;
    border: 0 !important;
    pointer-events: none !important;
}
.vn-island-tag {
    display: inline-flex;
    flex-direction: column;
    align-items: center;
    gap: 2px;
    white-space: nowrap;
    transform: translate(-50%, -50%);
    text-align: center;
    pointer-events: none;
}
.vn-island-name {
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.04em;
    color: #0b2247;
    background: rgba(255, 255, 255, 0.82);
    padding: 2px 8px;
    border-radius: 999px;
    border: 1px solid rgba(11, 34, 71, 0.22);
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.14);
}
.vn-island-sub {
    font-size: 9.5px;
    font-weight: 700;
    color: #b91c1c;
    text-shadow: 0 0 4px rgba(255, 255, 255, 0.95), 0 0 8px rgba(255, 255, 255, 0.95);
    letter-spacing: 0.06em;
}

/* Popup anchored BELOW clicked dot */
.split-dot-popup {
    position: absolute;
    z-index: 500;
    width: 264px;
    background: rgba(10, 23, 46, 0.96);
    backdrop-filter: blur(14px);
    border: 1px solid rgba(212, 175, 55, 0.45);
    border-radius: 14px;
    box-shadow: 0 16px 40px rgba(0, 0, 0, 0.55);
    color: #fff;
    padding: 10px;
    transform: translate(-50%, 14px);
    opacity: 0;
    pointer-events: none;
    transition: opacity 0.15s ease, transform 0.15s ease;
}
.split-dot-popup.show {
    opacity: 1;
    pointer-events: auto;
    transform: translate(-50%, 16px);
}
.split-dot-popup::before {
    content: '';
    position: absolute;
    top: -6px;
    left: 50%;
    width: 10px;
    height: 10px;
    background: rgba(10, 23, 46, 0.96);
    border-left: 1px solid rgba(212, 175, 55, 0.45);
    border-top: 1px solid rgba(212, 175, 55, 0.45);
    transform: translateX(-50%) rotate(45deg);
}
.split-popup-close {
    position: absolute;
    top: 8px;
    right: 8px;
    width: 24px;
    height: 24px;
    border-radius: 50%;
    border: 0;
    background: rgba(7, 18, 38, 0.8);
    color: #fff;
    cursor: pointer;
    z-index: 2;
}
.split-popup-img {
    width: 100%;
    height: 108px;
    border-radius: 9px;
    overflow: hidden;
    position: relative;
    background: #0f2347;
    margin-bottom: 8px;
}
.split-popup-img img { width: 100%; height: 100%; object-fit: cover; display: block; }
.split-popup-badge {
    position: absolute;
    left: 8px;
    bottom: 8px;
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    padding: 3px 8px;
    border-radius: 999px;
    background: linear-gradient(135deg, #f3d27a, #d4af37);
    color: #071226;
}
.split-popup-loc { font-size: 11.5px; color: #f3d27a; margin-bottom: 2px; }
.split-popup-name {
    font-size: 14px;
    font-weight: 700;
    line-height: 1.3;
    color: #fff;
    margin: 0 0 4px;
}
.split-popup-price { font-size: 12.5px; color: rgba(255, 255, 255, 0.78); margin-bottom: 9px; }
.split-popup-btn {
    display: block;
    text-align: center;
    font-size: 12.5px;
    font-weight: 700;
    padding: 7px 10px;
    border-radius: 8px;
    text-decoration: none;
    background: linear-gradient(135deg, #f3d27a, #d4af37);
    color: #071226;
}

/* RIGHT: PROJECT LIST PANE */
.split-list-pane {
    display: flex;
    flex-direction: column;
    height: 100%;
    background: #0a172e;
    color: #fff;
    overflow: hidden;
}
.split-list-header {
    padding: 10px 16px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    background: rgba(7, 18, 38, 0.9);
    display: flex;
    align-items: center;
    gap: 8px;
}
.split-list-title-wrap {
    display: flex;
    align-items: center;
    gap: 6px;
    flex-shrink: 0;
    margin-right: 4px;
}
.split-list-title {
    font-size: 15px;
    font-weight: 700;
    margin: 0;
    color: #fff;
    white-space: nowrap;
}
.split-list-count {
    font-size: 11.5px;
    font-weight: 700;
    color: #071226;
    background: linear-gradient(135deg, #f3d27a, #d4af37);
    padding: 2px 7px;
    border-radius: 999px;
    white-space: nowrap;
}
.split-filters {
    display: grid;
    grid-template-columns: 1.25fr 1fr 1fr;
    gap: 6px;
    flex: 1;
    min-width: 0;
}
.split-input,
.split-select {
    background: rgba(255, 255, 255, 0.07);
    border: 1px solid rgba(255, 255, 255, 0.14);
    border-radius: 8px;
    color: #fff;
    font-size: 12.5px;
    padding: 6px 10px;
    height: 34px;
    outline: none;
    width: 100%;
    min-width: 0;
}
.split-select option {
    background: #0b1930;
    color: #fff;
}
.split-input::placeholder { color: rgba(255, 255, 255, 0.5); }
.split-input:focus,
.split-select:focus { border-color: #d4af37; }

.split-list-scroll {
    flex: 1;
    overflow-y: auto;
    padding: 12px 14px 24px;
}
.split-list-scroll::-webkit-scrollbar { width: 6px; }
.split-list-scroll::-webkit-scrollbar-thumb {
    background: rgba(212, 175, 55, 0.35);
    border-radius: 999px;
}
.split-cards-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 10px;
}
.split-card {
    background: rgba(255, 255, 255, 0.04);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 10px;
    overflow: hidden;
    cursor: pointer;
    transition: transform 0.18s ease, border-color 0.18s ease, box-shadow 0.18s ease, background 0.18s ease;
    display: flex;
    flex-direction: column;
}
.split-card:hover {
    transform: translateY(-2px);
    border-color: rgba(212, 175, 55, 0.55);
    background: rgba(255, 255, 255, 0.07);
}
.split-card.is-hot-card {
    border-color: rgba(245, 196, 81, 0.6);
    background: linear-gradient(180deg, rgba(212, 175, 55, 0.14) 0%, rgba(255, 255, 255, 0.04) 100%);
    box-shadow: 0 4px 16px rgba(212, 175, 55, 0.14);
}
.split-card-hot-tag {
    position: absolute;
    right: 6px;
    top: 6px;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 0.04em;
    padding: 2px 7px;
    border-radius: 999px;
    background: linear-gradient(135deg, #ef4444, #b91c1c);
    color: #fff;
    box-shadow: 0 2px 8px rgba(220, 38, 38, 0.55);
}
.split-card-360 {
    position: absolute;
    right: 7px;
    bottom: 7px;
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 3px 8px;
    border-radius: 999px;
    background: linear-gradient(135deg, #06b6d4, #2563eb);
    color: #fff;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 0.04em;
    text-decoration: none;
    border: 1.5px solid rgba(255, 255, 255, 0.85);
    box-shadow: 0 2px 10px rgba(37, 99, 235, 0.65);
    z-index: 3;
    transition: transform 0.16s ease, box-shadow 0.16s ease;
}
.split-card-360:hover {
    color: #fff;
    transform: scale(1.08);
    box-shadow: 0 4px 14px rgba(6, 182, 212, 0.85);
}
.split-card.is-active {
    border-color: #f3d27a;
    background: rgba(212, 175, 55, 0.12);
    box-shadow: 0 0 0 2px rgba(243, 210, 122, 0.35), 0 10px 26px rgba(0, 0, 0, 0.35);
}
.split-card-img {
    position: relative;
    width: 100%;
    aspect-ratio: 16 / 10;
    background: #102447;
    overflow: hidden;
}
.split-card-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform 0.35s ease;
}
.split-card:hover .split-card-img img { transform: scale(1.05); }
.split-card-badge {
    position: absolute;
    left: 6px;
    top: 6px;
    font-size: 9px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.03em;
    padding: 2px 6px;
    border-radius: 999px;
    background: linear-gradient(135deg, #f3d27a, #d4af37);
    color: #071226;
}
.split-card-body {
    padding: 8px 9px 9px;
    display: flex;
    flex-direction: column;
    flex: 1;
}
.split-card-loc {
    font-size: 10.5px;
    color: #f3d27a;
    margin-bottom: 3px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.split-card-name {
    font-size: 12.5px;
    font-weight: 700;
    line-height: 1.3;
    color: #fff;
    margin: 0 0 6px;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.split-card-foot {
    margin-top: auto;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 4px;
    padding-top: 6px;
    border-top: 1px solid rgba(255, 255, 255, 0.08);
}
.split-card-price {
    font-size: 11px;
    font-weight: 600;
    color: rgba(255, 255, 255, 0.85);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.split-card-link {
    font-size: 11px;
    font-weight: 700;
    color: #f3d27a;
    text-decoration: none;
    white-space: nowrap;
    flex-shrink: 0;
}
.split-card-link:hover { text-decoration: underline; }
.split-empty {
    text-align: center;
    padding: 48px 20px;
    color: rgba(255, 255, 255, 0.6);
    font-size: 14px;
}

@media (max-width: 1100px) {
    .split-cat-page { grid-template-columns: 50% 50%; }
    .split-cards-grid { grid-template-columns: 1fr; }
    .split-filters { grid-template-columns: 1fr; }
}
@media (max-width: 768px) {
    .split-cat-page {
        grid-template-columns: 1fr;
        height: auto !important;
        overflow: visible;
    }
    .split-map-pane {
        height: 46vh;
        min-height: 320px;
        border-right: 0;
        border-bottom: 1px solid rgba(212, 175, 55, 0.25);
    }
    .split-style-switch {
        top: 10px;
        left: 10px;
        bottom: auto;
        padding: 3px;
    }
    .split-style-btn {
        font-size: 10.5px;
        padding: 4px 8px;
    }
    .split-map-bottombar {
        bottom: 10px;
        left: 50%;
        right: auto;
        transform: translateX(-50%);
        padding: 3px;
    }
    .split-region-btn {
        font-size: 11px;
        padding: 4px 10px;
    }
    .split-list-pane {
        height: auto;
        overflow: visible;
    }
    .split-list-header {
        flex-direction: column;
        align-items: stretch;
        gap: 8px;
        padding: 10px 12px;
    }
    .split-filters {
        grid-template-columns: 1fr 1fr;
        gap: 6px;
    }
    .split-input {
        grid-column: 1 / -1;
    }
    .split-list-scroll {
        overflow: visible;
        padding: 10px 12px 24px;
    }
    .split-cards-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 8px;
    }
}
</style>
@endsection

@section('content')
<div class="split-cat-page" id="splitCatPage">
    {{-- LEFT: INTERACTIVE MAP --}}
    <div class="split-map-pane">
        <div class="split-map-canvas" id="splitProjectMap"></div>

        <div class="split-style-switch" aria-label="Chọn kiểu bản đồ">
            <button type="button" class="split-style-btn active" data-style="clean">Sáng rõ</button>
            <button type="button" class="split-style-btn" data-style="dark">Tối giản</button>
            <button type="button" class="split-style-btn" data-style="satellite">Vệ tinh</button>
        </div>

        <div class="split-map-bottombar">
            <button type="button" class="split-region-btn active" data-region="all">Cả nước</button>
            <button type="button" class="split-region-btn" data-region="north">Bắc</button>
            <button type="button" class="split-region-btn" data-region="central">Trung</button>
            <button type="button" class="split-region-btn" data-region="south">Nam</button>
        </div>

        <div class="split-dot-popup" id="splitDotPopup" aria-hidden="true">
            <button type="button" class="split-popup-close" id="splitPopupClose">&times;</button>
            <div class="split-popup-img">
                <img id="splitPopupImg" src="" alt="">
                <span class="split-popup-badge" id="splitPopupBadge"></span>
            </div>
            <div class="split-popup-loc" id="splitPopupLoc"></div>
            <div class="split-popup-name" id="splitPopupName"></div>
            <div class="split-popup-price" id="splitPopupPrice"></div>
            <a href="#" class="split-popup-btn" id="splitPopupLink">Xem chi tiết dự án →</a>
        </div>
    </div>

    {{-- RIGHT: LINKED PROJECT LIST --}}
    <div class="split-list-pane">
        <div class="split-list-header">
            <div class="split-list-title-wrap">
                <h1 class="split-list-title">{{ $data->name }}</h1>
                <span class="split-list-count" id="splitListCount">{{ $mapProjects->count() }}</span>
            </div>
            <div class="split-filters">
                <input type="text" class="split-input" id="splitSearchInput" placeholder="Tìm dự án...">
                <select class="split-select" id="splitCatSelect">
                    <option value="">Loại hình</option>
                    @foreach($cats as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
                <select class="split-select" id="splitProvSelect">
                    <option value="">Tỉnh/thành</option>
                    @foreach($provinces as $prov)
                        <option value="{{ $prov->id }}">{{ preg_replace('/^(Thành phố|Tỉnh)\s+/u', '', $prov->name) }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="split-list-scroll" id="splitListScroll">
            <div class="split-cards-grid" id="splitCardsGrid"></div>
        </div>
    </div>
</div>
@endsection

@section('js')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<script src="https://unpkg.com/leaflet.markercluster@1.5.3/dist/leaflet.markercluster.js" crossorigin=""></script>
<script>
(function () {
    const splitPage = document.getElementById('splitCatPage');
    const mapEl = document.getElementById('splitProjectMap');
    if (!mapEl || typeof L === 'undefined') return;

    function syncSplitHeight() {
        if (!splitPage || window.innerWidth <= 768) return;
        const top = Math.max(0, splitPage.getBoundingClientRect().top);
        const h = Math.max(460, window.innerHeight - top);
        splitPage.style.height = h + 'px';
    }
    syncSplitHeight();
    window.addEventListener('resize', () => {
        syncSplitHeight();
        map.invalidateSize();
    });

    const allProjects = @json($mapProjects);
    const map = L.map(mapEl, {
        center: [16.05, 106.8],
        zoom: 6,
        minZoom: 5,
        maxZoom: 18,
        zoomControl: false,
        scrollWheelZoom: true
    });

    const baseLayers = {
        clean: L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Street_Map/MapServer/tile/{z}/{y}/{x}', {
            attribution: '&copy; Esri',
            maxZoom: 19
        }),
        dark: L.layerGroup([
            L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/Canvas/World_Dark_Gray_Base/MapServer/tile/{z}/{y}/{x}', {
                attribution: '&copy; Esri',
                maxZoom: 16
            }),
            L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/Canvas/World_Dark_Gray_Reference/MapServer/tile/{z}/{y}/{x}', {
                maxZoom: 16
            })
        ]),
        satellite: L.layerGroup([
            L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
                attribution: '&copy; Esri',
                maxZoom: 19
            }),
            L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/Reference/World_Boundaries_and_Places/MapServer/tile/{z}/{y}/{x}', {
                maxZoom: 19
            })
        ])
    };
    let activeBase = baseLayers.clean.addTo(map);

    // Vietnam Islands labels: Hoang Sa & Truong Sa
    [
        { name: 'Hoàng Sa', sub: 'VIỆT NAM', coords: [16.5, 112.0] },
        { name: 'Trường Sa', sub: 'VIỆT NAM', coords: [10.0, 114.2] }
    ].forEach(item => {
        L.marker(item.coords, {
            interactive: false,
            zIndexOffset: -100,
            icon: L.divIcon({
                className: 'vn-island-label',
                html: '<div class="vn-island-tag"><span class="vn-island-name">★ ' + item.name + '</span><span class="vn-island-sub">' + item.sub + '</span></div>',
                iconSize: [0, 0]
            })
        }).addTo(map);
    });

    document.querySelectorAll('.split-style-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            const key = btn.dataset.style;
            if (!baseLayers[key] || activeBase === baseLayers[key]) return;
            map.removeLayer(activeBase);
            activeBase = baseLayers[key].addTo(map);
            document.querySelectorAll('.split-style-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
        });
    });

    const clusterGroup = L.markerClusterGroup({
        maxClusterRadius: 42,
        spiderfyOnMaxZoom: true,
        showCoverageOnHover: false,
        iconCreateFunction: function (cluster) {
            const count = cluster.getChildCount();
            const size = count >= 20 ? 40 : (count >= 10 ? 34 : 28);
            return L.divIcon({
                html: '<div class="split-cluster" style="width:' + size + 'px;height:' + size + 'px;">' + count + '</div>',
                className: 'split-dot-wrap',
                iconSize: [size, size]
            });
        }
    });
    map.addLayer(clusterGroup);

    const popupEl = document.getElementById('splitDotPopup');
    const popupClose = document.getElementById('splitPopupClose');
    const popupImg = document.getElementById('splitPopupImg');
    const popupBadge = document.getElementById('splitPopupBadge');
    const popupLoc = document.getElementById('splitPopupLoc');
    const popupName = document.getElementById('splitPopupName');
    const popupPrice = document.getElementById('splitPopupPrice');
    const popupLink = document.getElementById('splitPopupLink');

    const gridEl = document.getElementById('splitCardsGrid');
    const countEl = document.getElementById('splitListCount');
    const searchEl = document.getElementById('splitSearchInput');
    const catEl = document.getElementById('splitCatSelect');
    const provEl = document.getElementById('splitProvSelect');
    const regionBtns = Array.from(document.querySelectorAll('.split-region-btn'));

    let markerById = new Map();
    let activeId = null;
    let activeProject = null;
    let state = { region: 'all', q: '', catId: '', provId: '' };

    function esc(str) {
        return String(str || '').replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m]));
    }

    function positionPopup() {
        if (!activeProject || !popupEl.classList.contains('show')) return;
        const pt = map.latLngToContainerPoint([activeProject.lat, activeProject.lng]);
        const clampedX = Math.max(140, Math.min(mapEl.clientWidth - 140, pt.x));
        const clampedY = Math.max(40, Math.min(mapEl.clientHeight - 245, pt.y));
        popupEl.style.left = clampedX + 'px';
        popupEl.style.top = clampedY + 'px';
    }

    function clearActive() {
        popupEl.classList.remove('show');
        popupEl.setAttribute('aria-hidden', 'true');
        document.querySelectorAll('.split-dot.is-active').forEach(el => el.classList.remove('is-active'));
        document.querySelectorAll('.split-card.is-active').forEach(el => el.classList.remove('is-active'));
        activeId = null;
        activeProject = null;
    }

    function selectProject(project, source) {
        clearActive();
        activeId = project.id;
        activeProject = project;

        // Highlight card in list
        const card = gridEl.querySelector('.split-card[data-id="' + project.id + '"]');
        if (card) {
            card.classList.add('is-active');
            if (source === 'map') {
                card.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }
        }

        // Open popup & highlight dot on map
        const marker = markerById.get(project.id);
        const showPopupOnMarker = () => {
            const dot = marker?.getElement()?.querySelector('.split-dot');
            if (dot) dot.classList.add('is-active');

            popupImg.src = project.img;
            popupImg.alt = project.name;
            popupBadge.textContent = project.monopoly ? 'Độc quyền' : (project.newLaunch ? 'Mới ra mắt' : (project.catName || 'Dự án'));
            popupLoc.textContent = '📍 ' + (project.loc || 'Việt Nam');
            popupName.textContent = project.name;
            popupPrice.textContent = project.price || '';
            popupLink.href = project.url;

            popupEl.classList.add('show');
            popupEl.setAttribute('aria-hidden', 'false');
            positionPopup();
        };

        if (marker && project.lat !== null && project.lng !== null) {
            if (source === 'list') {
                clusterGroup.zoomToShowLayer(marker, function () {
                    map.panTo([project.lat, project.lng], { animate: true });
                    setTimeout(showPopupOnMarker, 220);
                });
            } else {
                showPopupOnMarker();
            }
        }
    }

    function render(fitMap) {
        clearActive();
        clusterGroup.clearLayers();
        markerById.clear();

        const q = state.q.trim().toLowerCase();
        const filtered = allProjects.filter(p => {
            if (state.region !== 'all' && p.region !== state.region) return false;
            if (state.catId && String(p.catId) !== String(state.catId)) return false;
            if (state.provId && String(p.provId) !== String(state.provId)) return false;
            if (q && !(p.name.toLowerCase().includes(q) || (p.loc || '').toLowerCase().includes(q))) return false;
            return true;
        });

        countEl.textContent = filtered.length;

        // Render Map Markers
        const markers = [];
        filtered.forEach(p => {
            if (p.lat === null || p.lng === null || isNaN(p.lat) || isNaN(p.lng)) return;
            const isHot = !!p.hot;
            const size = isHot ? 17 : 13;
            const icon = L.divIcon({
                html: '<div class="split-dot' + (isHot ? ' is-hot' : '') + '"></div>',
                className: 'split-dot-wrap',
                iconSize: [size, size],
                iconAnchor: [size / 2, size / 2]
            });
            const m = L.marker([p.lat, p.lng], {
                icon: icon,
                title: p.name,
                zIndexOffset: isHot ? 500 : 0
            });
            m.on('click', function (e) {
                L.DomEvent.stopPropagation(e);
                selectProject(p, 'map');
            });
            markerById.set(p.id, m);
            markers.push(m);
        });
        clusterGroup.addLayers(markers);

        if (fitMap && markers.length > 0) {
            const bounds = clusterGroup.getBounds();
            if (bounds.isValid()) {
                map.fitBounds(bounds, { padding: [50, 50], maxZoom: 12 });
            }
        }

        // Render Project Cards
        if (filtered.length === 0) {
            gridEl.innerHTML = '<div class="split-empty" style="grid-column:1/-1;">Không tìm thấy dự án phù hợp với bộ lọc hiện tại.</div>';
            return;
        }

        gridEl.innerHTML = filtered.map(p => {
            const badge = p.monopoly ? 'Độc quyền' : (p.newLaunch ? 'Mới ra mắt' : p.catName);
            const hotTag = p.hot ? '<span class="split-card-hot-tag">🔥 HOT</span>' : '';
            const tag360 = p.link3d
                ? `<a href="${esc(p.link3d)}" target="_blank" rel="noopener" class="split-card-360" title="Xem dự án 360° / 3D" onclick="event.stopPropagation()">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"></circle><ellipse cx="12" cy="12" rx="9" ry="4"></ellipse><line x1="12" y1="3" x2="12" y2="21"></line></svg>
                        <span>360°</span>
                   </a>`
                : '';
            return `
                <article class="split-card${p.hot ? ' is-hot-card' : ''}" data-id="${p.id}">
                    <div class="split-card-img">
                        <img src="${esc(p.img)}" alt="${esc(p.name)}" loading="lazy">
                        <span class="split-card-badge">${esc(badge)}</span>
                        ${hotTag}
                        ${tag360}
                    </div>
                    <div class="split-card-body">
                        <div class="split-card-loc">📍 ${esc(p.loc)}</div>
                        <h2 class="split-card-name">${esc(p.name)}</h2>
                        <div class="split-card-foot">
                            <span class="split-card-price">${esc(p.price)}</span>
                            <a href="${esc(p.url)}" class="split-card-link" onclick="event.stopPropagation()">Chi tiết →</a>
                        </div>
                    </div>
                </article>
            `;
        }).join('');

        gridEl.querySelectorAll('.split-card').forEach(card => {
            card.addEventListener('click', function () {
                const id = Number(card.dataset.id);
                const proj = filtered.find(x => x.id === id);
                if (proj) selectProject(proj, 'list');
            });
        });
    }

    map.on('move zoom', positionPopup);
    map.on('click', clearActive);
    popupClose.addEventListener('click', clearActive);

    regionBtns.forEach(btn => {
        btn.addEventListener('click', function () {
            regionBtns.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            state.region = btn.dataset.region || 'all';
            render(true);
        });
    });

    let timer = null;
    searchEl.addEventListener('input', function () {
        clearTimeout(timer);
        timer = setTimeout(() => {
            state.q = searchEl.value || '';
            render(true);
        }, 180);
    });
    catEl.addEventListener('change', function () {
        state.catId = catEl.value;
        render(true);
    });
    provEl.addEventListener('change', function () {
        state.provId = provEl.value;
        render(true);
    });

    render(true);
})();
</script>
@endsection
