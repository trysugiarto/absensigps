@if(!$presensi || !$presensi->lokasi_in || !$presensi->lokasi_kantor)

<div class="alert alert-danger">
    Lokasi presensi atau lokasi kantor tidak ditemukan.
</div>

@else

<style>
    #map{
        height:350px;
        width:100%;
        border-radius:10px;
    }
</style>

<div id="map"></div>

<script>
    // ==========================
    // Lokasi User
    // ==========================
    var lokasi = "{{ $presensi->lokasi_in }}";
    var lok = lokasi.split(",");

    var latitude = parseFloat(lok[0]);
    var longitude = parseFloat(lok[1]);

    // ==========================
    // Lokasi Kantor
    // ==========================
    var lokasi_kantor = "{{ $presensi->lokasi_kantor }}";
    var kantor = lokasi_kantor.split(",");

    var kantor_lat = parseFloat(kantor[0]);
    var kantor_long = parseFloat(kantor[1]);

    // Radius kantor
    var radiuskantor = {{ $presensi->radius }};

    // ==========================
    // Membuat map
    // Fokus ke kantor
    // ==========================
    var map = L.map('map').setView(
        [kantor_lat, kantor_long],
        18
    );

    // Tile OpenStreetMap
    L.tileLayer(
        'https://tile.openstreetmap.org/{z}/{x}/{y}.png',
        {
            maxZoom: 22,
            attribution: '&copy; OpenStreetMap'
        }
    ).addTo(map);

    // ==========================
    // Icon User Biru
    // ==========================
    var userIcon = L.icon({
        iconUrl:
            'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/images/marker-icon.png',
        shadowUrl:
            'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/images/marker-shadow.png',
        iconSize: [25,41],
        iconAnchor: [12,41],
        popupAnchor: [1,-34]
    });

    // ==========================
    // Icon Kantor Merah
    // ==========================
    var kantorIcon = L.icon({
        iconUrl:
            'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-red.png',
        shadowUrl:
            'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/images/marker-shadow.png',
        iconSize: [25,41],
        iconAnchor: [12,41],
        popupAnchor: [1,-34]
    });

    // ==========================
    // Radar Merah Kantor
    // ==========================
    L.circle(
        [kantor_lat, kantor_long],
        {
            color: 'red',
            fillColor: '#ff0000',
            fillOpacity: 0.35,
            radius: radiuskantor,
            weight: 2
        }
    ).addTo(map);

    // ==========================
    // Marker Kantor
    // ==========================
    L.marker(
        [kantor_lat, kantor_long],
        {
            icon: kantorIcon
        }
    ).addTo(map)
    .bindPopup(
        "<b>Lokasi Kantor</b>"
    );

    // ==========================
    // Marker User
    // ==========================
    L.marker(
        [latitude, longitude],
        {
            icon: userIcon
        }
    ).addTo(map)
    .bindPopup(
        "<b>Lokasi User</b>"
    );

    // ==========================
    // Garis User ke Kantor
    // ==========================
    L.polyline(
        [
            [latitude, longitude],
            [kantor_lat, kantor_long]
        ],
        {
            color: 'blue',
            weight: 3,
            dashArray: '10,5'
        }
    ).addTo(map);

    // ==========================
    // Hitung Jarak
    // ==========================
    var jarak = map.distance(
        [latitude, longitude],
        [kantor_lat, kantor_long]
    );

    // ==========================
    // Popup Jarak
    // ==========================
    L.popup({
        closeButton: false,
        autoClose: false,
        closeOnClick: false
    })
    .setLatLng([
        latitude,
        longitude
    ])
    .setContent(
        "<b>Jarak dari kantor :</b><br>" +
        Math.round(jarak) +
        " meter"
    )
    .openOn(map);

    // ==========================
    // Perbaikan jika map di dalam modal
    // ==========================
    setTimeout(function(){
        map.invalidateSize();
    },500);

</script>

@endif