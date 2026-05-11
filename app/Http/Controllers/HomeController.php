<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\District;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    public function __invoke(): Response
    {
        $markers = Complaint::query()
            ->select(['id', 'title', 'status', 'latitude', 'longitude', 'category_id', 'district_id', 'verified_count', 'upvotes_count', 'created_at'])
            ->with(['category:id,name,icon,color'])
            ->where('is_public', true)
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->latest()
            ->limit(500)
            ->get()
            ->map(fn (Complaint $c) => [
                'id' => $c->id,
                'title' => $c->title,
                'status' => $c->status,
                'status_label' => $c->statusLabel(),
                'marker_color' => $c->markerColor(),
                'lat' => $c->latitude,
                'lng' => $c->longitude,
                'district_id' => $c->district_id,
                'category' => $c->category?->name,
                'category_icon' => $c->category?->icon,
                'verified_count' => $c->verified_count,
                'created_at' => $c->created_at->diffForHumans(),
            ]);

        return Inertia::render('Home', [
            'stats' => [
                'total' => Complaint::count(),
                'broken' => Complaint::where('status', 'pending')->count(),
                'under_repair' => Complaint::whereIn('status', ['acknowledged', 'in_progress'])->count(),
                'fixed' => Complaint::where('status', 'resolved')->count(),
                'districts' => District::count(),
            ],
            'recentReports' => Complaint::with(['category:id,name,icon,color', 'district:id,name,name_ml', 'user:id,name'])
                ->where('is_public', true)
                ->latest()
                ->limit(6)
                ->get(),
            'topReports' => Complaint::with(['category:id,name,icon,color', 'district:id,name,name_ml', 'user:id,name'])
                ->where('is_public', true)
                ->orderByDesc('verified_count')
                ->limit(6)
                ->get(),
            'districts' => District::orderBy('name')->get(['id', 'name', 'name_ml']),
            'markers' => $markers,
        ]);
    }
}
