<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Thread;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Inertia\Inertia;
use Inertia\Response;

class ThreadController extends Controller
{
    public function index(Request $request): Response
    {
        $tab = $request->get('tab', 'all');
        $categorySlug = $request->get('category');
        $search = $request->get('search');
        $deviceUuid = $request->attributes->get('device_uuid');

        $query = Thread::with([
            'category',
            'reactions' => function ($q) use ($deviceUuid) {
                $q->where('device_uuid', $deviceUuid);
            }
        ]);

        // Filter by category
        if ($categorySlug) {
            $category = Category::where('slug', $categorySlug)->first();
            if ($category) {
                $query->where('category_id', $category->id);
            }
        }

        // Search
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('body', 'like', "%{$search}%");
            });
        }

        // Tab filtering
        switch ($tab) {
            case 'unanswered':
                $query->where('replies_count', 0)->orderByRaw('is_pinned DESC, created_at DESC');
                break;
            case 'most_replied':
                $query->orderByRaw('is_pinned DESC, replies_count DESC, created_at DESC');
                break;
            case 'most_viewed':
                $query->orderByRaw('is_pinned DESC, views_count DESC, created_at DESC');
                break;
            case 'latest':
                $query->latest();
                break;
            case 'trending':
                $query->trending();
                break;
            default:
                // All: pinned first, then by date
                $query->orderByRaw('is_pinned DESC, created_at DESC');
                break;
        }
        $threads = $query->paginate(20)->withQueryString();
        
        $threads->getCollection()->transform(function ($thread) {
            $thread->user_reaction = $thread->reactions->first()?->type;
            $thread->unsetRelation('reactions');
            return $thread;
        });

        $categories = Category::orderBy('sort_order')->withCount('threads')->get();
        $allThreadsCount = Thread::count();

        return Inertia::render('Forum/Index', [
            'threads' => $threads,
            'categories' => $categories,
            'allThreadsCount' => $allThreadsCount,
            'filters' => [
                'tab' => $tab,
                'category' => $categorySlug,
                'search' => $search,
            ],
        ]);
    }

    public function show(Request $request, Thread $thread): Response
    {
        $deviceUuid = $request->attributes->get('device_uuid');

        $thread->load([
            'category', 
            'replies' => function ($query) {
                $query->latest();
            },
            'reactions' => function ($query) use ($deviceUuid) {
                $query->where('device_uuid', $deviceUuid);
            }
        ]);

        $thread->user_reaction = $thread->reactions->first()?->type;
        $thread->unsetRelation('reactions');

        // Increment views
        $thread->incrementViews();

        return Inertia::render('Forum/Show', [
            'thread' => $thread,
        ]);
    }

    public function create(Request $request): Response
    {
        $categories = Category::orderBy('sort_order')->get();

        return Inertia::render('Forum/Create', [
            'categories' => $categories,
            'preselectedCategory' => $request->get('category'),
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|min:5|max:255',
            'body' => 'required|string|min:10|max:5000',
            'category_id' => 'required|exists:categories,id',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $deviceUuid = $request->attributes->get('device_uuid');

        $thread = Thread::create([
            'title' => $request->title,
            'body' => $request->body,
            'category_id' => $request->category_id,
            'device_uuid' => $deviceUuid,
        ]);

        return redirect()->route('forum.show', $thread)
            ->with('success', 'Thread created successfully!');
    }
}
