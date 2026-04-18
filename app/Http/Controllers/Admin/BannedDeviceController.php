<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BannedDevice;
use App\Models\Thread;
use App\Models\Reply;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Inertia\Inertia;
use Inertia\Response;

class BannedDeviceController extends Controller
{
    public function index(Request $request): Response
    {
        $status = $request->get('status', 'active');

        $query = BannedDevice::with('banner');

        if ($status === 'active') {
            $query->active();
        } elseif ($status === 'expired') {
            $query->expired();
        }

        $bannedDevices = $query->latest('banned_at')->paginate(20)->withQueryString();

        return Inertia::render('Admin/BannedDevices', [
            'bannedDevices' => $bannedDevices,
            'filters' => [
                'status' => $status,
            ],
            'totalActive' => BannedDevice::active()->count(),
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'device_uuid' => 'required|string|size:36|unique:banned_devices',
            'reason' => 'required|string|max:500',
            'expires_at' => 'nullable|date|after:now',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        BannedDevice::create([
            'device_uuid' => $request->device_uuid,
            'reason' => $request->reason,
            'banned_by' => Auth::id(),
            'banned_at' => now(),
            'expires_at' => $request->expires_at,
        ]);

        return back()->with('success', 'Device banned successfully.');
    }

    public function banFromThread(Request $request, Thread $thread)
    {
        $validator = Validator::make($request->all(), [
            'reason' => 'required|string|max:500',
            'expires_at' => 'nullable|date|after:now',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // Check if already banned
        if (BannedDevice::isBanned($thread->device_uuid)) {
            return back()->with('error', 'Device is already banned.');
        }

        BannedDevice::create([
            'device_uuid' => $thread->device_uuid,
            'reason' => $request->reason,
            'banned_by' => Auth::id(),
            'banned_at' => now(),
            'expires_at' => $request->expires_at,
        ]);

        return back()->with('success', 'Device banned successfully.');
    }

    public function banFromReply(Request $request, Reply $reply)
    {
        $validator = Validator::make($request->all(), [
            'reason' => 'required|string|max:500',
            'expires_at' => 'nullable|date|after:now',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // Check if already banned
        if (BannedDevice::isBanned($reply->device_uuid)) {
            return back()->with('error', 'Device is already banned.');
        }

        BannedDevice::create([
            'device_uuid' => $reply->device_uuid,
            'reason' => $request->reason,
            'banned_by' => Auth::id(),
            'banned_at' => now(),
            'expires_at' => $request->expires_at,
        ]);

        return back()->with('success', 'Device banned successfully.');
    }

    public function destroy(BannedDevice $bannedDevice)
    {
        $bannedDevice->delete();
        return back()->with('success', 'Ban removed successfully.');
    }
}
