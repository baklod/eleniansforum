<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reply;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ReplyController extends Controller
{
    public function index(Request $request): Response
    {
        $query = Reply::with('thread');

        if ($search = $request->get('search')) {
            $query->where('body', 'like', "%{$search}%")
                  ->orWhere('device_uuid', 'like', "%{$search}%");
        }

        $replies = $query->latest()->paginate(20)->withQueryString();

        return Inertia::render('Admin/Replies', [
            'replies' => $replies,
            'filters' => [
                'search' => $search,
            ],
        ]);
    }

    public function destroy(Reply $reply)
    {
        $reply->delete();
        return redirect()->route('admin.replies.index')
            ->with('success', 'Reply deleted successfully.');
    }
}
