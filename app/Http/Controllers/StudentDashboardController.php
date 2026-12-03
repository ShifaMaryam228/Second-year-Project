<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Certificate;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class StudentDashboardController extends Controller
{
    public function index(Request $request): View
    {
        $profiles = $request->user()->studentProfile()
            ->with(['institute:id,institute_name', 'certificates'])
            ->get();

        return view('student.dashboard', [
            'profiles' => $profiles,
            'certificateCount' => Certificate::whereIn(
                'student_id',
                $request->user()->studentProfile()->select('id')
            )->count(),
            'validCertificateCount' => Certificate::whereIn(
                'student_id',
                $request->user()->studentProfile()->select('id')
            )->where('status', 'VALID')->count(),
            'recentCertificates' => Certificate::with('student:id,full_name')
                ->whereIn('student_id', $request->user()->studentProfile()->select('id'))
                ->latest('issue_date')
                ->limit(5)
                ->get(),
        ]);
    }

    public function claim(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'claim_code' => ['required', 'string', 'max:100'],
        ]);

        $claimCodeHash = hash('sha256', trim($validated['claim_code']));
        $user = $request->user();

        DB::transaction(function () use ($claimCodeHash, $user): void {
            $lockedUser = User::whereKey($user->id)->lockForUpdate()->firstOrFail();
            $student = Student::where('claim_token', $claimCodeHash)
                ->lockForUpdate()
                ->first();

            if ($student === null
                || $student->user_id !== null
                || $student->email === null
                || mb_strtolower(trim($student->email)) !== mb_strtolower(trim($lockedUser->email))) {
                throw ValidationException::withMessages([
                    'claim_code' => 'The claim code is invalid, already used, or does not match your account email.',
                ]);
            }

            $student->update([
                'user_id' => $lockedUser->id,
                'claim_token' => null,
            ]);

            AuditLog::create([
                'user_id' => $lockedUser->id,
                'action' => 'STUDENT_RECORD_CLAIMED',
                'entity_type' => Student::class,
                'entity_id' => $student->id,
                'details' => 'Student record claimed using a one-time code.',
            ]);
        });

        return redirect()->route('student.dashboard')->with('success', 'Your student record has been linked to your account.');
    }

    public function certificates(Request $request): View
    {
        $certificates = Certificate::with('student:id,full_name,student_number')
            ->whereIn('student_id', $request->user()->studentProfile()->select('id'))
            ->latest('issue_date')
            ->paginate(15);

        return view('student.certificates', compact('certificates'));
    }

    public function showCertificate(Certificate $certificate, Request $request): View
    {
        $certificate = Certificate::with(['student:id,full_name,student_number', 'institute:id,institute_name'])
            ->whereIn('student_id', $request->user()->studentProfile()->select('id'))
            ->findOrFail($certificate->id);

        return view('student.certificate', compact('certificate'));
    }

    public function editProfile(): View
    {
        return view('student.profile');
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = $request->user();
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        DB::transaction(function () use ($validated, $user): void {
            $user->name = $validated['name'];

            if (! empty($validated['password'])) {
                $user->password = Hash::make($validated['password']);
            }

            $user->save();

            AuditLog::create([
                'user_id' => $user->id,
                'action' => 'STUDENT_PROFILE_UPDATED',
                'entity_type' => User::class,
                'entity_id' => $user->id,
                'details' => 'Student account profile updated.',
            ]);
        });

        return back()->with('success', 'Profile settings updated.');
    }
}
