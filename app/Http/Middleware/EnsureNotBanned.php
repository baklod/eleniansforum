<?php

namespace App\Http\Middleware;

use App\Models\BannedDevice;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureNotBanned
{
    public function handle(Request $request, Closure $next): Response
    {
        $deviceUuid = $request->attributes->get('device_uuid') 
                      ?? $request->cookie('device_uuid');

        if ($deviceUuid && BannedDevice::isBanned($deviceUuid)) {
            if ($request->inertia()) {
                return redirect()->back()->with('error', 'Your device has been banned from posting.');
            }

            return response()->json([
                'message' => 'Your device has been banned from posting.'
            ], 403);
        }

        return $next($request);
    }
}
