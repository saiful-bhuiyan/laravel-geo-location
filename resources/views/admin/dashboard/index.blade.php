@extends('admin.layouts.master')
@section('body')
<div class="content">
    <table id="online-users-table" class="table table-striped">
        <thead>
            <tr>
                <th>Sno</th>
                <th>Name</th>
                <th>Email</th>
                <th>Last Latitude</th>
                <th>Last Longitude</th>
                <th>Last Activity</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $index => $user)
            <tr id="user-{{ $user->id }}">
                <td>{{ $index+1 }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td class="lat">{{ $user->latestLocation->lat ?? '-' }}</td>
                <td class="lon">{{ $user->latestLocation->lon ?? '-' }}</td>
                <td class="ts">{{ $user->latestLocation ? $user->latestLocation->updated_at->format('H:i:s') : 'N/A' }}</td>
                <td>
                    @if($user->latestLocation)
                    <a href="{{ route('admin.user.map',$user->id) }}" class="btn btn-primary btn-sm" target="_blank">View Location</a>
                    @else
                    <button disabled>View Location</button>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div>
        {{ $users->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection

@section('script')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.3/dist/leaflet.css"/>
<script src="https://unpkg.com/leaflet@1.9.3/dist/leaflet.js"></script>
<script src="https://js.pusher.com/8.4.0/pusher.min.js"></script>

<script>
var markers = {};

// Connect to Reverb (self-hosted Pusher-compatible)
var pusher = new Pusher('{{ env("REVERB_APP_KEY") }}', {
    cluster: 'mt1', // required, but ignored by Reverb
    wsHost: '{{ env("REVERB_HOST", "127.0.0.1") }}',
    wsPort: {{ env("REVERB_PORT", 8080) }},
    scheme: '{{ env("REVERB_SCHEME", "http") }}',
    forceTLS: false,
    disableStats: true,
    enabledTransports: ['ws']
});

var channel = pusher.subscribe('locations-channel');

channel.bind('location.updated', function(data){
    var id = data.userId;
    var lat = data.lat;
    var lon = data.lon;

    // Update table
    var row = document.getElementById('user-'+id);
    if(row){
        row.querySelector('.lat').innerText = lat;
        row.querySelector('.lon').innerText = lon;
        row.querySelector('.ts').innerText = new Date(data.ts*1000).toLocaleTimeString();
    }
});
</script>
@endsection
