<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\Representative;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class RepresentativeController extends Controller
{
    public function index(): Response
    {
        $representatives = Representative::with([
            'user:id,name,avatar',
            'constituency:id,name,name_ml,type',
            'constituency.district:id,name,name_ml',
        ])
            ->where('is_active', true)
            ->withCount([
                'complaints',
                'complaints as pending_count'     => fn ($q) => $q->where('status', 'pending'),
                'complaints as acknowledged_count' => fn ($q) => $q->where('status', 'acknowledged'),
                'complaints as in_progress_count'  => fn ($q) => $q->where('status', 'in_progress'),
                'complaints as resolved_count'     => fn ($q) => $q->where('status', 'resolved'),
                'complaints as rejected_count'     => fn ($q) => $q->where('status', 'rejected'),
            ])
            ->get()
            ->map(function (Representative $rep) {
                $total = $rep->complaints_count;
                $rep->resolution_rate = $total > 0
                    ? (int) round($rep->resolved_count / $total * 100)
                    : 0;

                return $rep;
            })
            ->sortByDesc('resolution_rate')
            ->values();

        return Inertia::render('Representatives/Index', [
            'representatives' => $representatives,
        ]);
    }

    public function show(Representative $representative): Response
    {
        $representative->load([
            'user:id,name,avatar',
            'constituency:id,name,name_ml,type,number',
            'constituency.district:id,name,name_ml',
            'works',
        ]);

        $stats = [
            'total'       => $representative->complaints()->count(),
            'pending'     => $representative->complaints()->where('status', 'pending')->count(),
            'acknowledged' => $representative->complaints()->where('status', 'acknowledged')->count(),
            'in_progress'  => $representative->complaints()->where('status', 'in_progress')->count(),
            'resolved'     => $representative->complaints()->where('status', 'resolved')->count(),
            'rejected'     => $representative->complaints()->where('status', 'rejected')->count(),
        ];

        $stats['resolution_rate'] = $stats['total'] > 0
            ? (int) round($stats['resolved'] / $stats['total'] * 100)
            : 0;

        $recentComplaints = Complaint::with(['category:id,name,icon,color', 'user:id,name'])
            ->where('representative_id', $representative->id)
            ->where('is_public', true)
            ->latest()
            ->limit(6)
            ->get();

        return Inertia::render('Representatives/Show', [
            'representative'   => $representative,
            'stats'            => $stats,
            'recentComplaints' => $recentComplaints,
        ]);
    }
}
