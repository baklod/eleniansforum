<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class LocationController extends Controller
{
    // Brgy. Santa Elena, Bula coordinates
    const SANTA_ELENA_LAT = 13.4865;
    const SANTA_ELENA_LNG = 123.3134;
    // 5 km radius
    const ALLOWED_RADIUS_KM = 5.0;

    public function show(Request $request)
    {
        // If they are already verified, redirect them home
        if ($request->session()->get('location_verified') === true) {
            return redirect()->route('forum.index');
        }

        return Inertia::render('Forum/VerifyLocation', [
            'status' => $request->session()->get('location_verified')
        ]);
    }

    public function verify(Request $request)
    {
        $request->validate([
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);

        $lat = $request->latitude;
        $lng = $request->longitude;

        $distance = $this->haversineGreatCircleDistance(
            self::SANTA_ELENA_LAT, 
            self::SANTA_ELENA_LNG, 
            $lat, 
            $lng
        );

        if ($distance <= self::ALLOWED_RADIUS_KM) {
            $request->session()->put('location_verified', true);
            return redirect()->route('forum.index');
        } else {
            $request->session()->put('location_verified', 'failed');
            return back()->withErrors(['location' => 'Your location is outside the permitted area.']);
        }
    }

    /**
     * Calculates the great-circle distance between two points, with
     * the Haversine formula.
     * @return float Distance in kilometers
     */
    private function haversineGreatCircleDistance($latitudeFrom, $longitudeFrom, $latitudeTo, $longitudeTo, $earthRadius = 6371.0)
    {
        // convert from degrees to radians
        $latFrom = deg2rad($latitudeFrom);
        $lonFrom = deg2rad($longitudeFrom);
        $latTo = deg2rad($latitudeTo);
        $lonTo = deg2rad($longitudeTo);

        $latDelta = $latTo - $latFrom;
        $lonDelta = $lonTo - $lonFrom;

        $angle = 2 * asin(sqrt(pow(sin($latDelta / 2), 2) +
            cos($latFrom) * cos($latTo) * pow(sin($lonDelta / 2), 2)));
        
        return $angle * $earthRadius;
    }
}
