<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Assessment;
use App\Services\AssessmentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VerificationController extends Controller
{
    public function verify(
        Application $application,
        AssessmentService $service
    ) {
        abort_unless(auth()->user()->role === 'operator', 403);

        DB::transaction(function () use ($application, $service) {
            $application = Application::query()
                ->lockForUpdate()
                ->findOrFail($application->id);

            abort_unless(
                $application->status === 'submitted',
                422,
                'Pengajuan sudah diproses atau belum siap.'
            );

            $result = $service->calculate($application);

            Assessment::updateOrCreate(
                ['application_id' => $application->id],
                [
                    ...$result,
                    'assessed_at' => now(),
                ]
            );

            $application->update([
                'status' => $result['recommendation'],
            ]);
        });

        return back()->with(
            'success',
            'Verifikasi dan penilaian berhasil dilakukan.'
        );
    }

    public function revision(
    Request $request,
    Application $application
) {
    $validated = $request->validate([
        'revision_note' => 'required|string|min:5|max:1000',
    ]);

    $updated = Application::where('id', $application->id)
        ->where('status', 'submitted')
        ->update([
            'status' => 'revision',
            'revision_note' => $validated['revision_note'],
        ]);

    abort_unless(
        $updated,
        422,
        'Pengajuan sudah diproses.'
    );

    return back()->with(
        'success',
        'Catatan perbaikan berhasil dikirim kepada siswa.'
    );
}
}
