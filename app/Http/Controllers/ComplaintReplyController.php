<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\ComplaintReply;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ComplaintReplyController extends Controller
{
    public function store(Request $request, Complaint $complaint): RedirectResponse
    {
        $request->validate(['content' => 'required|string|max:2000']);

        $isOfficial = $request->user()->isRepresentative()
            && $request->user()->representative?->id === $complaint->representative_id;

        ComplaintReply::create([
            'complaint_id' => $complaint->id,
            'user_id'      => $request->user()->id,
            'content'      => $request->content,
            'is_official'  => $isOfficial,
        ]);

        return back()->with('success', 'Reply posted.');
    }
}
