<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Complaint;
use App\Models\District;
use App\Models\Representative;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AdminController extends Controller
{
    public function dashboard(): Response
    {
        return Inertia::render('Dashboard/Admin', [
            'stats' => [
                'total_users'           => User::count(),
                'total_complaints'      => Complaint::count(),
                'pending_complaints'    => Complaint::where('status', 'pending')->count(),
                'resolved_complaints'   => Complaint::where('status', 'resolved')->count(),
                'total_representatives' => Representative::count(),
            ],
            'recentComplaints' => Complaint::with(['user:id,name', 'category:id,name,icon,color', 'district:id,name'])
                ->latest()
                ->limit(10)
                ->get(),
            'categories'  => Category::withCount('complaints')->get(),
            'districts'   => District::withCount('complaints')->get(),
        ]);
    }

    public function complaints(Request $request): Response
    {
        $complaints = Complaint::with(['user:id,name', 'category:id,name,icon,color', 'district:id,name', 'representative.user:id,name'])
            ->when($request->status, fn ($q) => $q->where('status', $request->status))
            ->when($request->district_id, fn ($q) => $q->where('district_id', $request->district_id))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return Inertia::render('Dashboard/AdminComplaints', [
            'complaints' => $complaints,
            'districts'  => District::all(['id', 'name']),
            'filters'    => $request->only(['status', 'district_id']),
        ]);
    }

    public function users(Request $request): Response
    {
        $users = User::with('district:id,name')
            ->when($request->role, fn ($q) => $q->where('role', $request->role))
            ->when($request->search, fn ($q) => $q->where('name', 'like', "%{$request->search}%"))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return Inertia::render('Dashboard/AdminUsers', [
            'users'   => $users,
            'filters' => $request->only(['role', 'search']),
        ]);
    }
}
