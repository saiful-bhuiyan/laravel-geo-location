<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Queue\SerializesModels;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;

class LocationUpdated implements ShouldBroadcast
{
    use InteractsWithSockets, SerializesModels;

    public $userId;
    public $lat;
    public $lon;
    public $ts;

    public function __construct($userId, $lat, $lon, $ts)
    {
        $this->userId = $userId;
        $this->lat = $lat;
        $this->lon = $lon;
        $this->ts = $ts;
    }

    public function broadcastOn()
    {
        return new Channel('locations-channel');
    }

    public function broadcastAs()
    {
        return 'location.updated';
    }
}
