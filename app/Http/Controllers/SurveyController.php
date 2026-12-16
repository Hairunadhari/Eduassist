<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Http\Requests\StoreSurveyRequest;
use Illuminate\Support\Facades\DB;

class SurveyController extends Controller
{
    public function index()
    {
        $applications = Application::with([
            'student.user',
            'assessment',
        ])
            ->where('status', 'recommended')
            ->latest()
            ->paginate(15);

        return view('surveys.index', compact('applications'));
    }

    public function create(Application $application)
    {
        abort_unless(
            $application->status === 'recommended',
            422
        );

        $application->load(['student.user', 'assessment']);

        return view('surveys.create', compact('application'));
    }

    public function store(
        StoreSurveyRequest $request,
        Application $application
    ) {
        DB::transaction(function () use ($request, $application) {
            $application = Application::query()
                ->lockForUpdate()
                ->findOrFail($application->id);

            abort_unless(
                $application->status === 'recommended',
                422,
                'Pengajuan tidak dapat diproses.'
            );

            $application->survey()->create([
                ...$request->validated(),
                'assessor_id' => $request->user()->id,
            ]);

            $application->update([
                'status' => $request->decision,
            ]);
        });

        return redirect()
            ->route('applications.show', $application)
            ->with('success', 'Hasil survei berhasil disimpan.');
    }
}