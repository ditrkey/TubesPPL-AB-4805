import Map from 'ol/Map';
import View from 'ol/View';
import Feature from 'ol/Feature';
import Overlay from 'ol/Overlay';
import TileLayer from 'ol/layer/Tile';
import VectorLayer from 'ol/layer/Vector';
import VectorSource from 'ol/source/Vector';
import OSM from 'ol/source/OSM';
import Polygon from 'ol/geom/Polygon';
import LineString from 'ol/geom/LineString';
import Point from 'ol/geom/Point';
import { fromLonLat, toLonLat, transformExtent } from 'ol/proj';
import { Style, Fill, Stroke, Circle as CircleStyle, Text } from 'ol/style';
import 'ol/ol.css';
import 'flowbite';

const REKTORAT_COORDS = [107.6306, -6.9740];
const CAMPUS_EXTENT_4326 = [107.623680, -6.980678, 107.637885, -6.967664];

function getRiskStyle(riskLevel, name = '') {
    const palette = {
        tinggi: { fill: 'rgba(225, 29, 72, 0.34)', stroke: '#be123c' },
        sedang: { fill: 'rgba(245, 158, 11, 0.32)', stroke: '#d97706' },
        rendah: { fill: 'rgba(16, 185, 129, 0.28)', stroke: '#059669' },
    };
    const colors = palette[riskLevel] || palette.sedang;

    return new Style({
        fill: new Fill({ color: colors.fill }),
        stroke: new Stroke({ color: colors.stroke, width: 2.5 }),
        text: name
            ? new Text({
                  text: name,
                  font: '600 11px Poppins, sans-serif',
                  fill: new Fill({ color: '#0f172a' }),
                  stroke: new Stroke({ color: '#ffffff', width: 3 }),
                  overflow: true,
              })
            : undefined,
    });
}

function getRoadStyle(status) {
    if (status === 'ditutup') {
        return new Style({
            stroke: new Stroke({ color: '#e11d48', width: 4, lineDash: [8, 6] }),
        });
    }
    if (status === 'hati-hati' || status === 'waspada') {
        return new Style({
            stroke: new Stroke({ color: '#f59e0b', width: 3.5, lineDash: [6, 5] }),
        });
    }
    return new Style({
        stroke: new Stroke({ color: 'rgba(16, 185, 129, 0.45)', width: 2.5 }),
    });
}

function getAssemblyStyle(name, isSafe) {
    return new Style({
        image: new CircleStyle({
            radius: 8,
            fill: new Fill({ color: isSafe ? '#059669' : '#d97706' }),
            stroke: new Stroke({ color: '#ffffff', width: 2.5 }),
        }),
        text: new Text({
            text: name,
            offsetY: -16,
            font: '700 11px Poppins, sans-serif',
            fill: new Fill({ color: '#065f46' }),
            stroke: new Stroke({ color: '#ffffff', width: 3 }),
        }),
    });
}

function riskBadgeHtml(risk) {
    const map = {
        tinggi: 'bg-red-50 text-red-800 border-red-200',
        sedang: 'bg-amber-50 text-amber-800 border-amber-200',
        rendah: 'bg-emerald-50 text-emerald-800 border-emerald-200',
    };
    return `<span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold uppercase border ${map[risk] || map.sedang}">${risk}</span>`;
}

function roadBadgeHtml(status, label) {
    const map = {
        ditutup: 'bg-red-50 text-red-800 border border-red-200',
        'hati-hati': 'bg-amber-50 text-amber-800 border border-amber-200',
        waspada: 'bg-yellow-50 text-yellow-800 border border-yellow-200',
        aman: 'bg-emerald-50 text-emerald-800 border border-emerald-200',
    };
    return `<span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold ${map[status] || map.aman}">${label}</span>`;
}

function escapeHtml(str) {
    return String(str ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
}

/**
 * =========================================================================
 * 1. HALAMAN PETA UTAMA (/map) — Fitur 1, 2, 4, 5
 * =========================================================================
 */
function initMainMap() {
    const mapElement = document.getElementById('map');
    if (!mapElement) return;

    const campusExtent = transformExtent(CAMPUS_EXTENT_4326, 'EPSG:4326', 'EPSG:3857');

    const zonesSource = new VectorSource();
    const roadsSource = new VectorSource();
    const assemblySource = new VectorSource();
    const routeSource = new VectorSource();

    const roadsLayer = new VectorLayer({ source: roadsSource, zIndex: 10 });
    const zonesLayer = new VectorLayer({ source: zonesSource, zIndex: 20 });
    const routeLayer = new VectorLayer({ source: routeSource, zIndex: 30 });
    const assemblyLayer = new VectorLayer({ source: assemblySource, zIndex: 40 });

    const popupEl = document.getElementById('popup');
    const popupTitle = document.getElementById('popup-title');
    const popupContent = document.getElementById('popup-content');
    const popupCloser = document.getElementById('popup-closer');

    const overlay = new Overlay({
        element: popupEl,
        autoPan: { animation: { duration: 250 } },
        positioning: 'bottom-center',
        offset: [0, -12],
    });

    const map = new Map({
        target: 'map',
        layers: [
            new TileLayer({ source: new OSM() }),
            roadsLayer,
            zonesLayer,
            routeLayer,
            assemblyLayer,
        ],
        overlays: [overlay],
        view: new View({
            center: fromLonLat(REKTORAT_COORDS),
            zoom: 16,
            minZoom: 15,
            maxZoom: 19,
            extent: campusExtent,
            constrainOnlyCenter: false,
            smoothExtentConstraint: false,
        }),
    });

    function closePopup() {
        overlay.setPosition(undefined);
        popupEl.classList.add('hidden');
    }

    popupCloser?.addEventListener('click', closePopup);

    function openPopup(coord3857, title, html) {
        popupTitle.textContent = title;
        popupContent.innerHTML = html;
        popupEl.classList.remove('hidden');
        overlay.setPosition(coord3857);
    }

    // Tab switching
    const tabButtons = document.querySelectorAll('[data-tab-btn]');
    const tabPanels = document.querySelectorAll('[data-tab-panel]');
    function switchTab(target) {
        tabButtons.forEach((btn) => {
            const active = btn.dataset.tabBtn === target;
            btn.classList.toggle('border-red-700', active);
            btn.classList.toggle('text-slate-950', active);
            btn.classList.toggle('bg-white', active);
            btn.classList.toggle('border-transparent', !active);
            btn.classList.toggle('text-slate-500', !active);
        });
        tabPanels.forEach((panel) => {
            panel.classList.toggle('hidden', panel.dataset.tabPanel !== target);
        });
    }
    tabButtons.forEach((btn) => btn.addEventListener('click', () => switchTab(btn.dataset.tabBtn)));

    // Layer toggles
    document.getElementById('toggle-zones')?.addEventListener('change', (e) => zonesLayer.setVisible(e.target.checked));
    document.getElementById('toggle-roads')?.addEventListener('change', (e) => roadsLayer.setVisible(e.target.checked));
    document.getElementById('toggle-assembly')?.addEventListener('change', (e) => assemblyLayer.setVisible(e.target.checked));
    document.getElementById('toggle-route')?.addEventListener('change', (e) => routeLayer.setVisible(e.target.checked));

    // Reset map view & Quick Evacuate
    document.getElementById('btn-reset-view')?.addEventListener('click', () => {
        map.getView().animate({ center: fromLonLat(REKTORAT_COORDS), zoom: 16, duration: 350 });
    });

    document.getElementById('btn-quick-evacuate')?.addEventListener('click', () => {
        switchTab('route');
        document.getElementById('route-to').value = 'nearest_safe';
        calculateSafeRoute();
    });

    // State
    let currentRiskFilter = '';
    let currentSearch = '';
    let cachedData = null;

    async function loadSpatialData() {
        const params = new URLSearchParams();
        if (currentRiskFilter) params.set('risk_level', currentRiskFilter);
        if (currentSearch) params.set('search', currentSearch);
        const originVal = document.getElementById('route-from')?.value;
        if (originVal) params.set('origin', originVal);

        const res = await fetch(`/map/data?${params.toString()}`);
        const data = await res.json();
        cachedData = data;

        // Update summary stats
        document.getElementById('stat-tinggi').textContent = data.summary.tinggi;
        document.getElementById('stat-sedang').textContent = data.summary.sedang;
        document.getElementById('stat-roads-closed').textContent = data.summary.roads_closed;
        document.getElementById('stat-assignments').textContent = data.summary.active_assignments;

        renderZones(data.zones);
        renderRoads(data.roads);
        renderAssemblyPoints(data.assembly_points);
    }

    function renderZones(zones) {
        zonesSource.clear();
        const listEl = document.getElementById('zone-list');
        const countEl = document.getElementById('zone-list-count');
        countEl.textContent = `${zones.length} zona`;

        if (!zones.length) {
            listEl.innerHTML = `<div class="text-xs text-slate-400 text-center py-6 border border-dashed border-slate-200 rounded-md">Tidak ada zona banjir yang cocok dengan filter.</div>`;
            return;
        }

        const cards = [];
        zones.forEach((zone) => {
            if (zone.coordinates && zone.coordinates.length >= 3) {
                const ring3857 = zone.coordinates.map((c) => fromLonLat(c));
                const feature = new Feature({
                    geometry: new Polygon([ring3857]),
                    kind: 'zone',
                    payload: zone,
                });
                feature.setStyle(getRiskStyle(zone.risk_level, zone.name));
                zonesSource.addFeature(feature);
            }

            cards.push(`
                <div class="zone-card p-3 rounded-md border border-slate-200 hover:border-slate-400 hover:bg-slate-50 cursor-pointer transition-colors" data-zone-id="${zone.id}">
                    <div class="flex items-start justify-between gap-2 mb-1">
                        <div class="font-semibold text-xs text-slate-900 leading-snug">${escapeHtml(zone.name)}</div>
                        ${riskBadgeHtml(zone.risk_level)}
                    </div>
                    <p class="text-[11px] text-slate-500 line-clamp-2 mb-1.5">${escapeHtml(zone.description)}</p>
                    <div class="text-[10px] text-slate-400 flex items-center justify-between">
                        <span>Update: ${escapeHtml(zone.updated_at || '-')}</span>
                        <span class="text-red-700 font-semibold">Lihat di peta &rarr;</span>
                    </div>
                </div>
            `);
        });

        listEl.innerHTML = cards.join('');
        listEl.querySelectorAll('.zone-card').forEach((card) => {
            card.addEventListener('click', () => {
                const id = Number(card.dataset.zoneId);
                const z = zones.find((item) => item.id === id);
                if (!z) return;
                const center3857 = fromLonLat(z.centroid);
                map.getView().animate({ center: center3857, zoom: 17.5, duration: 400 });
                showZonePopup(z, center3857);
            });
        });
    }

    function showZonePopup(zone, coord3857) {
        const html = `
            <div class="flex items-center justify-between">
                <span class="text-slate-500">Tingkat Risiko:</span>
                ${riskBadgeHtml(zone.risk_level)}
            </div>
            <p class="text-slate-600 leading-relaxed">${escapeHtml(zone.description)}</p>
            <div class="text-[10px] text-slate-400 pt-1 border-t border-slate-100">
                Terakhir diperbarui: ${escapeHtml(zone.updated_at || '-')}
            </div>
            <button type="button" data-popup-evacuate class="w-full mt-1 bg-slate-900 hover:bg-slate-800 text-white font-semibold py-1.5 px-2.5 rounded transition-colors">
                Cari Rute Evakuasi Aman
            </button>
        `;
        openPopup(coord3857, zone.name, html);
        popupContent.querySelector('[data-popup-evacuate]')?.addEventListener('click', () => {
            switchTab('route');
            document.getElementById('route-to').value = 'nearest_safe';
            calculateSafeRoute();
        });
    }

    function renderRoads(roads) {
        roadsSource.clear();
        const listEl = document.getElementById('road-status-list');
        const badgeEl = document.getElementById('road-summary-badge');

        const closedCount = roads.filter((r) => r.status === 'ditutup').length;
        const cautionCount = roads.filter((r) => r.status === 'hati-hati' || r.status === 'waspada').length;
        const safeCount = roads.length - closedCount - cautionCount;
        badgeEl.textContent = `${closedCount} tutup | ${cautionCount} waspada | ${safeCount} aman`;

        // Urutkan jalan ditutup/hati-hati di atas
        const order = { ditutup: 0, 'hati-hati': 1, waspada: 2, aman: 3 };
        const sorted = [...roads].sort((a, b) => (order[a.status] ?? 9) - (order[b.status] ?? 9));

        const items = [];
        sorted.forEach((road) => {
            const line3857 = road.coordinates.map((c) => fromLonLat(c));
            const feature = new Feature({
                geometry: new LineString(line3857),
                kind: 'road',
                payload: road,
            });
            feature.setStyle(getRoadStyle(road.status));
            roadsSource.addFeature(feature);

            const affected = road.affected_zones?.map((z) => z.name).join(', ');
            items.push(`
                <div class="road-item p-2.5 rounded-md border border-slate-200 hover:border-slate-400 cursor-pointer transition-colors bg-white" data-road-id="${road.id}">
                    <div class="flex items-start justify-between gap-2">
                        <span class="text-xs font-semibold text-slate-900">${escapeHtml(road.name)}</span>
                        ${roadBadgeHtml(road.status, road.status === 'ditutup' ? 'Ditutup' : road.status === 'aman' ? 'Aman' : 'Waspada')}
                    </div>
                    <div class="text-[10px] text-slate-500 mt-1">
                        Jarak segmen: ${road.distance_m} m${affected ? ` | Terdampak: <span class="text-red-700 font-medium">${escapeHtml(affected)}</span>` : ''}
                    </div>
                </div>
            `);
        });

        listEl.innerHTML = items.join('');
        listEl.querySelectorAll('.road-item').forEach((el) => {
            el.addEventListener('click', () => {
                const road = roads.find((r) => r.id === el.dataset.roadId);
                if (!road) return;
                const mid = [
                    (road.coordinates[0][0] + road.coordinates[1][0]) / 2,
                    (road.coordinates[0][1] + road.coordinates[1][1]) / 2,
                ];
                const mid3857 = fromLonLat(mid);
                map.getView().animate({ center: mid3857, zoom: 17.5, duration: 400 });
                openPopup(
                    mid3857,
                    road.name,
                    `
                        <div class="flex items-center justify-between">
                            <span class="text-slate-500">Status Akses:</span>
                            ${roadBadgeHtml(road.status, road.status_label)}
                        </div>
                        <div class="text-slate-600">Panjang ruas: <b>${road.distance_m} meter</b></div>
                        ${
                            road.affected_zones?.length
                                ? `<div class="text-red-800 bg-red-50 border border-red-200 rounded p-2">Terdampak: ${road.affected_zones.map((z) => escapeHtml(z.name)).join(', ')}</div>`
                                : `<div class="text-emerald-800 bg-emerald-50 border border-emerald-200 rounded p-2">Ruas jalan aman untuk dilalui kendaraan maupun pejalan kaki.</div>`
                        }
                    `
                );
            });
        });
    }

    function renderAssemblyPoints(points) {
        assemblySource.clear();
        const listEl = document.getElementById('assembly-list');

        const cards = [];
        points.forEach((pt) => {
            const coord3857 = fromLonLat(pt.coords);
            const isSafe = pt.status === 'aman';
            const feature = new Feature({
                geometry: new Point(coord3857),
                kind: 'assembly',
                payload: pt,
            });
            feature.setStyle(getAssemblyStyle(pt.name.split('(')[0].trim(), isSafe));
            assemblySource.addFeature(feature);

            cards.push(`
                <div class="p-3 rounded-md border ${isSafe ? 'border-emerald-200 bg-emerald-50/40' : 'border-amber-200 bg-amber-50/40'}">
                    <div class="flex items-start justify-between gap-2">
                        <div class="font-semibold text-xs text-slate-900">${escapeHtml(pt.name)}</div>
                        <span class="px-2 py-0.5 rounded text-[10px] font-semibold border ${isSafe ? 'bg-emerald-50 text-emerald-800 border-emerald-200' : 'bg-amber-50 text-amber-800 border-amber-200'}">${escapeHtml(pt.status_label)}</span>
                    </div>
                    <div class="text-[11px] text-slate-600 mt-1 space-y-0.5">
                        <div>Kapasitas: <b>${escapeHtml(pt.capacity)}</b> | Elevasi: ${escapeHtml(pt.elevation)}</div>
                        <div class="text-slate-500">Fasilitas: ${escapeHtml(pt.facilities)}</div>
                        ${pt.distance_m !== null ? `<div class="text-sky-800 font-medium">Jarak garis lurus dari asal: ~${pt.distance_m} m</div>` : ''}
                    </div>
                    <div class="flex gap-2 mt-2.5">
                        <button type="button" data-zoom-assembly="${pt.id}" class="flex-1 text-[11px] font-semibold py-1.5 px-2 rounded bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 transition-colors">
                            Fokus Peta
                        </button>
                        <button type="button" data-route-assembly="${pt.id}" class="flex-1 text-[11px] font-semibold py-1.5 px-2 rounded bg-emerald-700 hover:bg-emerald-800 text-white transition-colors">
                            Rute ke Sini
                        </button>
                    </div>
                </div>
            `);
        });

        listEl.innerHTML = cards.join('');

        listEl.querySelectorAll('[data-zoom-assembly]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const pt = points.find((p) => p.id === btn.dataset.zoomAssembly);
                if (!pt) return;
                const c3857 = fromLonLat(pt.coords);
                map.getView().animate({ center: c3857, zoom: 17.5, duration: 400 });
                showAssemblyPopup(pt, c3857);
            });
        });

        listEl.querySelectorAll('[data-route-assembly]').forEach((btn) => {
            btn.addEventListener('click', () => {
                document.getElementById('route-to').value = btn.dataset.routeAssembly;
                switchTab('route');
                calculateSafeRoute();
            });
        });
    }

    function showAssemblyPopup(pt, coord3857) {
        openPopup(
            coord3857,
            pt.name,
            `
                <div class="flex items-center justify-between">
                    <span class="text-slate-500">Status Posko:</span>
                    <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200">${escapeHtml(pt.status_label)}</span>
                </div>
                <div class="text-slate-600">Kapasitas: <b>${escapeHtml(pt.capacity)}</b></div>
                <div class="text-slate-600">Elevasi: ${escapeHtml(pt.elevation)}</div>
                <div class="text-slate-500">Fasilitas: ${escapeHtml(pt.facilities)}</div>
                <button type="button" data-popup-route-to class="w-full mt-1 bg-emerald-700 hover:bg-emerald-800 text-white font-semibold py-1.5 px-2.5 rounded transition-colors">
                    Buat Rute Evakuasi ke Sini
                </button>
            `
        );
        popupContent.querySelector('[data-popup-route-to]')?.addEventListener('click', () => {
            document.getElementById('route-to').value = pt.id;
            switchTab('route');
            calculateSafeRoute();
        });
    }

    // Click handler pada peta OpenLayers
    map.on('singleclick', (evt) => {
        let handled = false;
        map.forEachFeatureAtPixel(evt.pixel, (feature) => {
            if (handled) return;
            const kind = feature.get('kind');
            const payload = feature.get('payload');
            if (kind === 'assembly') {
                handled = true;
                showAssemblyPopup(payload, fromLonLat(payload.coords));
            } else if (kind === 'zone') {
                handled = true;
                showZonePopup(payload, evt.coordinate);
            } else if (kind === 'road') {
                handled = true;
                openPopup(
                    evt.coordinate,
                    payload.name,
                    `
                        <div class="flex items-center justify-between">
                            <span class="text-slate-500">Status Akses:</span>
                            ${roadBadgeHtml(payload.status, payload.status_label)}
                        </div>
                        <div class="text-slate-600">Panjang ruas: <b>${payload.distance_m} meter</b></div>
                    `
                );
            }
        });
        if (!handled) {
            closePopup();
        }
    });

    // Filter chips & search
    document.querySelectorAll('.risk-chip').forEach((chip) => {
        chip.addEventListener('click', () => {
            currentRiskFilter = chip.dataset.risk || '';
            document.querySelectorAll('.risk-chip').forEach((c) => {
                c.classList.remove('ring-2', 'ring-offset-1', 'ring-slate-900', 'bg-slate-900', 'text-white', 'border-slate-900');
                if (!c.dataset.risk) {
                    c.classList.add('bg-slate-100', 'text-slate-700', 'border-slate-300');
                }
            });
            if (!currentRiskFilter) {
                chip.classList.remove('bg-slate-100', 'text-slate-700', 'border-slate-300');
                chip.classList.add('bg-slate-900', 'text-white', 'border-slate-900');
            } else {
                chip.classList.add('ring-2', 'ring-offset-1', 'ring-slate-900');
            }
            loadSpatialData();
        });
    });

    let searchTimer = null;
    document.getElementById('zone-search')?.addEventListener('input', (e) => {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => {
            currentSearch = e.target.value.trim();
            loadSpatialData();
        }, 250);
    });

    // Kalkulasi Rute Aman (Fitur 2)
    async function calculateSafeRoute() {
        const from = document.getElementById('route-from').value;
        const to = document.getElementById('route-to').value;
        const resultEl = document.getElementById('route-result');

        resultEl.classList.remove('hidden');
        resultEl.innerHTML = `<div class="text-xs text-slate-500 text-center py-4">Menghitung rute aman menghindari zona banjir...</div>`;

        const res = await fetch(`/map/route?from=${encodeURIComponent(from)}&to=${encodeURIComponent(to)}`);
        const data = await res.json();

        if (!res.ok || !data.success) {
            resultEl.innerHTML = `<div class="text-xs text-red-800 bg-red-50 border border-red-200 rounded-md p-3">${escapeHtml(data.message || 'Gagal menghitung rute.')}</div>`;
            return;
        }

        // Gambar rute pada OpenLayers
        routeSource.clear();
        const coords3857 = data.coordinates.map((c) => fromLonLat(c));

        if (coords3857.length >= 2) {
            const routeLine = new Feature({
                geometry: new LineString(coords3857),
                kind: 'route',
            });
            routeLine.setStyle([
                new Style({ stroke: new Stroke({ color: '#ffffff', width: 9 }) }),
                new Style({ stroke: new Stroke({ color: '#0284c7', width: 5.5 }) }),
            ]);
            routeSource.addFeature(routeLine);
        }

        const startPt = new Feature({ geometry: new Point(coords3857[0]) });
        startPt.setStyle(
            new Style({
                image: new CircleStyle({
                    radius: 8,
                    fill: new Fill({ color: '#0284c7' }),
                    stroke: new Stroke({ color: '#ffffff', width: 3 }),
                }),
                text: new Text({
                    text: 'ASAL',
                    offsetY: -16,
                    font: '700 10px Poppins, sans-serif',
                    fill: new Fill({ color: '#0369a1' }),
                    stroke: new Stroke({ color: '#ffffff', width: 3 }),
                }),
            })
        );
        routeSource.addFeature(startPt);

        const endPt = new Feature({ geometry: new Point(coords3857[coords3857.length - 1]) });
        endPt.setStyle(
            new Style({
                image: new CircleStyle({
                    radius: 9,
                    fill: new Fill({ color: '#16a34a' }),
                    stroke: new Stroke({ color: '#ffffff', width: 3 }),
                }),
                text: new Text({
                    text: 'TUJUAN AMAN',
                    offsetY: -16,
                    font: '700 10px Poppins, sans-serif',
                    fill: new Fill({ color: '#15803d' }),
                    stroke: new Stroke({ color: '#ffffff', width: 3 }),
                }),
            })
        );
        routeSource.addFeature(endPt);

        // Zoom peta pas ke jalur rute
        if (coords3857.length >= 2) {
            map.getView().fit(routeSource.getExtent(), { padding: [70, 70, 70, 70], maxZoom: 17.5, duration: 500 });
        }

        const bannerColor =
            data.safety_status === 'aman'
                ? 'bg-emerald-50 border-emerald-200 text-emerald-900'
                : data.safety_status === 'darurat'
                ? 'bg-rose-50 border-rose-200 text-rose-900'
                : 'bg-amber-50 border-amber-200 text-amber-900';

        resultEl.innerHTML = `
            <div class="rounded-md border p-3 ${bannerColor}">
                <div class="text-xs font-bold">${escapeHtml(data.safety_label)}</div>
                <div class="text-[11px] mt-1">
                    <b>${escapeHtml(data.from.name)}</b> &rarr; <b>${escapeHtml(data.to.name)}</b>
                </div>
                <div class="grid grid-cols-3 gap-2 mt-2.5 text-center">
                    <div class="bg-white/90 border border-black/5 rounded p-1.5">
                        <div class="text-sm font-bold text-slate-900 tabular-nums">${data.distance_m} m</div>
                        <div class="text-[10px] text-slate-500">Total Jarak</div>
                    </div>
                    <div class="bg-white/90 border border-black/5 rounded p-1.5">
                        <div class="text-sm font-bold text-slate-900 tabular-nums">${data.walking_minutes} mnt</div>
                        <div class="text-[10px] text-slate-500">Jalan Kaki</div>
                    </div>
                    <div class="bg-white/90 border border-black/5 rounded p-1.5">
                        <div class="text-sm font-bold text-slate-900 tabular-nums">${data.vehicle_minutes} mnt</div>
                        <div class="text-[10px] text-slate-500">Kendaraan</div>
                    </div>
                </div>
            </div>
            ${
                data.warnings?.length
                    ? `<div class="rounded-md bg-amber-50 border border-amber-200 p-2.5 text-[11px] text-amber-900 space-y-1">
                        <div class="font-bold">Catatan Keselamatan:</div>
                        ${data.warnings.map((w) => `<div>— ${escapeHtml(w)}</div>`).join('')}
                       </div>`
                    : ''
            }
            <div class="border border-slate-200 rounded-md p-3 bg-white">
                <div class="text-xs font-bold text-slate-800 mb-2">Panduan Langkah Rute (${data.steps.length} segmen)</div>
                <ol class="space-y-2">
                    ${data.steps
                        .map(
                            (step, idx) => `
                        <li class="flex items-start gap-2 text-[11px]">
                            <span class="w-5 h-5 rounded bg-slate-100 border border-slate-200 text-slate-700 font-semibold flex items-center justify-center shrink-0 tabular-nums">${idx + 1}</span>
                            <div class="flex-1">
                                <div class="font-semibold text-slate-900">${escapeHtml(step.road_name)}</div>
                                <div class="text-slate-500">${escapeHtml(step.from_name)} &rarr; ${escapeHtml(step.to_name)} (${step.distance_m} m)</div>
                            </div>
                            ${roadBadgeHtml(step.status, step.status === 'aman' ? 'Aman' : step.status === 'ditutup' ? 'Tinggi' : 'Waspada')}
                        </li>
                    `
                        )
                        .join('')}
                </ol>
            </div>
        `;
    }

    document.getElementById('route-form')?.addEventListener('submit', (e) => {
        e.preventDefault();
        calculateSafeRoute();
    });

    document.getElementById('route-from')?.addEventListener('change', () => {
        loadSpatialData();
    });

    document.getElementById('btn-clear-route')?.addEventListener('click', () => {
        routeSource.clear();
        const resultEl = document.getElementById('route-result');
        resultEl.innerHTML = '';
        resultEl.classList.add('hidden');
    });

    // Muat data awal
    loadSpatialData();
}

/**
 * =========================================================================
 * 2. EDITOR POLIGON ZONA BANJIR (/zona-banjir) — Fitur 1
 * =========================================================================
 */
function initZoneEditorMap() {
    const editorEl = document.getElementById('zone-editor-map');
    if (!editorEl) return;

    const campusExtent = transformExtent(CAMPUS_EXTENT_4326, 'EPSG:4326', 'EPSG:3857');
    const existingZonesSource = new VectorSource();
    const drawSource = new VectorSource();

    const map = new Map({
        target: 'zone-editor-map',
        layers: [
            new TileLayer({ source: new OSM() }),
            new VectorLayer({ source: existingZonesSource, zIndex: 10 }),
            new VectorLayer({ source: drawSource, zIndex: 20 }),
        ],
        view: new View({
            center: fromLonLat(REKTORAT_COORDS),
            zoom: 16,
            minZoom: 15,
            maxZoom: 19,
            extent: campusExtent,
        }),
    });

    // Tampilkan zona eksisting sebagai referensi
    const existingZones = window.__EXISTING_ZONES__ || [];
    existingZones.forEach((zone) => {
        if (zone.coordinates && zone.coordinates.length >= 3) {
            const feature = new Feature({
                geometry: new Polygon([zone.coordinates.map((c) => fromLonLat(c))]),
            });
            feature.setStyle(getRiskStyle(zone.risk_level, zone.name));
            existingZonesSource.addFeature(feature);
        }
    });

    let drawnPoints = [];
    const coordInput = document.getElementById('coordinates_json');
    const pointCountEl = document.getElementById('drawn-points-count');
    const riskSelect = document.getElementById('zone-risk-level');

    function redrawPolygon() {
        drawSource.clear();

        drawnPoints.forEach((pt, idx) => {
            const marker = new Feature({ geometry: new Point(fromLonLat(pt)) });
            marker.setStyle(
                new Style({
                    image: new CircleStyle({
                        radius: 6,
                        fill: new Fill({ color: '#0284c7' }),
                        stroke: new Stroke({ color: '#ffffff', width: 2 }),
                    }),
                    text: new Text({
                        text: String(idx + 1),
                        offsetY: -13,
                        font: '700 10px Poppins, sans-serif',
                        fill: new Fill({ color: '#0369a1' }),
                        stroke: new Stroke({ color: '#ffffff', width: 2.5 }),
                    }),
                })
            );
            drawSource.addFeature(marker);
        });

        if (drawnPoints.length >= 2) {
            const line = new Feature({ geometry: new LineString(drawnPoints.map((p) => fromLonLat(p))) });
            line.setStyle(new Style({ stroke: new Stroke({ color: '#0284c7', width: 2.5, lineDash: [5, 4] }) }));
            drawSource.addFeature(line);
        }

        if (drawnPoints.length >= 3) {
            const closed = [...drawnPoints, drawnPoints[0]].map((p) => fromLonLat(p));
            const poly = new Feature({ geometry: new Polygon([closed]) });
            poly.setStyle(getRiskStyle(riskSelect?.value || 'sedang', 'Area Baru'));
            drawSource.addFeature(poly);
            coordInput.value = JSON.stringify(drawnPoints);
            document.getElementById('polygon-client-alert')?.classList.add('hidden');
        } else {
            coordInput.value = '';
        }

        if (pointCountEl) {
            pointCountEl.textContent = `${drawnPoints.length} titik dipilih${drawnPoints.length < 3 ? ' (minimal 3 titik)' : ' ✓ Siap disimpan'}`;
        }
    }

    map.on('singleclick', (evt) => {
        const lonLat = toLonLat(evt.coordinate);
        drawnPoints.push([Number(lonLat[0].toFixed(6)), Number(lonLat[1].toFixed(6))]);
        redrawPolygon();
    });

    riskSelect?.addEventListener('change', redrawPolygon);

    document.getElementById('btn-undo-point')?.addEventListener('click', () => {
        drawnPoints.pop();
        redrawPolygon();
    });

    document.getElementById('btn-clear-polygon')?.addEventListener('click', () => {
        drawnPoints = [];
        redrawPolygon();
    });

    // Buat poligon kotak cepat di tengah tampilan peta saat ini
    document.getElementById('btn-quick-box')?.addEventListener('click', () => {
        const center3857 = map.getView().getCenter();
        const [lon, lat] = toLonLat(center3857);
        const dx = 0.00075;
        const dy = 0.00055;
        drawnPoints = [
            [Number((lon - dx).toFixed(6)), Number((lat + dy).toFixed(6))],
            [Number((lon + dx).toFixed(6)), Number((lat + dy).toFixed(6))],
            [Number((lon + dx).toFixed(6)), Number((lat - dy).toFixed(6))],
            [Number((lon - dx).toFixed(6)), Number((lat - dy).toFixed(6))],
        ];
        redrawPolygon();
    });

    // Validasi ringan sebelum submit agar user langsung diarahkan ke peta jika belum memilih 3 titik
    const zoneFormEl = document.getElementById('zone-form');
    const polygonAlertEl = document.getElementById('polygon-client-alert');
    zoneFormEl?.addEventListener('submit', (e) => {
        const isCreate = document.getElementById('zone-form-method')?.value === 'POST';
        if (isCreate && drawnPoints.length < 3) {
            e.preventDefault();
            if (polygonAlertEl) {
                polygonAlertEl.classList.remove('hidden');
            }
            editorEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    });

    // Fokus ke lokasi zona tertentu dari tombol tabel
    document.querySelectorAll('[data-focus-zone]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const centroid = JSON.parse(btn.dataset.focusZone);
            if (Array.isArray(centroid) && centroid.length === 2) {
                map.getView().animate({ center: fromLonLat(centroid), zoom: 17.5, duration: 400 });
                editorEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        });
    });

    // Mode Edit Zona
    const form = document.getElementById('zone-form');
    const methodField = document.getElementById('zone-form-method');
    const titleEl = document.getElementById('zone-form-title');
    const submitBtn = document.getElementById('zone-submit-btn');
    const cancelEditBtn = document.getElementById('btn-cancel-edit');
    const nameInput = document.getElementById('zone-name');
    const descInput = document.getElementById('zone-description');
    const storeAction = form?.dataset.storeAction;

    function resetToCreateMode() {
        form.action = storeAction;
        methodField.value = 'POST';
        titleEl.textContent = 'Tambah Zona Banjir Baru';
        submitBtn.textContent = 'Simpan Zona Banjir';
        cancelEditBtn.classList.add('hidden');
        nameInput.value = '';
        descInput.value = '';
        riskSelect.value = 'sedang';
        drawnPoints = [];
        redrawPolygon();
    }

    cancelEditBtn?.addEventListener('click', resetToCreateMode);

    document.querySelectorAll('[data-edit-zone]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const zone = JSON.parse(btn.dataset.editZone);
            form.action = `/zona-banjir/${zone.id}`;
            methodField.value = 'PUT';
            titleEl.textContent = `Edit Zona #${zone.id}: ${zone.name}`;
            submitBtn.textContent = 'Perbarui Zona Banjir';
            cancelEditBtn.classList.remove('hidden');

            nameInput.value = zone.name;
            descInput.value = zone.description;
            riskSelect.value = zone.risk_level;

            // Load koordinat eksisting (buang titik penutup jika duplikat titik awal)
            const pts = [...(zone.coordinates || [])];
            if (pts.length > 3) {
                const f = pts[0];
                const l = pts[pts.length - 1];
                if (Math.abs(f[0] - l[0]) < 1e-6 && Math.abs(f[1] - l[1]) < 1e-6) {
                    pts.pop();
                }
            }
            drawnPoints = pts;
            redrawPolygon();

            if (zone.centroid) {
                map.getView().animate({ center: fromLonLat(zone.centroid), zoom: 17, duration: 400 });
            }
            form.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    });

    // Pulihkan koordinat jika validasi gagal (old input)
    if (coordInput?.value) {
        try {
            const parsed = JSON.parse(coordInput.value);
            if (Array.isArray(parsed)) {
                drawnPoints = parsed;
                redrawPolygon();
            }
        } catch {
            // abaikan
        }
    }
}

document.addEventListener('DOMContentLoaded', () => {
    initMainMap();
    initZoneEditorMap();
});
