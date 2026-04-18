<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BannedDevice;
use App\Models\Setting;
use App\Models\Thread;
use App\Models\Reply;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;
use Inertia\Response;

class SettingsController extends Controller
{
    public function index(): Response
    {
        $admin = Auth::user();
        $s = Setting::getAllAsArray();

        return Inertia::render('Admin/Settings', [
            'admin' => $admin ? ['email' => $admin->email, 'name' => $admin->name] : null,
            'settings' => [
                'forum_name'       => $s['forum_name']       ?? 'Elenians',
                'tagline'          => $s['tagline']           ?? 'Open community forum',
                'notice_bar_text'  => $s['notice_bar_text']  ?? '',
                'allow_threads'    => ($s['allow_threads']    ?? '1') === '1',
                'allow_replies'    => ($s['allow_replies']    ?? '1') === '1',
                'rate_limit'       => (int) ($s['rate_limit']       ?? 10),
                'max_title_length' => (int) ($s['max_title_length'] ?? 150),
            ],
        ]);
    }

    public function updateSiteIdentity(Request $request)
    {
        $request->validate([
            'forum_name'      => 'required|string|max:100',
            'tagline'         => 'nullable|string|max:200',
            'notice_bar_text' => 'nullable|string|max:500',
        ]);

        Setting::set('forum_name',      $request->forum_name);
        Setting::set('tagline',         $request->tagline ?? '');
        Setting::set('notice_bar_text', $request->notice_bar_text ?? '');

        return back()->with('success', 'Site identity updated successfully.');
    }

    public function updatePostingRules(Request $request)
    {
        $request->validate([
            'allow_threads'    => 'required|boolean',
            'allow_replies'    => 'required|boolean',
            'rate_limit'       => 'required|integer|min:1|max:1000',
            'max_title_length' => 'required|integer|min:10|max:500',
        ]);

        Setting::set('allow_threads',    $request->allow_threads    ? '1' : '0');
        Setting::set('allow_replies',    $request->allow_replies    ? '1' : '0');
        Setting::set('rate_limit',       (string) $request->rate_limit);
        Setting::set('max_title_length', (string) $request->max_title_length);

        return back()->with('success', 'Posting rules updated successfully.');
    }

    public function updateCredentials(Request $request)
    {
        $admin = Auth::user();

        $request->validate([
            'email'    => 'required|email',
            'password' => 'nullable|min:8|confirmed',
        ]);

        $data = ['email' => $request->email];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $admin->update($data);

        return back()->with('success', 'Credentials updated successfully.');
    }

    public function clearAllBans()
    {
        BannedDevice::query()->delete();
        return back()->with('success', 'All device bans have been cleared.');
    }

    public function deleteAllContent()
    {
        Reply::query()->delete();
        Thread::query()->delete();
        return back()->with('success', 'All threads and replies have been permanently deleted.');
    }

    public function createAnnouncement()
    {
        $s = Setting::getAllAsArray();
        return Inertia::render('Admin/CreateAnnouncement', [
            'announcement_text' => $s['announcement_text'] ?? ''
        ]);
    }

    /**
     * Store the announcement text.
     */
    public function storeAnnouncement(Request $request)
    {
        $request->validate([
            'announcement_text' => 'nullable|string|max:1000',
        ]);

        Setting::set('announcement_text', $request->announcement_text);

        return back()->with('success', 'Announcement updated successfully.');
    }
}
