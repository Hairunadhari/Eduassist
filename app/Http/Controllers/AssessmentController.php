<?php

namespace App\Http\Controllers;

use App\Models\Assessment;
use App\Models\Application;
use Illuminate\Http\Request;

class AssessmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Assessment::with([
            'application.student.user',
        ]);

        if ($request->filled('recommendation')) {
            $query->where(
                'recommendation',
                $request->recommendation
            );
        }

        $assessments = $query
            ->orderByDesc('total_score')
            ->orderBy('id')
            ->paginate(15)
            ->withQueryString();

        return view('assessments.index', compact('assessments'));
    }

    public function recommend(Application $application)
    {
        $updated = Application::where('id', $application->id)
            ->where('status', 'under_review')
            ->update(['status' => 'recommended']);

        abort_unless($updated, 422);

        return back()->with(
            'success',
            'Asesor merekomendasikan pengajuan untuk survei.'
        );
    }
}