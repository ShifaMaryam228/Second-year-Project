<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Certificate;
use App\Models\Institute;
use App\Models\Student;
use App\Models\VerificationLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InstituteDashboardController extends Controller
{
    public function index(Request $request): View
    {
        $instituteId = $this->instituteId($request);

        return view('institute.dashboard', [
            'stats' => [
                'students' => Student::where('institute_id', $instituteId)->count(),
                'certificates' => Certificate::where('institute_id', $instituteId)->count(),
                'validCertificates' => Certificate::where('institute_id', $instituteId)->where('status', 'VALID')->count(),
                'verificationsToday' => VerificationLog::whereDate('verified_at', today())
                    ->whereHas('certificate', fn ($query) => $query->where('institute_id', $instituteId))
                    ->count(),
            ],
            'recentStudents' => Student::where('institute_id', $instituteId)
                ->latest('id')
                ->limit(5)
                ->get(),
            'recentCertificates' => Certificate::with('student:id,full_name')
                ->where('institute_id', $instituteId)
                ->latest('issue_date')
                ->limit(5)
                ->get(),
        ]);
    }

    public function editSettings(Request $request): View
    {
        return view('institute.settings', [
            'institute' => Institute::findOrFail($this->instituteId($request)),
        ]);
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $institute = Institute::findOrFail($this->instituteId($request));
        $validated = $request->validate([
            'institute_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('institutes')->ignore($institute->id)],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['required', 'string', 'max:2000'],
        ]);

        DB::transaction(function () use ($institute, $validated, $request): void {
            $institute->update($validated);

            AuditLog::create([
                'user_id' => $request->user()->id,
                'action' => 'INSTITUTE_SETTINGS_UPDATED',
                'entity_type' => Institute::class,
                'entity_id' => $institute->id,
                'details' => 'Institute contact information updated.',
            ]);
        });

        return back()->with('success', 'Institute details updated.');
    }

    private function instituteId(Request $request): int
    {
        $instituteId = $request->user()->institute_id;

        abort_if($instituteId === null, 403, 'This account is not linked to an institute.');

        return $instituteId;
    }
}
