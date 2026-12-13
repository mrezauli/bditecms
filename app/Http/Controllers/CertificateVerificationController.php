<?php

namespace App\Http\Controllers;

use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class CertificateVerificationController extends Controller
{
    public function __invoke(Request $request): View
    {
        $passerId = strtoupper(trim($request->string('passer_id')->toString()));

        $enrollment = null;
        $error = null;

        if ($passerId !== '') {
            $validator = Validator::make(
                ['passer_id' => $passerId],
                ['passer_id' => ['required', 'string', 'regex:'.Enrollment::PASSER_ID_PATTERN]],
                ['passer_id.regex' => __('The passer ID must be in the XXXX-XXXX format.')],
            );

            if ($validator->fails()) {
                $error = $validator->errors()->first('passer_id');
            } else {
                $enrollment = Enrollment::query()
                    ->with(['user.profile', 'exam', 'intake'])
                    ->where('passer_id', $passerId)
                    ->first();
            }
        }

        return view('certificate-verification', [
            'passerId' => $passerId,
            'enrollment' => $enrollment,
            'error' => $error,
            'hasSearched' => $passerId !== '' && $error === null,
        ]);
    }
}
