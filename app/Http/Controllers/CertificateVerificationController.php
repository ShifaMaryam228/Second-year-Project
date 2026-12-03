<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use App\Models\VerificationLog;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CertificateVerificationController extends Controller
{
    public function __invoke(Request $request)
    {
        $validated = $request->validate([
            'certificate_code' => ['required', 'string', 'max:255'],
            'verification_method' => ['required', Rule::in(['MANUAL_ID', 'QR_CODE'])],
        ]);

        $code = trim($validated['certificate_code']);

        $certificate = Certificate::with(['institute', 'student'])
            ->where(function ($query) use ($code) {
                $query->where('certificate_code', $code)
                    ->orWhere('verification_token', $code);
            })
            ->first();

        $result = $certificate?->status ?? 'NOT_FOUND';

        VerificationLog::create([
            'certificate_id' => $certificate?->id,
            'searched_certificate_code' => $code,
            'verification_method' => $validated['verification_method'],
            'result' => $result,
            'verified_at' => now(),
        ]);

        return view('welcome', compact('certificate', 'code', 'result'));
    }
}
