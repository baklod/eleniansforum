<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;
use Tighten\Ziggy\Ziggy;
use App\Models\Category;
use App\Models\Setting;
use App\Models\Thread;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            'auth' => [
                'user' => $request->user() ? [
                    'id' => $request->user()->id,
                    'name' => $request->user()->name,
                    'email' => $request->user()->email,
                ] : null,
            ],
            'ziggy' => fn () => [
                ...(new Ziggy)->toArray(),
                'location' => $request->url(),
            ],
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
                'error' => fn () => $request->session()->get('error'),
                'message' => fn () => $request->session()->get('message'),
            ],
            'device_uuid' => fn () => $request->attributes->get('device_uuid'),
            'allCategories' => fn () => Category::orderBy('sort_order')->withCount('threads')->get(),
            'allThreadsCount' => fn () => Thread::count(),
            'latestThreadsCount' => fn () => Thread::where('created_at', '>=', now()->subHours(24))->count(),
            'trendingThreadsCount' => fn () => Thread::where('views_count', '>=', 5)->orWhere('replies_count', '>=', 1)->count(),
            'siteSettings' => fn () => [
                'forum_name'      => Setting::get('forum_name',      'Elenians'),
                'tagline'         => Setting::get('tagline',          'Open community forum'),
                'notice_bar_text' => Setting::get('notice_bar_text', ''),
                'announcement_text' => Setting::get('announcement_text', ''),
            ],
        ];
    }
}
