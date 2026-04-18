<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class AssignDeviceUuid
{
    private const COOKIE_NAME = 'device_uuid';
    private const COOKIE_LIFETIME = 525600; // 1 year in minutes

    public function handle(Request $request, Closure $next): Response
    {
        $deviceUuid = $request->cookie(self::COOKIE_NAME);

        if (!$deviceUuid || !Str::isUuid($deviceUuid)) {
            $deviceUuid = (string) Str::uuid();
            
            Cookie::queue(
                Cookie::make(
                    self::COOKIE_NAME,
                    $deviceUuid,
                    self::COOKIE_LIFETIME,
                    '/',
                    null,
                    config('session.secure', false),
                    true, // httpOnly
                    false,
                    config('session.same_site', 'lax')
                )
            );
        }

        // Make device UUID available in the request
        $request->attributes->set('device_uuid', $deviceUuid);

        return $next($request);
    }
}
