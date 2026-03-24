<template> 
    <div id="map" ></div>  
</template>

<script>
import { ref, onMounted, getCurrentInstance } from 'vue'


/**
 ** Package Dependencies
 *  > npm install leaflet
 *  > npm install leaflet.awesome-markers
 *  > Install additional Plugins
 * 
 ** Icons
 *  > npm install @fortawesome/fontawesome-free
 * 
 ** References:
 *  Doks: https://leafletjs.com/index.html
 *  Plugins: 
 *      > https://leafletjs.com/plugins.html
 *      > https://github.com/Leaflet/Leaflet.markercluster
 */
import L from 'leaflet'

// ✅ Leaflet core styles
import 'leaflet/dist/leaflet.css'
import 'leaflet.awesome-markers/dist/leaflet.awesome-markers';
import 'leaflet.awesome-markers/dist/leaflet.awesome-markers.css';
import '@fortawesome/fontawesome-free/css/all.css';

// ✅ MarkerCluster plugin
import 'leaflet.markercluster'
import 'leaflet.markercluster/dist/MarkerCluster.css'
import 'leaflet.markercluster/dist/MarkerCluster.Default.css'

export default {
    name: 'LeafletMap',
    props: {
        events: Array
    },

    emits: [
        'click-title'
    ],

    watch: {
        events: {
            handler(events) {
                this.addMarkersToMap(events)
            },
            deep: true
        }
    },

    setup() {

        // Init
        const { proxy } = getCurrentInstance();
        const latitude = ref(50.3769)
        const longitude = ref(4.5417)
        const zoomLevel = 3;
        const maxZoom = 19;
        const map = ref(null);
        const markers = ref(null)

        // Get current Position
        navigator.geolocation.getCurrentPosition((position) => {
            latitude.value = position.coords.latitude
            longitude.value = position.coords.longitude
        });

        const addMarkersToMap = (events) => {
            
            // Close any open popup before removing markers 
            if (!markers.value || !map.value) return; 
            map.value.closePopup(); 
            markers.value.clearLayers();

            // Add Layers
            events?.forEach(ev => {

                // Setup
                const markerIcon = L.AwesomeMarkers.icon({
                    icon: 'calendar',
                    markerColor: 'blue',
                    prefix: 'fa'
                })

                const lat = ev.location?.lat
                const lng = ev.location?.lng
                if (!lat || !lng) return

                // Build chips HTML from tags
                const eventType = ev.type?.label ?? 'Individual'
                const address = ev.location?.area + ', ' + ev.location?.country
                const chipsHtml = ev.tags && ev.tags.length
                    ? ev.tags.map(tag => `
                            <span class="popup-tags">${tag}</span>
                        `).join('')
                    : '<span class="popup-tags">N/A</span>'

                // Popup Component
                const marker = L.marker([lat, lng], { icon: markerIcon }).bindPopup(`
                    <span id="popup-title-actions" class="_hover text-primary">${ev.title ?? 'Unnamed event'}</span>
                    <hr>
                    <span class="text-mini">${ address ?? 'No address available.' }</span><br>
                    <span class="text-caption"><b>Start:</b> ${proxy.$tp.datetime(ev.datetime_start)}</span><br>
                    <span class="text-caption"><b>End:</b> ${proxy.$tp.datetime(ev.datetime_end)}</span><br>
                    <hr>
                    <div class="text-mini flex justify-center">
                        <span class="popup-tags"><b>${eventType}</b></span>
                        ${chipsHtml}
                    </div>
                `)

                // Add data to layer
                marker.eventData = ev
                markers.value.addLayer(marker)
            })
        }

        // Listens on Actions within Popup
        const addPopupListener = (marker) => {
            const popup = marker.getPopup()
            if (popup) {
                const contentNode = popup._contentNode
                if (contentNode) {
                    
                    // Title Actions
                    const el = contentNode.querySelector('#popup-title-actions')
                    el.addEventListener('click', (e) => {
                        e.preventDefault()
                        proxy.$emit('click-title', marker.eventData)
                    })
                }
            }
        }

        // Init Map
        onMounted(() => {
            map.value = L.map('map', {
                zoomAnimation: true, 
                /* BUG if SET to TRUE: Popup.js:253  Uncaught TypeError: Cannot read properties of null (reading '_latLngToNewLayerPoint')
                    at Proxy._animateZoom (Popup.js:253:23)
                    at Proxy.fire (Events.js:195:9)
                    at Proxy._animateZoom (Map.js:1701:8)
                    at Proxy.<anonymous> (Map.js:1679:9)*/
                markerZoomAnimation: true
            }).setView([latitude.value, longitude.value], zoomLevel)
            
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: maxZoom,
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map.value)

            markers.value = L.markerClusterGroup()
            map.value.addLayer(markers.value)
            
            // Marker Actions
            markers.value.on('click', function (a) {
                const marker = a.layer
                addPopupListener(marker)
            });
        })

        return {
            map,
            markers,
            addMarkersToMap
        }
    },

    mounted() {
        this.addMarkersToMap(this.events)
    },
}
</script>

<style>
#map {
    position: absolute;
    right: 0;
    left: 0;
    top: 0;
    height: calc(100vh);
    width: 100%;
}

.leaflet-popup-content {
    width: 240px !important;
}

.leaflet-popup-content .text-mini {
    font-size: 11px;
}

.leaflet-popup-content .popup-tags {
    display:inline-block;
    background:#e0e0e0;
    color:#333;
    border-radius:12px;
    padding:2px 8px;
    margin:2px;
    font-size:11px;
}
</style>
