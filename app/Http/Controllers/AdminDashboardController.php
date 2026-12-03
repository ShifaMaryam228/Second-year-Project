<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Certificate;
use App\Models\Institute;
use App\Models\User;
use App\Models\VerificationLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                'institutes' => Institute::count(),
                'pendingInstitutes' => Institute::where('status', 'PENDING')->count(),
                'users' => User::where('role', '!=', 'SYSTEM_ADMIN')->count(),
                'certificates' => Certificate::count(),
                'validCertificates' => Certificate::where('status', 'VALID')->count(),
                'verificationsToday' => VerificationLog::whereDate('verified_at', today())->count(),
            ],
            'pendingInstitutes' => Institute::where('status', 'PENDING')
                ->latest('submitted_at')
                ->limit(5)
                ->get(),
            'recentVerifications' => VerificationLog::with('certificate.institute')
                ->latest('verified_at')
                ->limit(6)
                ->get(),
        ]);
    }

    public function activity(Request $request): View
    {
        $filters = $request->validate([
            'result' => ['nullable', 'in:VALID,REVOKED,NOT_FOUND'],
            'method' => ['nullable', 'in:QR_CODE,MANUAL_ID'],
            'search' => ['nullable', 'string', 'max:255'],
        ]);

        $activity = VerificationLog::with('certificate.institute')
            ->when($filters['result'] ?? null, fn ($query, $result) => $query->where('result', $result))
            ->when($filters['method'] ?? null, fn ($query, $method) => $query->where('verification_method', $method))
            ->when($filters['search'] ?? null, function ($query, $search): void {
                $query->where('searched_certificate_code', 'like', '%'.$search.'%');
            })
            ->latest('verified_at')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.activity', compact('activity', 'filters'));
    }

    public function auditLogs(): View
    {
        $logs = AuditLog::with('user')
            ->latest()
            ->latest('id')
            ->paginate(15);

        return view('admin.audit-logs', compact('logs'));
    }

    public function reports(): View
    {
        return view('admin.reports', [
            'certificateTotals' => Certificate::query()
                ->select('status', DB::raw('COUNT(*) as total'))
                ->groupBy('status')
                ->pluck('total', 'status'),
            'instituteTotals' => Institute::query()
                ->select('status', DB::raw('COUNT(*) as total'))
                ->groupBy('status')
                ->pluck('total', 'status'),
            'verificationTotals' => VerificationLog::query()
                ->select('result', DB::raw('COUNT(*) as total'))
                ->groupBy('result')
                ->pluck('total', 'result'),
        ]);
    }

    public function exportCertificates(): StreamedResponse
    {
        return response()->streamDownload(function (): void {
            $output = fopen('php://output', 'w');

            if ($output === false) {
                throw new \RuntimeException('Unable to create the certificate report stream.');
            }

            $csvText = static function (?string $value): string {
                $value ??= '';

                if (preg_match('/^[\t\r ]*[=+\-@]/', $value) === 1) {
                    return "'".$value;
                }

                return $value;
            };

            fputcsv($output, ['Certificate ID', 'Title', 'Institute', 'Student', 'Graduation year', 'Issue date', 'Status']);

            Certificate::with(['institute:id,institute_name', 'student:id,full_name'])
                ->chunkById(250, function ($certificates) use ($output, $csvText): void {
                    foreach ($certificates as $certificate) {
                        fputcsv($output, [
                            $csvText($certificate->certificate_code),
                            $csvText($certificate->certificate_title),
                            $csvText($certificate->institute->institute_name),
                            $csvText($certificate->student->full_name),
                            $certificate->graduation_year,
                            $csvText($certificate->issue_date->toDateString()),
                            $csvText($certificate->status),
                        ]);
                    }
                });

            fclose($output);
        }, 'certificates-report.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
