@extends('admin.layouts.master')

@section('body')
<style>
    #map { height: 85vh; width: 100%; border-radius: 10px; }
    .info-box {
        background: #fff;
        padding: 12px 15px;
        border-radius: 6px;
        box-shadow: 0 0 10px rgba(0,0,0,0.15);
        font-size: 14px;
        margin-bottom: 15px;
    }
</style>


<div class="container my-4">
    <div class="page-header">
        <div class="page-title">
            <h4>Live Location Viewer</h4>
            <h6>Track {{ $user->name }} (User ID: {{ $user->id }}) in real time</h6>
        </div>
    </div>

    <div class="info-box">
        <strong>User ID:</strong> {{ $user->id }} <br>
        <strong>Name:</strong> {{ $user->name }} <br>
        <strong>Last Latitude:</strong> <span id="lat">{{ $user->latestLocation->lat ?? '-' }}</span><br>
        <strong>Last Longitude:</strong> <span id="lon">{{ $user->latestLocation->lon ?? '-' }}</span><br>
        <strong>Last Update:</strong> <span id="ts">{{ $user->latestLocation->updated_at ?? 'N/A' }}</span><br>
    </div>

    <div id="map"></div>
    </div>
@endsection

@section('script')
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css">
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script src="https://js.pusher.com/8.4.0/pusher.min.js"></script>

<script>
    // Initialize map coordinates
    let initLat = {{ $user->latestLocation->lat ?? 23.8103 }};
    let initLon = {{ $user->latestLocation->lon ?? 90.4125 }};
    let map = L.map('map').setView([initLat, initLon], 14);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19
    }).addTo(map);

    let marker = L.marker([initLat, initLon]).addTo(map);

    // ---------------------------
    // Reverb / Pusher client
    // ---------------------------
    Pusher.logToConsole = false;

    // Use Laravel config instead of env() directly
    let pusher = new Pusher('{{ config("broadcasting.connections.reverb.key") }}', {
        cluster: '{{ config("broadcasting.connections.reverb.options.cluster") }}',
        forceTLS: false,
        disableStats: true,
        enabledTransports: ['ws'],
        wsHost: '{{ config("broadcasting.connections.reverb.options.host") }}',
        wsPort: {{ config("broadcasting.connections.reverb.options.port") }},
        scheme: '{{ config("broadcasting.connections.reverb.options.scheme") }}',
    });

    let channel = pusher.subscribe('locations-channel');

    channel.bind('location.updated', function(data) {
        if(data.userId != {{ $user->id }}) return;

        let lat = parseFloat(data.lat);
        let lon = parseFloat(data.lon);

        // Update info-box
        document.getElementById('lat').textContent = lat;
        document.getElementById('lon').textContent = lon;
        document.getElementById('ts').textContent = new Date(data.ts*1000).toLocaleTimeString();

        // Update marker and center map
        marker.setLatLng([lat, lon]);
        map.setView([lat, lon]);
    });
</script>
@endsection
