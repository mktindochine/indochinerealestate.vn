@extends('admin.layouts.app')
@section('page_title', 'Bản đồ Dự án BĐS')

@section('topbar_actions')
    <a href="{{ route('admin.posts.index', ['type' => 'Product']) }}"
       class="btn btn-soft-secondary btn-sm d-inline-flex align-items-center gap-1">
        <i class="ri-list-check-2"></i>
        <span>Danh sách dự án</span>
    </a>
@endsection

@section('content')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">
<link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.css" crossorigin="">

<style>
.adm-map-wrap {
    position: relative;
    width: 100%;
    height: calc(100vh - 150px);
    min-height: 580px;
    border-radius: 14px;
    overflow: hidden;
    background: #e9eef5;
    box-shadow: 0 4px 20px rgba(15, 23, 42, 0.08);
    border: 1px solid rgba(15, 23, 42, 0.08);
}
.adm-map-canvas {
    width: 100%;
    height: 100%;
    z-index: 1;
}
.adm-map-bottombar {
    position: absolute;
    bottom: 18px;
    left: 50%;
    transform: translateX(-50%);
    z-index: 450;
    display: flex;
    align-items: center;
    justify-content: center;
    max-width: calc(100% - 28px);
}
.adm-map-controls {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 6px;
    background: rgba(8, 20, 42, 0.9);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    border: 1px solid rgba(212, 175, 55, 0.35);
    border-radius: 999px;
    padding: 6px 10px;
}
.adm-map-search {
    background: rgba(255, 255, 255, 0.09);
    border: 1px solid rgba(255, 255, 255, 0.16);
    border-radius: 999px;
    color: #fff;
    font-size: 13px;
    padding: 5px 14px;
    width: 210px;
    outline: none;
}
.adm-map-search::placeholder { color: rgba(255, 255, 255, 0.58); }
.adm-map-search:focus { border-color: #d4af37; }
.adm-map-region-btn {
    border: 0;
    background: transparent;
    color: rgba(255, 255, 255, 0.82);
    font-size: 12.5px;
    font-weight: 600;
    padding: 5px 12px;
    border-radius: 999px;
    cursor: pointer;
    transition: all 0.18s;
}
.adm-map-region-btn:hover { color: #fff; background: rgba(255, 255, 255, 0.08); }
.adm-map-region-btn.active {
    background: linear-gradient(135deg, #f3d27a, #d4af37);
    color: #071226;
}
.adm-map-count {
    font-size: 12px;
    font-weight: 700;
    color: #f3d27a;
    padding: 0 8px 0 4px;
}
.adm-map-style-switch {
    position: absolute;
    left: 16px;
    bottom: 18px;
    z-index: 450;
    display: flex;
    gap: 4px;
    background: rgba(8, 20, 42, 0.9);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(212, 175, 55, 0.35);
    border-radius: 999px;
    padding: 4px;
}
.adm-map-style-btn {
    border: 0;
    background: transparent;
    color: rgba(255, 255, 255, 0.82);
    font-size: 12px;
    font-weight: 600;
    padding: 5px 11px;
    border-radius: 999px;
    cursor: pointer;
}
.adm-map-style-btn.active {
    background: linear-gradient(135deg, #f3d27a, #d4af37);
    color: #071226;
}

/* Circular Dot Markers */
.adm-dot-wrap { background: transparent !important; border: 0 !important; }
.adm-dot {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    background: #d4af37;
    border: 2px solid #ffffff;
    box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.32), 0 2px 6px rgba(0, 0, 0, 0.45);
    transition: transform 0.16s ease;
    cursor: pointer;
}
.adm-dot.is-hot {
    width: 15px;
    height: 15px;
    background: #f5b932;
    box-shadow: 0 0 0 5px rgba(245, 185, 50, 0.35), 0 2px 10px rgba(0, 0, 0, 0.45);
}
.adm-dot.is-hidden-post {
    background: #94a3b8;
    box-shadow: 0 0 0 3px rgba(148, 163, 184, 0.3);
}
.adm-dot.is-dragging {
    transform: scale(1.5);
    background: #22c55e;
    border-color: #ffffff;
    box-shadow: 0 0 0 8px rgba(34, 197, 94, 0.35);
    cursor: grab;
}
.adm-dot:hover, .adm-dot.is-active {
    transform: scale(1.38);
    border-color: #071226;
}
.adm-cluster {
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: radial-gradient(circle at 30% 30%, #f5d882, #c99a2e);
    color: #071226;
    font-weight: 800;
    font-size: 13px;
    border: 2px solid #ffffff;
    box-shadow: 0 0 0 5px rgba(212, 175, 55, 0.28), 0 4px 12px rgba(0, 0, 0, 0.35);
}

/* Popup anchored BELOW the clicked dot */
.adm-dot-popup {
    position: absolute;
    z-index: 500;
    width: 276px;
    background: rgba(10, 23, 46, 0.96);
    backdrop-filter: blur(14px);
    border: 1px solid rgba(212, 175, 55, 0.42);
    border-radius: 14px;
    box-shadow: 0 16px 38px rgba(0, 0, 0, 0.5);
    color: #fff;
    padding: 10px;
    transform: translate(-50%, 14px);
    opacity: 0;
    pointer-events: none;
    transition: opacity 0.15s ease, transform 0.15s ease;
}
.adm-dot-popup.show {
    opacity: 1;
    pointer-events: auto;
    transform: translate(-50%, 16px);
}
.adm-dot-popup::before {
    content: '';
    position: absolute;
    top: -6px;
    left: 50%;
    width: 10px;
    height: 10px;
    background: rgba(10, 23, 46, 0.96);
    border-left: 1px solid rgba(212, 175, 55, 0.42);
    border-top: 1px solid rgba(212, 175, 55, 0.42);
    transform: translateX(-50%) rotate(45deg);
}
.adm-dot-popup-close {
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
    display: flex;
    align-items: center;
    justify-content: center;
}
.adm-dot-popup-img {
    width: 100%;
    height: 108px;
    border-radius: 9px;
    overflow: hidden;
    position: relative;
    background: #0f2347;
    margin-bottom: 8px;
}
.adm-dot-popup-img img { width: 100%; height: 100%; object-fit: cover; display: block; }
.adm-dot-popup-badge {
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
.adm-dot-popup-loc { font-size: 11.5px; color: #f3d27a; margin-bottom: 2px; }
.adm-dot-popup-name {
    font-size: 14px;
    font-weight: 700;
    line-height: 1.3;
    color: #fff;
    margin: 0 0 4px;
}
.adm-dot-popup-coords {
    font-size: 11px;
    color: rgba(255, 255, 255, 0.6);
    font-family: monospace;
    margin-bottom: 9px;
}
.adm-dot-popup-actions {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 6px;
}
.adm-dot-popup-btn {
    text-align: center;
    font-size: 12px;
    font-weight: 600;
    padding: 6px 8px;
    border-radius: 8px;
    text-decoration: none;
    border: 0;
    cursor: pointer;
}
.adm-dot-popup-btn.primary {
    background: linear-gradient(135deg, #f3d27a, #d4af37);
    color: #071226;
}
.adm-dot-popup-btn.secondary {
    background: rgba(255, 255, 255, 0.12);
    color: #fff;
    border: 1px solid rgba(255, 255, 255, 0.22);
}
.adm-dot-popup-btn.success {
    background: #22c55e;
    color: #052e16;
    grid-column: 1 / -1;
}
.adm-drag-banner {
    position: absolute;
    top: 16px;
    left: 50%;
    transform: translateX(-50%);
    z-index: 520;
    display: none;
    align-items: center;
    gap: 10px;
    background: rgba(8, 20, 42, 0.94);
    border: 1px solid #22c55e;
    color: #fff;
    padding: 8px 16px;
    border-radius: 999px;
    font-size: 13px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.35);
}
.adm-drag-banner.show { display: flex; }
</style>

<div class="adm-map-wrap" id="admMapWrap">
    <div class="adm-drag-banner" id="admDragBanner">
        <span>Kéo chấm xanh lá đến đúng vị trí của <strong id="admDragName"></strong></span>
        <button type="button" class="btn btn-success btn-sm rounded-pill px-3" id="admDragSave">Lưu vị trí</button>
        <button type="button" class="btn btn-outline-light btn-sm rounded-pill px-2" id="admDragCancel">Hủy</button>
    </div>

    <div class="adm-map-canvas" id="admProjectMap"></div>

    <div class="adm-map-bottombar">
        <div class="adm-map-controls">
            <input type="text" class="adm-map-search" id="admMapSearch" placeholder="Tìm tên dự án, tỉnh thành...">
            <button type="button" class="adm-map-region-btn active" data-region="all">Cả nước</button>
            <button type="button" class="adm-map-region-btn" data-region="north">Bắc</button>
            <button type="button" class="adm-map-region-btn" data-region="central">Trung</button>
            <button type="button" class="adm-map-region-btn" data-region="south">Nam</button>
            <span class="adm-map-count" id="admMapCount">{{ $projects->count() }} dự án</span>
        </div>
    </div>

    <div class="adm-map-style-switch">
        <button type="button" class="adm-map-style-btn active" data-style="clean">Sáng rõ</button>
        <button type="button" class="adm-map-style-btn" data-style="dark">Tối giản</button>
        <button type="button" class="adm-map-style-btn" data-style="satellite">Vệ tinh</button>
    </div>

    <div class="adm-dot-popup" id="admDotPopup" aria-hidden="true">
        <button type="button" class="adm-dot-popup-close" id="admDotPopupClose">&times;</button>
        <div class="adm-dot-popup-img">
            <img id="admDotPopupImg" src="" alt="">
            <span class="adm-dot-popup-badge" id="admDotPopupBadge"></span>
        </div>
        <div class="adm-dot-popup-loc" id="admDotPopupLoc"></div>
        <div class="adm-dot-popup-name" id="admDotPopupName"></div>
        <div class="adm-dot-popup-coords" id="admDotPopupCoords"></div>
        <div class="adm-dot-popup-actions">
            <a href="#" class="adm-dot-popup-btn primary" id="admDotPopupEdit">Sửa dự án</a>
            <button type="button" class="adm-dot-popup-btn secondary" id="admDotPopupMove">Đổi vị trí</button>
        </div>
    </div>
</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<script src="https://unpkg.com/leaflet.markercluster@1.5.3/dist/leaflet.markercluster.js" crossorigin=""></script>
<script>
(function () {
    const mapEl = document.getElementById('admProjectMap');
    if (!mapEl || typeof L === 'undefined') return;

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';
    const projects = @json($projects).filter(p => p.lat !== null && p.lng !== null);

    const map = L.map(mapEl, {
        center: [16.05, 106.8],
        zoom: 6,
        minZoom: 5,
        maxZoom: 19,
        zoomControl: false,
        scrollWheelZoom: true
    });
    L.control.zoom({ position: 'bottomright' }).addTo(map);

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
    let activeBaseLayer = baseLayers.clean.addTo(map);

    // Vietnam Islands labels: Hoang Sa & Truong Sa
    [
        { name: 'Quần đảo Hoàng Sa', sub: 'VIỆT NAM', coords: [16.5, 112.0] },
        { name: 'Quần đảo Trường Sa', sub: 'VIỆT NAM', coords: [10.0, 114.2] }
    ].forEach(item => {
        L.marker(item.coords, {
            interactive: false,
            zIndexOffset: -100,
            icon: L.divIcon({
                className: 'adm-dot-wrap',
                html: '<div style="display:inline-flex;flex-direction:column;align-items:center;gap:2px;white-space:nowrap;transform:translate(-50%,-50%);pointer-events:none;"><span style="font-size:11px;font-weight:700;color:#0b2247;background:rgba(255,255,255,0.85);padding:2px 8px;border-radius:999px;border:1px solid rgba(11,34,71,0.22);box-shadow:0 2px 6px rgba(0,0,0,0.14);">★ ' + item.name + '</span><span style="font-size:9.5px;font-weight:700;color:#b91c1c;text-shadow:0 0 4px #fff,0 0 8px #fff;letter-spacing:0.06em;">' + item.sub + '</span></div>',
                iconSize: [0, 0]
            })
        }).addTo(map);
    });

    document.querySelectorAll('.adm-map-style-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            const key = btn.dataset.style;
            if (!baseLayers[key] || activeBaseLayer === baseLayers[key]) return;
            map.removeLayer(activeBaseLayer);
            activeBaseLayer = baseLayers[key].addTo(map);
            document.querySelectorAll('.adm-map-style-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
        });
    });

    const clusterGroup = L.markerClusterGroup({
        maxClusterRadius: 40,
        spiderfyOnMaxZoom: true,
        showCoverageOnHover: false,
        iconCreateFunction: function (cluster) {
            const count = cluster.getChildCount();
            const size = count >= 20 ? 40 : (count >= 10 ? 34 : 28);
            return L.divIcon({
                html: '<div class="adm-cluster" style="width:' + size + 'px;height:' + size + 'px;">' + count + '</div>',
                className: 'adm-dot-wrap',
                iconSize: [size, size]
            });
        }
    });
    map.addLayer(clusterGroup);

    const popupEl = document.getElementById('admDotPopup');
    const popupClose = document.getElementById('admDotPopupClose');
    const popupImg = document.getElementById('admDotPopupImg');
    const popupBadge = document.getElementById('admDotPopupBadge');
    const popupLoc = document.getElementById('admDotPopupLoc');
    const popupName = document.getElementById('admDotPopupName');
    const popupCoords = document.getElementById('admDotPopupCoords');
    const popupEdit = document.getElementById('admDotPopupEdit');
    const popupMove = document.getElementById('admDotPopupMove');
    const countEl = document.getElementById('admMapCount');
    const searchEl = document.getElementById('admMapSearch');
    const dragBanner = document.getElementById('admDragBanner');
    const dragName = document.getElementById('admDragName');
    const dragSave = document.getElementById('admDragSave');
    const dragCancel = document.getElementById('admDragCancel');

    let activeProject = null;
    let activeDotEl = null;
    let dragMarker = null;
    let dragProject = null;
    let currentRegion = 'all';
    let currentQuery = '';

    function positionPopup() {
        if (!activeProject || !popupEl.classList.contains('show')) return;
        const pt = map.latLngToContainerPoint([activeProject.lat, activeProject.lng]);
        const clampedX = Math.max(146, Math.min(mapEl.clientWidth - 146, pt.x));
        const clampedY = Math.max(50, Math.min(mapEl.clientHeight - 255, pt.y));
        popupEl.style.left = clampedX + 'px';
        popupEl.style.top = clampedY + 'px';
    }

    function closePopup() {
        popupEl.classList.remove('show');
        popupEl.setAttribute('aria-hidden', 'true');
        if (activeDotEl) {
            activeDotEl.classList.remove('is-active');
            activeDotEl = null;
        }
        activeProject = null;
    }

    function openPopup(project, marker) {
        if (dragMarker) return;
        if (activeDotEl) activeDotEl.classList.remove('is-active');
        activeProject = project;
        const dot = marker.getElement()?.querySelector('.adm-dot');
        if (dot) {
            dot.classList.add('is-active');
            activeDotEl = dot;
        }
        popupImg.src = project.img;
        popupBadge.textContent = project.status ? (project.monopoly ? 'Độc quyền' : (project.hot ? 'Nổi bật' : project.catName)) : 'Đang ẩn';
        popupLoc.textContent = '📍 ' + project.loc;
        popupName.textContent = project.name;
        popupCoords.textContent = project.lat.toFixed(6) + ', ' + project.lng.toFixed(6);
        popupEdit.href = project.editUrl;
        popupEl.classList.add('show');
        popupEl.setAttribute('aria-hidden', 'false');
        positionPopup();
    }

    function cancelDragMode() {
        if (dragMarker) {
            map.removeLayer(dragMarker);
            dragMarker = null;
        }
        dragProject = null;
        dragBanner.classList.remove('show');
    }

    popupMove.addEventListener('click', function () {
        if (!activeProject) return;
        dragProject = activeProject;
        closePopup();

        const dragIcon = L.divIcon({
            html: '<div class="adm-dot is-dragging"></div>',
            className: 'adm-dot-wrap',
            iconSize: [16, 16],
            iconAnchor: [8, 8]
        });
        dragMarker = L.marker([dragProject.lat, dragProject.lng], {
            icon: dragIcon,
            draggable: true,
            zIndexOffset: 1000
        }).addTo(map);

        dragName.textContent = dragProject.name;
        dragBanner.classList.add('show');
        if (map.getZoom() < 12) {
            map.setView([dragProject.lat, dragProject.lng], 13);
        }
    });

    dragCancel.addEventListener('click', cancelDragMode);

    dragSave.addEventListener('click', async function () {
        if (!dragMarker || !dragProject) return;
        const pos = dragMarker.getLatLng();
        dragSave.disabled = true;
        dragSave.textContent = 'Đang lưu...';
        try {
            const res = await fetch(dragProject.saveUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ lat: pos.lat, lng: pos.lng })
            });
            const data = await res.json();
            if (data.ok) {
                dragProject.lat = data.lat;
                dragProject.lng = data.lng;
                cancelDragMode();
                renderMarkers(false);
            }
        } finally {
            dragSave.disabled = false;
            dragSave.textContent = 'Lưu vị trí';
        }
    });

    function renderMarkers(fitView) {
        closePopup();
        clusterGroup.clearLayers();

        const q = currentQuery.trim().toLowerCase();
        const filtered = projects.filter(p => {
            if (currentRegion !== 'all' && p.region !== currentRegion) return false;
            if (q && !(p.name.toLowerCase().includes(q) || (p.loc || '').toLowerCase().includes(q))) return false;
            return true;
        });

        countEl.textContent = filtered.length + ' dự án';

        const markers = filtered.map(p => {
            const isHot = p.hot || p.monopoly || p.newLaunch;
            const size = isHot ? 15 : 12;
            const cls = 'adm-dot' + (!p.status ? ' is-hidden-post' : (isHot ? ' is-hot' : ''));
            const icon = L.divIcon({
                html: '<div class="' + cls + '"></div>',
                className: 'adm-dot-wrap',
                iconSize: [size, size],
                iconAnchor: [size / 2, size / 2]
            });
            const m = L.marker([p.lat, p.lng], { icon: icon, title: p.name });
            m.on('click', function (e) {
                L.DomEvent.stopPropagation(e);
                openPopup(p, m);
            });
            return m;
        });

        clusterGroup.addLayers(markers);

        if (fitView && markers.length > 0) {
            const bounds = clusterGroup.getBounds();
            if (bounds.isValid()) {
                map.fitBounds(bounds, { padding: [50, 50], maxZoom: 11 });
            }
        }
    }

    map.on('move zoom', positionPopup);
    map.on('click', closePopup);
    popupClose.addEventListener('click', closePopup);

    document.querySelectorAll('.adm-map-region-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            document.querySelectorAll('.adm-map-region-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            currentRegion = btn.dataset.region || 'all';
            renderMarkers(true);
        });
    });

    let timer = null;
    searchEl.addEventListener('input', function () {
        clearTimeout(timer);
        timer = setTimeout(() => {
            currentQuery = searchEl.value || '';
            renderMarkers(true);
        }, 200);
    });

    renderMarkers(true);
})();
</script>
@endsection
