<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redis;
use App\Events\LocationUpdated;

class LocationController extends Controller
{
    protected $hashPrefix = 'loc:user:';
    protected $geoKey = 'locations:geo';

    public function update(Request $request){
        $request->validate([
            'lat'=>'required|numeric|between:-90,90',
            'lon'=>'required|numeric|between:-180,180',
            'ts'=>'required|integer'
        ]);

        $userId = $request->user()->id;
        $hashKey = $this->hashPrefix.$userId;

        Redis::hMSet($hashKey, [
            'lat'=>$request->lat,
            'lon'=>$request->lon,
            'ts'=>$request->ts
        ]);
        Redis::expire($hashKey,3600);
        Redis::geoadd($this->geoKey, $request->lon,$request->lat,$userId);

        event(new LocationUpdated($userId,$request->lat,$request->lon,$request->ts));

        return apiResponse(true,'Location updated successfully',[
            Redis::hgetall($hashKey)
        ]);
    }

    public function getLatestLocation($userId){
        $hashKey = $this->hashPrefix.$userId;
        $data = Redis::hgetall($hashKey);
        if(!$data) return response()->json(['success'=>false,'message'=>'Not found'],404);

        return apiResponse(true,'Location fetched successfully',[
            'user_id'=>$userId,
            'lat'=>$data['lat'],
            'lon'=>$data['lon'],
            'ts'=>$data['ts']
        ]);
    }

    public function getAllLatestLocations(){
        $keys = Redis::keys($this->hashPrefix.'*');
        $locations=[];
        foreach($keys as $key){
            $userId = str_replace($this->hashPrefix,'',$key);
            $data = Redis::hgetall($key);
            if($data) $locations[]=['user_id'=>$userId,'lat'=>$data['lat'],'lon'=>$data['lon'],'ts'=>$data['ts']];
        }


        return apiResponse(true,'Locations fetched successfully',$locations);
    }
}
