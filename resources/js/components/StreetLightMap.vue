<script setup lang="ts">
import { onMounted, onBeforeUnmount, watch } from 'vue';
import { ref } from 'vue';
import type * as LNamespace from 'leaflet';

let L: typeof LNamespace;

export type MapMarker = {
    id: number;
    title: string;
    status: string;
    status_label: string;
    marker_color: 'red' | 'green' | 'amber';
    lat: number;
    lng: number;
    district_id?: number;
    category?: string;
    category_icon?: string;
    verified_count?: number;
    created_at?: string;
};

const props = withDefaults(defineProps<{
    markers?: MapMarker[];
    height?: string;
    interactive?: boolean;
    pickMode?: boolean;
    initialLat?: number | null;
    initialLng?: number | null;
}>(), {
    markers: () => [],
    height: '100%',
    interactive: true,
    pickMode: false,
    initialLat: null,
    initialLng: null,
});

const emit = defineEmits<{
    (e: 'pick', lat: number, lng: number): void;
}>();

const mapEl = ref<HTMLDivElement>();
let map: LNamespace.Map | null = null;
let markerLayer: LNamespace.LayerGroup | null = null;
let pickMarker: LNamespace.Marker | null = null;

const KERALA_CENTER: [number, number] = [10.8505, 76.2711];

function makeIcon(color: 'red' | 'green' | 'amber'): LNamespace.DivIcon {
    const colorMap = { red: '#ef4444', green: '#22c55e', amber: '#f59e0b' };
    const c = colorMap[color];
    return L.divIcon({
        className: '',
        html: `<div style="width:14px;height:14px;border-radius:50%;background:${c};border:2px solid rgba(255,255,255,0.9);box-shadow:0 0 8px ${c},0 0 16px ${c}44;position:relative;">
        <div style="position:absolute;inset:-5px;border-radius:50%;border:2px solid ${c}99;animation:pulse-ring-${color === 'amber' ? 'amber' : color} 2s ease-out infinite;"></div></div>`,
        iconSize: [14, 14],
        iconAnchor: [7, 7],
        popupAnchor: [0, -10],
    });
}

function makePickIcon(): LNamespace.DivIcon {
    return L.divIcon({
        className: '',
        html: `<div style="width:28px;height:28px;border-radius:50%;background:#facc15;border:3px solid #fff;box-shadow:0 0 16px #facc15,0 0 32px #facc1566;display:flex;align-items:center;justify-content:center;font-size:14px;">📍</div>`,
        iconSize: [28, 28],
        iconAnchor: [14, 14],
    });
}

function buildPopup(m: MapMarker): string {
    const statusColors: Record<string, string> = {
        pending: '#fca5a5', acknowledged: '#fcd34d',
        in_progress: '#c4b5fd', resolved: '#86efac', rejected: '#9ca3af',
    };
    const col = statusColors[m.status] ?? '#9ca3af';
    return `<div style="padding:12px;min-width:200px;font-family:sans-serif;">
        <div style="display:flex;align-items:center;gap:6px;margin-bottom:8px;">
            <span style="font-size:18px;">${m.category_icon ?? '💡'}</span>
            <span style="font-weight:700;font-size:13px;color:#f9fafb;line-height:1.3;">${m.title}</span>
        </div>
        <div style="display:flex;gap:6px;flex-wrap:wrap;margin-bottom:8px;">
            <span style="padding:2px 8px;border-radius:999px;font-size:11px;font-weight:600;background:rgba(0,0,0,0.3);color:${col};border:1px solid ${col}66;">${m.status_label}</span>
            ${m.category ? `<span style="padding:2px 8px;border-radius:999px;font-size:11px;background:rgba(255,255,255,0.08);color:#d1d5db;">${m.category}</span>` : ''}
        </div>
        ${m.verified_count ? `<div style="font-size:11px;color:#9ca3af;">✅ ${m.verified_count} verified</div>` : ''}
        ${m.created_at ? `<div style="font-size:11px;color:#6b7280;margin-top:2px;">🕐 ${m.created_at}</div>` : ''}
        <a href="/complaints/${m.id}" style="display:block;margin-top:10px;padding:5px 10px;background:#facc15;color:#0a1020;border-radius:6px;font-size:12px;font-weight:700;text-align:center;text-decoration:none;">View Report →</a>
    </div>`;
}

function renderMarkers() {
    if (!map || !markerLayer) { return; }
    markerLayer.clearLayers();
    for (const m of props.markers) {
        if (!m.lat || !m.lng) { continue; }
        const marker = L.marker([m.lat, m.lng], { icon: makeIcon(m.marker_color) })
            .bindPopup(buildPopup(m), { maxWidth: 260 });
        marker.on('click', () => {
            map?.setView([m.lat, m.lng], Math.max(map.getZoom(), 14));
        });
        marker.addTo(markerLayer);
    }
}

function placePickMarker(lat: number, lng: number) {
    if (!map) { return; }
    if (pickMarker) {
        pickMarker.setLatLng([lat, lng]);
    } else {
        pickMarker = L.marker([lat, lng], { icon: makePickIcon(), draggable: true }).addTo(map);
        pickMarker.on('dragend', () => {
            const pos = pickMarker?.getLatLng();
            if (pos) { emit('pick', pos.lat, pos.lng); }
        });
    }
    emit('pick', lat, lng);
}

function tryGeolocation() {
    if (!navigator.geolocation) { return; }
    navigator.geolocation.getCurrentPosition(
        (pos) => {
            const { latitude: lat, longitude: lng } = pos.coords;
            const inKerala = lat >= 8.17 && lat <= 12.78 && lng >= 74.85 && lng <= 77.62;
            if (inKerala) {
                map?.setView([lat, lng], 15);
                placePickMarker(lat, lng);
            }
        },
        () => {},
        { timeout: 6000, maximumAge: 60000 },
    );
}

onMounted(async () => {
    if (typeof window === 'undefined') { return; }

    L = await import('leaflet') as unknown as typeof LNamespace;
    if ((L as unknown as { default: typeof LNamespace }).default) {
        L = (L as unknown as { default: typeof LNamespace }).default;
    }

    if (!mapEl.value) { return; }

    const keralaBounds = L.latLngBounds([8.17, 74.85], [12.78, 77.62]);

    map = L.map(mapEl.value, {
        center: KERALA_CENTER,
        zoom: 8,
        zoomControl: true,
        scrollWheelZoom: props.interactive,
        dragging: props.interactive,
        maxBounds: keralaBounds.pad(0.3),
        maxBoundsViscosity: 0.7,
    });

    L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
        attribution: '© OpenStreetMap © CARTO',
        subdomains: 'abcd',
        maxZoom: 19,
    }).addTo(map);

    markerLayer = L.layerGroup().addTo(map);
    renderMarkers();

    if (props.pickMode) {
        if (props.initialLat && props.initialLng) {
            map.setView([props.initialLat, props.initialLng], 14);
            placePickMarker(props.initialLat, props.initialLng);
        } else {
            tryGeolocation();
        }

        map.on('click', (e: LNamespace.LeafletMouseEvent) => {
            const { lat, lng } = e.latlng;
            placePickMarker(lat, lng);
            map?.setView([lat, lng], Math.max(map.getZoom(), 14));
        });
    }
});

watch(() => props.markers, renderMarkers, { deep: true });

onBeforeUnmount(() => {
    map?.remove();
});
</script>

<template>
    <div ref="mapEl" :style="{ height }" class="w-full rounded-xl overflow-hidden" />
</template>
