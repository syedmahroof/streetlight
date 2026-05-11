<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\ComplaintReply;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class RepresentativeDashboardController extends Controller
{
    public function index(Request $request): Response
    {
        $representative = $request->user()->representative()->with('constituency.district')->firstOrFail();

        $complaints = Complaint::with(['user:id,name,avatar', 'category:id,name,icon,color', 'district:id,name'])
            ->where('representative_id', $representative->id)
            ->when($request->status, fn ($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $stats = [
            'total'       => Complaint::where('representative_id', $representative->id)->count(),
            'pending'     => Complaint::where('representative_id', $representative->id)->where('status', 'pending')->count(),
            'in_progress' => Complaint::where('representative_id', $representative->id)->where('status', 'in_progress')->count(),
            'resolved'    => Complaint::where('representative_id', $representative->id)->where('status', 'resolved')->count(),
        ];

        return Inertia::render('Dashboard/Representative', [
            'representative' => $representative,
            'complaints'     => $complaints,
            'stats'          => $stats,
            'filters'        => $request->only(['status']),
        ]);
    }

    public function updateStatus(Request $request, Complaint $complaint): RedirectResponse
    {
        $representative = $request->user()->representative;

        abort_if($complaint->representative_id !== $representative->id, 403);

        $request->validate(['status' => 'required|in:pending,acknowledged,in_progress,resolved,rejected']);

        $complaint->update(['status' => $request->status]);

        return back()->with('success', 'Status updated.');
    }

    public function reply(Request $request, Complaint $complaint): RedirectResponse
    {
        $representative = $request->user()->representative;
        abort_if($complaint->representative_id !== $representative->id, 403);

        $request->validate(['content' => 'required|string|max:2000']);

        ComplaintReply::create([
            'complaint_id' => $complaint->id,
            'user_id'      => $request->user()->id,
            'content'      => $request->content,
            'is_official'  => true,
        ]);

        return back()->with('success', 'Reply sent.');
    }
}
