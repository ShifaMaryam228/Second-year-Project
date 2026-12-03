<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Certificate;
use App\Models\Student;
use App\Models\VerificationLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InstituteCertificateController extends Controller
{
    public function index(Request $request): View
    {
        $instituteId = $this->instituteId($request);
        $filters = $request->validate([
            'status' => ['nullable', Rule::in(['VALID', 'REVOKED'])],
            'search' => ['nullable', 'string', 'max:255'],
        ]);

        $certificates = Certificate::with('student:id,full_name,student_number')
            ->where('institute_id', $instituteId)
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->when($filters['search'] ?? null, function ($query, $search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('certificate_code', 'like', '%'.$search.'%')
                        ->orWhere('certificate_title', 'like', '%'.$search.'%')
                        ->orWhereHas('student', fn ($studentQuery) => $studentQuery->where('full_name', 'like', '%'.$search.'%'));
                });
            })
            ->latest('issue_date')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('institute.certificates.index', compact('certificates', 'filters'));
    }

    public function create(Request $request): View
    {
        $students = Student::where('institute_id', $this->instituteId($request))
            ->orderBy('full_name')
            ->get(['id', 'full_name', 'student_number', 'graduation_year']);

        return view('institute.certificates.create', compact('students'));
    }

    public function store(Request $request): RedirectResponse
    {
        $instituteId = $this->instituteId($request);
        $validated = $request->validate([
            'student_id' => ['required', 'integer', 'exists:students,id'],
            'certificate_title' => ['required', 'string', 'max:255'],
            'issue_date' => ['required', 'date', 'before_or_equal:today'],
        ]);

        $student = Student::where('institute_id', $instituteId)
            ->findOrFail($validated['student_id']);
        $certificateCode = 'EVN-'.now()->format('Y').'-'.Str::upper(Str::random(12));
        $verificationToken = Str::uuid()->toString();

        $certificate = DB::transaction(function () use ($student, $instituteId, $request, $validated, $certificateCode, $verificationToken): Certificate {
            $certificate = Certificate::create([
                'student_id' => $student->id,
                'institute_id' => $instituteId,
                'issued_by_user_id' => $request->user()->id,
                'certificate_code' => $certificateCode,
                'verification_token' => $verificationToken,
                'certificate_title' => $validated['certificate_title'],
                'graduation_year' => $student->graduation_year,
                'issue_date' => $validated['issue_date'],
                'status' => 'VALID',
                'source_type' => 'NEW',
            ]);

            AuditLog::create([
                'user_id' => $request->user()->id,
                'action' => 'CERTIFICATE_ISSUED',
                'entity_type' => Certificate::class,
                'entity_id' => $certificate->id,
                'details' => 'Certificate issued: '.$certificate->certificate_code.'.',
            ]);

            return $certificate;
        });

        return redirect()
            ->route('institute.certificates.index')
            ->with('success', 'Certificate issued successfully.')
            ->with('issued_certificate_code', $certificate->certificate_code);
    }

    public function revoke(Certificate $certificate, Request $request): RedirectResponse
    {
        $instituteId = $this->instituteId($request);
        $certificate = Certificate::where('institute_id', $instituteId)
            ->findOrFail($certificate->id);

        $revoked = DB::transaction(function () use ($certificate, $request): bool {
            $lockedCertificate = Certificate::whereKey($certificate->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedCertificate->status !== 'VALID') {
                return false;
            }

            $lockedCertificate->update([
                'status' => 'REVOKED',
                'revoked_at' => now(),
            ]);

            AuditLog::create([
                'user_id' => $request->user()->id,
                'action' => 'CERTIFICATE_REVOKED',
                'entity_type' => Certificate::class,
                'entity_id' => $lockedCertificate->id,
                'details' => 'Certificate revoked: '.$lockedCertificate->certificate_code.'.',
            ]);

            return true;
        });

        if (! $revoked) {
            return back()->with('error', 'This certificate has already been revoked.');
        }

        return back()->with('success', 'Certificate revoked.');
    }

    public function verifications(Request $request): View
    {
        $instituteId = $this->instituteId($request);
        $activity = VerificationLog::with('certificate.student')
            ->whereHas('certificate', fn ($query) => $query->where('institute_id', $instituteId))
            ->latest('verified_at')
            ->latest('id')
            ->paginate(15);

        return view('institute.verifications', compact('activity'));
    }

    private function instituteId(Request $request): int
    {
        $instituteId = $request->user()->institute_id;

        abort_if($instituteId === null, 403, 'This account is not linked to an institute.');

        return $instituteId;
    }
}
