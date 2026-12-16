<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreApplicationRequest;
use App\Http\Requests\UpdateApplicationRequest;
use App\Models\Application;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class ApplicationController extends Controller
{
    public function index(Request $request)
    {
        $query = Application::with([
            'student.user',
            'assessment',
        ]);

        if ($request->user()->role === 'student') {
            $query->whereHas('student', function ($q) use ($request) {
                $q->where('user_id', $request->user()->id);
            });
        }

        if ($request->filled('search')) {
            $search = $request->search;

            $query->whereHas('student', function ($q) use ($search) {
                $q->where('nis', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($user) use ($search) {
                        $user->where('name', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $applications = $query
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('applications.index', compact('applications'));
    }

    public function create()
{
    $student = auth()->user()->student;

    abort_if(!$student, 422, 'Profil siswa belum tersedia.');

    $activeApplication = $student->applications()
        ->whereIn('status', Application::ACTIVE_STATUSES)
        ->latest()
        ->first();

    if ($activeApplication) {
        return redirect()
            ->route('applications.show', $activeApplication)
            ->with(
                'warning',
                'Anda masih memiliki pengajuan yang sedang diproses.'
            );
    }

    return view('applications.create');
}

    public function store(StoreApplicationRequest $request)
{
    $student = $request->user()->student;

    abort_if(!$student, 422, 'Profil siswa belum tersedia.');

    $path = null;

    try {
        $application = DB::transaction(function () use (
            $request,
            $student,
            &$path
        ) {
            $student = Student::query()
                ->lockForUpdate()
                ->findOrFail($student->id);

            $hasActiveApplication = $student->applications()
                ->whereIn('status', Application::ACTIVE_STATUSES)
                ->exists();

            if ($hasActiveApplication) {
                throw ValidationException::withMessages([
                    'application' => 'Anda masih memiliki pengajuan aktif.',
                ]);
            }

            $path = $request->file('sktm')
                ->store('sktm', 'local');

            return $student->applications()->create([
                ...$request->safe()->except(['sktm']),
                'sktm_path' => $path,
                'status' => 'submitted',
            ]);
        });
    } catch (\Throwable $e) {
        if ($path) {
            Storage::disk('local')->delete($path);
        }

        throw $e;
    }

    return redirect()
        ->route('applications.show', $application)
        ->with(
            'success',
            'Pengajuan bantuan berhasil dikirim.'
        );
}

    public function show(Application $application)
    {
        $this->authorizeAccess($application);

        $application->load([
            'student.user',
            'assessment',
            'survey.assessor',
        ]);

        return view('applications.show', compact('application'));
    }

    public function document(Application $application)
    {
        $this->authorizeAccess($application);

        abort_unless(
            Storage::disk('local')->exists($application->sktm_path),
            404,
            'Dokumen tidak ditemukan.'
        );

        return Storage::disk('local')->download(
            $application->sktm_path
        );
    }

    private function authorizeAccess(Application $application): void
    {
        $user = auth()->user();

        if ($user->role === 'student') {
            abort_unless(
                $application->student->user_id === $user->id,
                403
            );
        } else {
            abort_unless(
                in_array($user->role, ['operator', 'assessor']),
                403
            );
        }
    }

    public function edit(Application $application)
{
    $this->authorizeAccess($application);

    abort_unless(
        auth()->user()->role === 'student',
        403
    );

    abort_unless(
        $application->status === 'revision',
        422,
        'Pengajuan tidak dapat diedit.'
    );

    return view(
        'applications.edit',
        compact('application')
    );
}

public function update(
    UpdateApplicationRequest $request,
    Application $application
) {
    $this->authorizeAccess($application);

    $newPath = null;
    $oldPath = null;

    try {
        DB::transaction(function () use (
            $request,
            $application,
            &$newPath,
            &$oldPath
        ) {
            $application = Application::query()
                ->lockForUpdate()
                ->findOrFail($application->id);

            abort_unless(
                $application->status === 'revision',
                422,
                'Pengajuan tidak dapat diedit.'
            );

            $data = $request->safe()->except(['sktm']);

            if ($request->hasFile('sktm')) {
                $oldPath = $application->sktm_path;

                $newPath = $request->file('sktm')
                    ->store('sktm', 'local');

                $data['sktm_path'] = $newPath;
            }

            $application->update([
                ...$data,
                'status' => 'submitted',
                'revision_note' => null,
            ]);
        });
    } catch (\Throwable $e) {
        if ($newPath) {
            Storage::disk('local')->delete($newPath);
        }

        throw $e;
    }

    if ($oldPath && $oldPath !== $newPath) {
        $stillUsed = Application::where(
            'sktm_path',
            $oldPath
        )->exists();

        if (!$stillUsed) {
            Storage::disk('local')->delete($oldPath);
        }
    }

    return redirect()
        ->route('applications.show', $application)
        ->with(
            'success',
            'Pengajuan berhasil diperbaiki dan dikirim ulang.'
        );
}
}