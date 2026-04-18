<?php

namespace App\Http\Controllers;

use App\Models\Thread;
use App\Models\ThreadReaction;
use Illuminate\Http\Request;

class ThreadReactionController extends Controller
{
    public function toggle(Request $request, Thread $thread)
    {
        $deviceUuid = $request->attributes->get('device_uuid');
        $type = $request->input('type');

        if (!$deviceUuid || !in_array($type, ['up', 'down', 'heart'])) {
            return redirect()->back();
        }

        $counterMap = [
            'up'    => 'upvotes_count',
            'down'  => 'downvotes_count',
            'heart' => 'hearts_count',
        ];

        $reaction = ThreadReaction::where('thread_id', $thread->id)
            ->where('device_uuid', $deviceUuid)
            ->first();

        if ($reaction) {
            if ($reaction->type === $type) {
                // Same reaction — remove it (toggle off)
                $reaction->delete();
                $thread->decrement($counterMap[$type]);
            } else {
                // Different reaction — switch it
                $oldType = $reaction->type;
                $reaction->update(['type' => $type]);
                $thread->decrement($counterMap[$oldType]);
                $thread->increment($counterMap[$type]);
            }
        } else {
            // New reaction
            ThreadReaction::create([
                'thread_id'   => $thread->id,
                'device_uuid' => $deviceUuid,
                'type'        => $type,
            ]);
            $thread->increment($counterMap[$type]);
        }

        return redirect()->back();
    }
}
