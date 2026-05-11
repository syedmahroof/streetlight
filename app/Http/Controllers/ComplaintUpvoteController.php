<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\ComplaintUpvote;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ComplaintUpvoteController extends Controller
{
    public function toggle(Request $request, Complaint $complaint): JsonResponse
    {
        $userId = $request->user()->id;

        $existing = ComplaintUpvote::where('complaint_id', $complaint->id)
            ->where('user_id', $userId)
            ->first();

        if ($existing) {
            $existing->delete();
            $complaint->decrement('upvotes_count');
            $complaint->decrement('verified_count');
            $upvoted = false;
        } else {
            ComplaintUpvote::create(['complaint_id' => $complaint->id, 'user_id' => $userId]);
            $complaint->increment('upvotes_count');
            $complaint->increment('verified_count');
            $upvoted = true;
        }

        $fresh = $complaint->fresh();

        return response()->json([
            'upvoted' => $upvoted,
            'upvotes_count' => $fresh->upvotes_count,
            'verified_count' => $fresh->verified_count,
        ]);
    }
}
