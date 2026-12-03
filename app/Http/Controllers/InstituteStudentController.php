<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InstituteStudentController extends Controller
{
    public function index(Request $request): View
    {
        $instituteId = $this->instituteId($request);
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
        ]);

        $students = Student::withCount('certificates')
            ->where('institute_id', $instituteId)
            ->when($filters['search'] ?? null, function ($query, $search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('full_name', 'like', '%'.$search.'%')
                        ->orWhere('student_number', 'like', '%'.$search.'%')
                        ->orWhere('email', 'like', '%'.$search.'%');
                });
            })
            ->orderBy('full_name')
            ->orderBy('id')
            ->paginate(15)
            ->withQueryString();

        return view('institute.students.index', compact('students', 'filters'));
    }

    public function store(Request $request): RedirectResponse
    {
        $instituteId = $this->instituteId($request);
        $validated = $request->validate([
            'student_number' => ['required', 'string', 'max:255', Rule::unique('students')->where('institute_id', $instituteId)],
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('students')->where('institute_id', $instituteId)],
            'course' => ['required', 'string', 'max:255'],
            'graduation_year' => ['required', 'integer', 'min:1901', 'max:'.now()->year],
        ]);

        $claimCode = Str::random(48);

        DB::transaction(function () use ($validated, $instituteId, $claimCode, $request): void {
            $student = Student::create([
                ...$validated,
                'institute_id' => $instituteId,
                'claim_token' => hash('sha256', $claimCode),
            ]);

            AuditLog::create([
                'user_id' => $request->user()->id,
                'action' => 'STUDENT_CREATED',
                'entity_type' => Student::class,
                'entity_id' => $student->id,
                'details' => 'Student record created for '.$student->student_number.'.',
            ]);
        });

        return redirect()
            ->route('institute.students.index')
            ->with('success', 'Student added. Share the claim code with the matching student account.')
            ->with('claim_code', $claimCode);
    }

    public function edit(Student $student, Request $request): View
    {
        return view('institute.students.edit', [
            'student' => $this->ownedStudent($student, $request),
        ]);
    }

    public function update(Student $student, Request $request): RedirectResponse
    {
        $student = $this->ownedStudent($student, $request);
        $validated = $request->validate([
            'student_number' => [
                'required',
                'string',
                'max:255',
                Rule::unique('students')->where('institute_id', $student->institute_id)->ignore($student->id),
            ],
            'full_name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('students')->where('institute_id', $student->institute_id)->ignore($student->id),
            ],
            'course' => ['required', 'string', 'max:255'],
            'graduation_year' => ['required', 'integer', 'min:1901', 'max:'.now()->year],
        ]);

        DB::transaction(function () use ($student, $validated, $request): void {
            $student->update($validated);

            AuditLog::create([
                'user_id' => $request->user()->id,
                'action' => 'STUDENT_UPDATED',
                'entity_type' => Student::class,
                'entity_id' => $student->id,
                'details' => 'Student record updated for '.$student->student_number.'.',
            ]);
        });

        return redirect()->route('institute.students.index')->with('success', 'Student record updated.');
    }

    public function issueClaimCode(Student $student, Request $request): RedirectResponse
    {
        $student = $this->ownedStudent($student, $request);

        $claimCode = Str::random(48);

        $issued = DB::transaction(function () use ($student, $claimCode, $request): bool {
            $lockedStudent = Student::where('institute_id', $student->institute_id)
                ->whereKey($student->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedStudent->user_id !== null) {
                return false;
            }

            $lockedStudent->update(['claim_token' => hash('sha256', $claimCode)]);

            AuditLog::create([
                'user_id' => $request->user()->id,
                'action' => 'STUDENT_CLAIM_CODE_ISSUED',
                'entity_type' => Student::class,
                'entity_id' => $lockedStudent->id,
                'details' => 'One-time claim code issued for '.$lockedStudent->student_number.'.',
            ]);

            return true;
        });

        if (! $issued) {
            return back()->with('error', 'This student record has already been claimed.');
        }

        return back()
            ->with('success', 'A new claim code has been issued. Any previous code is no longer valid.')
            ->with('claim_code', $claimCode);
    }

    private function ownedStudent(Student $student, Request $request): Student
    {
        return Student::where('institute_id', $this->instituteId($request))
            ->findOrFail($student->id);
    }

    private function instituteId(Request $request): int
    {
        $instituteId = $request->user()->institute_id;

        abort_if($instituteId === null, 403, 'This account is not linked to an institute.');

        return $instituteId;
    }
}
