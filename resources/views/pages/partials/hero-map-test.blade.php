{{-- ================= TEST SECTION: INTERACTIVE PROJECT MAP ================= --}}
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">
<link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.css" crossorigin="">

<style>
.gh-map-test {
    position: relative;
    width: 100%;
    height: 100vh;
    min-height: 620px;
    max-height: 980px;
    background: #071226;
    overflow: hidden;
    border-bottom: 1px solid rgba(212, 175, 55, 0.25);
}
.gh-map-header-fade {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 105px;
    z-index: 420;
    pointer-events: none;
    background: linear-gradient(to bottom, rgba(7, 18, 38, 0.82) 0%, rgba(7, 18, 38, 0.42) 55%, rgba(7, 18, 38, 0) 100%);
}
.gh-map-canvas {
    width: 100%;
    height: 100%;
    z-index: 1;
    background: #e9eef5;
}
.gh-map-style-switch {
    position: absolute;
    left: 20px;
    bottom: 20px;
    z-index: 450;
    display: flex;
    gap: 4px;
    background: rgba(8, 20, 42, 0.88);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    border: 1px solid rgba(212, 175, 55, 0.35);
    border-radius: 999px;
    padding: 4px;
}
.gh-map-style-btn {
    border: 0;
    background: transparent;
    color: rgba(255, 255, 255, 0.82);
    font-size: 12px;
    font-weight: 600;
    padding: 5px 12px;
    border-radius: 999px;
    cursor: pointer;
    transition: all 0.18s;
}
.gh-map-style-btn:hover { color: #fff; }
.gh-map-style-btn.active {
    background: linear-gradient(135deg, #f3d27a, #d4af37);
    color: #071226;
}
.gh-map-scroll-hint {
    position: absolute;
    inset: 0;
    z-index: 460;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(7, 18, 38, 0.35);
    pointer-events: none;
    opacity: 0;
    transition: opacity 0.22s ease;
}
.gh-map-scroll-hint.show { opacity: 1; }
.gh-map-scroll-hint span {
    background: rgba(8, 20, 42, 0.92);
    border: 1px solid rgba(212, 175, 55, 0.45);
    color: #fff;
    font-size: 13.5px;
    font-weight: 600;
    padding: 10px 18px;
    border-radius: 999px;
    box-shadow: 0 10px 28px rgba(0, 0, 0, 0.45);
}
.gh-map-bottombar {
    position: absolute;
    bottom: 22px;
    left: 50%;
    transform: translateX(-50%);
    z-index: 450;
    display: flex;
    align-items: center;
    justify-content: center;
    max-width: calc(100% - 32px);
}
.gh-map-brand {
    pointer-events: auto;
    display: flex;
    align-items: center;
    gap: 12px;
    background: rgba(8, 20, 42, 0.84);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    border: 1px solid rgba(212, 175, 55, 0.3);
    border-radius: 999px;
    padding: 8px 18px;
    color: #fff;
}
.gh-map-brand-badge {
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: #0b1930;
    background: linear-gradient(135deg, #f3d27a, #d4af37);
    padding: 3px 10px;
    border-radius: 999px;
}
.gh-map-brand-title {
    font-size: 14px;
    font-weight: 600;
    color: #f8fafc;
}
.gh-map-brand-count {
    font-size: 13px;
    color: #f3d27a;
    font-weight: 700;
}
.gh-map-controls {
    pointer-events: auto;
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 8px;
    background: rgba(8, 20, 42, 0.84);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    border: 1px solid rgba(255, 255, 255, 0.14);
    border-radius: 999px;
    padding: 6px 10px;
}
.gh-map-search {
    background: rgba(255, 255, 255, 0.07);
    border: 1px solid rgba(255, 255, 255, 0.12);
    border-radius: 999px;
    color: #fff;
    font-size: 13px;
    padding: 6px 14px;
    width: 190px;
    outline: none;
    transition: border-color 0.2s, width 0.2s;
}
.gh-map-search::placeholder { color: rgba(255, 255, 255, 0.55); }
.gh-map-search:focus { border-color: #d4af37; width: 220px; }
.gh-map-region-btn {
    border: 0;
    background: transparent;
    color: rgba(255, 255, 255, 0.78);
    font-size: 12.5px;
    font-weight: 600;
    padding: 6px 12px;
    border-radius: 999px;
    cursor: pointer;
    transition: all 0.2s;
}
.gh-map-region-btn:hover { color: #fff; background: rgba(255, 255, 255, 0.08); }
.gh-map-region-btn.active {
    background: linear-gradient(135deg, #f3d27a, #d4af37);
    color: #0b1930;
}

/* Circular Dot Markers */
.gh-dot-wrap {
    background: transparent !important;
    border: 0 !important;
}
.gh-dot {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    background: #f3d27a;
    border: 2px solid #ffffff;
    box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.28), 0 2px 8px rgba(0, 0, 0, 0.55);
    transition: transform 0.18s ease, box-shadow 0.18s ease, background 0.18s ease;
    cursor: pointer;
}
.gh-dot.is-hot {
    width: 15px;
    height: 15px;
    background: #f5c451;
    box-shadow: 0 0 0 5px rgba(245, 196, 81, 0.32), 0 0 14px rgba(245, 196, 81, 0.75);
}
.gh-dot:hover,
.gh-dot.is-active {
    transform: scale(1.4);
    background: #ffffff;
    border-color: #d4af37;
    box-shadow: 0 0 0 6px rgba(212, 175, 55, 0.45);
}

/* Cluster Dots */
.gh-cluster {
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: radial-gradient(circle at 30% 30%, #f5d882, #c99a2e);
    color: #071226;
    font-weight: 800;
    font-size: 13px;
    border: 2px solid rgba(255, 255, 255, 0.9);
    box-shadow: 0 0 0 5px rgba(212, 175, 55, 0.28), 0 4px 14px rgba(0, 0, 0, 0.5);
    transition: transform 0.18s ease;
}
.gh-cluster:hover { transform: scale(1.12); }

/* Compact Popup anchored BELOW the clicked dot */
.gh-dot-popup {
    position: absolute;
    z-index: 500;
    width: 268px;
    background: rgba(10, 23, 46, 0.96);
    backdrop-filter: blur(14px);
    -webkit-backdrop-filter: blur(14px);
    border: 1px solid rgba(212, 175, 55, 0.42);
    border-radius: 14px;
    box-shadow: 0 16px 40px rgba(0, 0, 0, 0.65);
    color: #fff;
    padding: 10px;
    transform: translate(-50%, 14px);
    opacity: 0;
    pointer-events: none;
    transition: opacity 0.16s ease, transform 0.16s ease;
}
.gh-dot-popup.show {
    opacity: 1;
    pointer-events: auto;
    transform: translate(-50%, 16px);
}
.gh-dot-popup::before {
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
.gh-dot-popup-close {
    position: absolute;
    top: 8px;
    right: 8px;
    width: 24px;
    height: 24px;
    border-radius: 50%;
    border: 0;
    background: rgba(7, 18, 38, 0.78);
    color: #fff;
    font-size: 14px;
    line-height: 1;
    cursor: pointer;
    z-index: 2;
    display: flex;
    align-items: center;
    justify-content: center;
}
.gh-dot-popup-close:hover { background: #d4af37; color: #071226; }
.gh-dot-popup-img {
    width: 100%;
    height: 112px;
    border-radius: 9px;
    overflow: hidden;
    position: relative;
    background: #0f2347;
    margin-bottom: 9px;
}
.gh-dot-popup-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}
.gh-dot-popup-badge {
    position: absolute;
    left: 8px;
    bottom: 8px;
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    padding: 3px 8px;
    border-radius: 999px;
    background: linear-gradient(135deg, #f3d27a, #d4af37);
    color: #071226;
}
.gh-dot-popup-loc {
    font-size: 11.5px;
    color: #f3d27a;
    margin-bottom: 3px;
    display: flex;
    align-items: center;
    gap: 4px;
}
.gh-dot-popup-name {
    font-size: 14.5px;
    font-weight: 700;
    line-height: 1.3;
    color: #fff;
    margin: 0 0 4px;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.gh-dot-popup-price {
    font-size: 12.5px;
    color: rgba(255, 255, 255, 0.78);
    margin-bottom: 10px;
}
.gh-dot-popup-actions {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 7px;
}
.gh-dot-popup-btn {
    text-align: center;
    font-size: 12px;
    font-weight: 700;
    padding: 7px 8px;
    border-radius: 8px;
    text-decoration: none;
    transition: opacity 0.18s;
}
.gh-dot-popup-btn:hover { opacity: 0.9; }
.gh-dot-popup-btn.primary {
    background: linear-gradient(135deg, #f3d27a, #d4af37);
    color: #071226;
}
.gh-dot-popup-btn.secondary {
    background: rgba(255, 255, 255, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.22);
    color: #fff;
}

/* Override Leaflet controls to match dark theme */
.gh-map-test .leaflet-control-zoom a {
    background: rgba(8, 20, 42, 0.88) !important;
    color: #f3d27a !important;
    border-color: rgba(212, 175, 55, 0.3) !important;
}
.gh-map-test .leaflet-control-attribution {
    background: rgba(7, 18, 38, 0.65) !important;
    color: rgba(255, 255, 255, 0.45) !important;
    font-size: 10px;
}
.gh-map-test .leaflet-control-attribution a { color: rgba(243, 210, 122, 0.7) !important; }

@media (max-width: 768px) {
    .gh-map-test { height: 86vh; min-height: 540px; }
    .gh-map-scroll-hint {
    position: absolute;
    inset: 0;
    z-index: 460;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(7, 18, 38, 0.35);
    pointer-events: none;
    opacity: 0;
    transition: opacity 0.22s ease;
}
.gh-map-scroll-hint.show { opacity: 1; }
.gh-map-scroll-hint span {
    background: rgba(8, 20, 42, 0.92);
    border: 1px solid rgba(212, 175, 55, 0.45);
    color: #fff;
    font-size: 13.5px;
    font-weight: 600;
    padding: 10px 18px;
    border-radius: 999px;
    box-shadow: 0 10px 28px rgba(0, 0, 0, 0.45);
}
.gh-map-bottombar { bottom: 62px; width: calc(100% - 24px); }
    .gh-map-controls { border-radius: 14px; width: 100%; justify-content: space-between; }
    .gh-map-search { width: 100%; }
    .gh-map-search:focus { width: 100%; }
    .gh-map-style-switch { left: 12px; bottom: 12px; }
}
</style>

<section class="gh-map-test" id="ghMapTestSection" aria-label="Bản đồ dự án Indochine">
    <div class="gh-map-header-fade" aria-hidden="true"></div>
    <div class="gh-map-canvas" id="ghProjectMap"></div>
    <div class="gh-map-scroll-hint" id="ghMapScrollHint" aria-hidden="true">
        <span>Giữ Ctrl + lăn chuột để phóng to / thu nhỏ bản đồ</span>
    </div>

    <div class="gh-map-bottombar">
        <div class="gh-map-controls">
            <input type="text" class="gh-map-search" id="ghMapSearch" placeholder="Tìm tên dự án, tỉnh thành...">
            <button type="button" class="gh-map-region-btn active" data-region="all">Cả nước</button>
            <button type="button" class="gh-map-region-btn" data-region="north">Bắc</button>
            <button type="button" class="gh-map-region-btn" data-region="central">Trung</button>
            <button type="button" class="gh-map-region-btn" data-region="south">Nam</button>
        </div>
    </div>

    <div class="gh-map-style-switch" id="ghMapStyleSwitch" aria-label="Chọn kiểu bản đồ">
        <button type="button" class="gh-map-style-btn active" data-style="clean">Sáng rõ</button>
        <button type="button" class="gh-map-style-btn" data-style="dark">Tối giản</button>
        <button type="button" class="gh-map-style-btn" data-style="satellite">Vệ tinh</button>
    </div>

    {{-- Compact Popup Card rendered right below the clicked dot --}}
    <div class="gh-dot-popup" id="ghDotPopup" role="dialog" aria-hidden="true">
        <button type="button" class="gh-dot-popup-close" id="ghDotPopupClose" aria-label="Đóng">&times;</button>
        <div class="gh-dot-popup-img">
            <img id="ghDotPopupImg" src="" alt="">
            <span class="gh-dot-popup-badge" id="ghDotPopupBadge"></span>
        </div>
        <div class="gh-dot-popup-loc" id="ghDotPopupLoc"></div>
        <h3 class="gh-dot-popup-name" id="ghDotPopupName"></h3>
        <div class="gh-dot-popup-price" id="ghDotPopupPrice"></div>
        <div class="gh-dot-popup-actions">
            <a href="#" class="gh-dot-popup-btn primary" id="ghDotPopupLink">Xem dự án</a>
            <a href="#gh-contact" class="gh-dot-popup-btn secondary" id="ghDotPopupQuote">Nhận báo giá</a>
        </div>
    </div>
</section>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<script src="https://unpkg.com/leaflet.markercluster@1.5.3/dist/leaflet.markercluster.js" crossorigin=""></script>
<script>
(function () {
    const mapEl = document.getElementById('ghProjectMap');
    if (!mapEl || typeof L === 'undefined') return;

    const allProjects = @json($explorerProjects);
    const projects = allProjects.filter(p => p.lat !== null && p.lng !== null && !isNaN(p.lat) && !isNaN(p.lng));

    const map = L.map(mapEl, {
        center: [16.05, 106.8],
        zoom: 6,
        minZoom: 5,
        maxZoom: 18,
        zoomControl: false,
        scrollWheelZoom: false
    });

    // Smart wheel handling: normal scroll scrolls the page; Ctrl + wheel zooms the map
    const scrollHintEl = document.getElementById('ghMapScrollHint');
    let hintTimer = null;
    mapEl.addEventListener('wheel', function (e) {
        if (e.ctrlKey || e.metaKey) {
            e.preventDefault();
            const delta = e.deltaY < 0 ? 1 : -1;
            map.setZoom(map.getZoom() + delta);
        } else if (scrollHintEl) {
            scrollHintEl.classList.add('show');
            clearTimeout(hintTimer);
            hintTimer = setTimeout(() => scrollHintEl.classList.remove('show'), 1400);
        }
    }, { passive: false });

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

    document.querySelectorAll('.gh-map-style-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            const key = btn.dataset.style;
            if (!baseLayers[key] || activeBaseLayer === baseLayers[key]) return;
            map.removeLayer(activeBaseLayer);
            activeBaseLayer = baseLayers[key].addTo(map);
            document.querySelectorAll('.gh-map-style-btn').forEach(b => b.classList.remove('active'));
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
                html: '<div class="gh-cluster" style="width:' + size + 'px;height:' + size + 'px;">' + count + '</div>',
                className: 'gh-dot-wrap',
                iconSize: [size, size]
            });
        }
    });
    map.addLayer(clusterGroup);

    const popupEl = document.getElementById('ghDotPopup');
    const popupClose = document.getElementById('ghDotPopupClose');
    const popupImg = document.getElementById('ghDotPopupImg');
    const popupBadge = document.getElementById('ghDotPopupBadge');
    const popupLoc = document.getElementById('ghDotPopupLoc');
    const popupName = document.getElementById('ghDotPopupName');
    const popupPrice = document.getElementById('ghDotPopupPrice');
    const popupLink = document.getElementById('ghDotPopupLink');
    const popupQuote = document.getElementById('ghDotPopupQuote');
    const countEl = document.getElementById('ghMapCount');
    const searchEl = document.getElementById('ghMapSearch');
    const regionBtns = Array.from(document.querySelectorAll('.gh-map-region-btn'));

    let activeProject = null;
    let activeDotEl = null;
    let currentRegion = 'all';
    let currentQuery = '';

    function positionPopup() {
        if (!activeProject || !popupEl.classList.contains('show')) return;
        const pt = map.latLngToContainerPoint([activeProject.lat, activeProject.lng]);
        const mapW = mapEl.clientWidth;
        const mapH = mapEl.clientHeight;
        const halfW = 142;

        const clampedX = Math.max(halfW, Math.min(mapW - halfW, pt.x));
        const clampedY = Math.max(70, Math.min(mapH - 255, pt.y));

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
        if (activeDotEl) activeDotEl.classList.remove('is-active');
        activeProject = project;

        const iconEl = marker.getElement();
        if (iconEl) {
            const dot = iconEl.querySelector('.gh-dot');
            if (dot) {
                dot.classList.add('is-active');
                activeDotEl = dot;
            }
        }

        popupImg.src = project.img;
        popupImg.alt = project.name;
        const badgeText = project.monopoly ? 'Độc quyền' : (project.newLaunch ? 'Mới ra mắt' : (project.catName || 'Dự án'));
        popupBadge.textContent = badgeText;
        popupLoc.textContent = '📍 ' + (project.loc || 'Việt Nam');
        popupName.textContent = project.name;
        popupPrice.textContent = project.price || '';
        popupLink.href = project.url;
        popupQuote.setAttribute('data-project', project.name);

        popupEl.classList.add('show');
        popupEl.setAttribute('aria-hidden', 'false');
        positionPopup();
    }

    function renderMarkers(fitView) {
        closePopup();
        clusterGroup.clearLayers();

        const q = currentQuery.trim().toLowerCase();
        const filtered = projects.filter(p => {
            if (currentRegion !== 'all' && p.region !== currentRegion) return false;
            if (q && !(p.name.toLowerCase().includes(q) || (p.loc || '').toLowerCase().includes(q))) return false;
            return true;
        });

        if (countEl) countEl.textContent = filtered.length + ' dự án';

        const markers = filtered.map(p => {
            const isHot = p.hot || p.monopoly || p.newLaunch;
            const size = isHot ? 15 : 12;
            const icon = L.divIcon({
                html: '<div class="gh-dot' + (isHot ? ' is-hot' : '') + '"></div>',
                className: 'gh-dot-wrap',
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
                map.fitBounds(bounds, { padding: [60, 60], maxZoom: 11 });
            }
        }
    }

    map.on('move zoom', positionPopup);
    map.on('click', closePopup);
    popupClose.addEventListener('click', closePopup);

    regionBtns.forEach(btn => {
        btn.addEventListener('click', function () {
            regionBtns.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            currentRegion = btn.dataset.region || 'all';
            renderMarkers(true);
        });
    });

    if (searchEl) {
        let timer = null;
        searchEl.addEventListener('input', function () {
            clearTimeout(timer);
            timer = setTimeout(() => {
                currentQuery = searchEl.value || '';
                renderMarkers(true);
            }, 220);
        });
    }

    renderMarkers(true);
})();
</script>
