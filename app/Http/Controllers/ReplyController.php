<?php

namespace App\Http\Controllers;

use App\Models\Reply;
use App\Models\Thread;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ReplyController extends Controller
{
    public function store(Request $request, Thread $thread)
    {
        $validator = Validator::make($request->all(), [
            'body' => 'required|string|min:2|max:3000',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $deviceUuid = $request->attributes->get('device_uuid');

        Reply::create([
            'thread_id' => $thread->id,
            'body' => $request->body,
            'device_uuid' => $deviceUuid,
        ]);

        return back()->with('success', 'Reply posted successfully!');
    }
}
