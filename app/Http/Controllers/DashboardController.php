<?php

namespace App\Http\Controllers;

use App\Models\Application;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $query = Application::query();

        if ($request->user()->role === 'student') {
            $query->whereHas('student', function ($q) use ($request) {
                $q->where('user_id', $request->user()->id);
            });
        }

        $statistics = [
            'total' => (clone $query)->count(),
            'submitted' => (clone $query)
                ->where('status', 'submitted')->count(),
            'recommended' => (clone $query)
                ->where('status', 'recommended')->count(),
            'under_review' => (clone $query)
                ->where('status', 'under_review')->count(),
            'approved' => (clone $query)
                ->where('status', 'approved')->count(),
            'rejected' => (clone $query)
                ->where('status', 'rejected')->count(),
        ];

        $applications = (clone $query)
            ->with(['student.user', 'assessment'])
            ->latest()
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'statistics',
            'applications'
        ));
    }
}