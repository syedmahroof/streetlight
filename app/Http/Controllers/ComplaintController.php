<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreComplaintRequest;
use App\Http\Requests\UpdateComplaintRequest;
use App\Models\Category;
use App\Models\Complaint;
use App\Models\District;
use App\Models\Representative;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class ComplaintController extends Controller
{
    public function index(Request $request): Response
    {
        $complaints = Complaint::query()
            ->with(['user:id,name,avatar', 'category:id,name,name_ml,icon,color', 'district:id,name,name_ml', 'representative.user:id,name'])
            ->where('is_public', true)
            ->when($request->district_id, fn ($q) => $q->where('district_id', $request->district_id))
            ->when($request->category_id, fn ($q) => $q->where('category_id', $request->category_id))
            ->when($request->status, fn ($q) => $q->where('status', $request->status))
            ->when($request->search, fn ($q) => $q->where('title', 'like', "%{$request->search}%"))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $markers = Complaint::query()
            ->select(['id', 'title', 'status', 'latitude', 'longitude', 'category_id'])
            ->where('is_public', true)
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->when($request->district_id, fn ($q) => $q->where('district_id', $request->district_id))
            ->when($request->category_id, fn ($q) => $q->where('category_id', $request->category_id))
            ->when($request->status, fn ($q) => $q->where('status', $request->status))
            ->limit(300)
            ->get()
            ->map(fn (Complaint $c) => [
                'id' => $c->id,
                'title' => $c->title,
                'status' => $c->status,
                'status_label' => $c->statusLabel(),
                'marker_color' => $c->markerColor(),
                'lat' => $c->latitude,
                'lng' => $c->longitude,
            ]);

        return Inertia::render('Complaints/Index', [
            'complaints' => $complaints,
            'markers' => $markers,
            'districts' => District::orderBy('name')->get(['id', 'name', 'name_ml']),
            'categories' => Category::all(['id', 'name', 'name_ml', 'icon', 'color']),
            'filters' => $request->only(['district_id', 'category_id', 'status', 'search']),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Complaints/Create', [
            'categories' => Category::all(['id', 'name', 'name_ml', 'icon']),
            'districts' => District::orderBy('name')->get(['id', 'name', 'name_ml']),
            'representatives' => Representative::with(['user:id,name', 'constituency:id,name,type'])->where('is_active', true)->get(),
        ]);
    }

    public function store(StoreComplaintRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('complaints', 'public');
        }

        if ($request->user()) {
            $data['user_id'] = $request->user()->id;
            unset($data['submitter_name'], $data['submitter_phone']);
        } else {
            $data['user_id'] = null;
        }

        $complaint = Complaint::create($data);

        return redirect(route('complaints.show', $complaint))->with('success', 'Street light report submitted successfully!');
    }

    public function show(Complaint $complaint): Response
    {
        $complaint->increment('views_count');

        $complaint->load([
            'user:id,name,avatar',
            'category:id,name,name_ml,icon,color',
            'district:id,name,name_ml',
            'representative.user:id,name,avatar',
            'representative.constituency:id,name,type',
            'replies.user:id,name,avatar,role',
        ]);

        $hasUpvoted = auth()->check()
            ? $complaint->upvotes()->where('user_id', auth()->id())->exists()
            : false;

        return Inertia::render('Complaints/Show', [
            'complaint' => $complaint,
            'hasUpvoted' => $hasUpvoted,
        ]);
    }

    public function update(UpdateComplaintRequest $request, Complaint $complaint): RedirectResponse
    {
        $complaint->update(['status' => $request->status]);

        return back()->with('success', 'Status updated.');
    }

    public function destroy(Complaint $complaint): RedirectResponse
    {
        $this->authorize('delete', $complaint);

        if ($complaint->photo) {
            Storage::disk('public')->delete($complaint->photo);
        }

        $complaint->delete();

        return redirect()->route('complaints.index')->with('success', 'Report deleted.');
    }
}
