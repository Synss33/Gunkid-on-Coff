import L from 'leaflet';
import 'leaflet/dist/leaflet.css';

const DEFAULT_CENTER = [-7.967, 110.6];
const OSM_TILE_URL = 'https://tile.openstreetmap.org/{z}/{x}/{y}.png';
const OSM_ATTRIBUTION = '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors';

const createMap = (element, center, zoom) => {
    const map = L.map(element).setView(center, zoom);

    L.tileLayer(OSM_TILE_URL, {
        attribution: OSM_ATTRIBUTION,
        maxZoom: 19,
    }).addTo(map);

    return map;
};

const escapeHtml = (value) => String(value)
    .replaceAll('&', '&amp;')
    .replaceAll('<', '&lt;')
    .replaceAll('>', '&gt;')
    .replaceAll('"', '&quot;')
    .replaceAll("'", '&#039;');

const shopMapElement = document.querySelector('[data-shop-map]');

if (shopMapElement) {
    const shops = JSON.parse(shopMapElement.dataset.shops || '[]');
    const map = createMap(shopMapElement, DEFAULT_CENTER, 10);
    const markers = shops.map((shop) => L.marker([shop.latitude, shop.longitude])
        .bindPopup(`<strong>${escapeHtml(shop.name)}</strong><br><a href="${escapeHtml(shop.url)}">Lihat detail</a>`)
        .addTo(map));

    if (markers.length) {
        map.fitBounds(L.featureGroup(markers).getBounds().pad(0.15));
    }
}

const locationMapElement = document.querySelector('[data-location-map]');

if (locationMapElement) {
    const latitudeInput = document.getElementById(locationMapElement.dataset.latitudeInput);
    const longitudeInput = document.getElementById(locationMapElement.dataset.longitudeInput);
    const radiusInput = document.getElementById(locationMapElement.dataset.radiusInput);
    const statusElement = document.querySelector('[data-location-status]');
    const initialLatitude = Number(latitudeInput?.value) || DEFAULT_CENTER[0];
    const initialLongitude = Number(longitudeInput?.value) || DEFAULT_CENTER[1];
    const map = createMap(locationMapElement, [initialLatitude, initialLongitude], 11);
    const visitorMarker = L.marker([initialLatitude, initialLongitude], { draggable: true }).addTo(map);
    const radiusCircle = L.circle([initialLatitude, initialLongitude], {
        radius: Math.max(0.1, Number(radiusInput?.value || 10)) * 1000,
    }).addTo(map);

    const updateLocation = (latitude, longitude) => {
        if (latitudeInput && longitudeInput) {
            latitudeInput.value = latitude.toFixed(7);
            longitudeInput.value = longitude.toFixed(7);
        }
        visitorMarker.setLatLng([latitude, longitude]);
        radiusCircle.setLatLng([latitude, longitude]);
        map.setView([latitude, longitude]);
    };

    visitorMarker.on('dragend', () => {
        const location = visitorMarker.getLatLng();
        updateLocation(location.lat, location.lng);
        if (statusElement) {
            statusElement.textContent = 'Pin diperbarui. Koordinat hanya digunakan untuk pencarian ini.';
        }
    });

    map.on('click', (event) => {
        updateLocation(event.latlng.lat, event.latlng.lng);
        if (statusElement) {
            statusElement.textContent = 'Pin diperbarui. Koordinat hanya digunakan untuk pencarian ini.';
        }
    });

    radiusInput?.addEventListener('input', () => {
        radiusCircle.setRadius(Math.max(0.1, Number(radiusInput.value || 0.1)) * 1000);
    });

    document.querySelector('[data-use-location]')?.addEventListener('click', () => {
        if (! navigator.geolocation) {
            if (statusElement) {
                statusElement.textContent = 'Browser tidak mendukung GPS. Pilih pin atau masukkan koordinat manual.';
            }
            return;
        }

        if (statusElement) {
            statusElement.textContent = 'Meminta izin lokasi…';
        }

        navigator.geolocation.getCurrentPosition(
            (position) => {
                updateLocation(position.coords.latitude, position.coords.longitude);
                if (statusElement) {
                    statusElement.textContent = 'Lokasi digunakan untuk pencarian ini.';
                }
            },
            () => {
                if (statusElement) {
                    statusElement.textContent = 'Izin lokasi tidak tersedia. Pilih pin atau masukkan koordinat manual.';
                }
            },
            { enableHighAccuracy: false, timeout: 10000, maximumAge: 300000 },
        );
    });
}

const shopDetailMapElement = document.querySelector('[data-shop-detail-map]');

if (shopDetailMapElement) {
    const latitude = Number(shopDetailMapElement.dataset.latitude);
    const longitude = Number(shopDetailMapElement.dataset.longitude);
    if (Number.isFinite(latitude) && Number.isFinite(longitude)) {
        const map = createMap(shopDetailMapElement, [latitude, longitude], 15);
        L.marker([latitude, longitude]).addTo(map).bindPopup(escapeHtml(shopDetailMapElement.dataset.name || 'Lokasi kedai')).openPopup();
    }
}
