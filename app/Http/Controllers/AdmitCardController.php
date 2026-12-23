<?php

namespace App\Http\Controllers;

use App\Enums\RoleEnum;
use App\Models\Enrollment;
use App\Services\QrCodeGenerator;
use Spatie\LaravelPdf\Facades\Pdf;

class AdmitCardController extends Controller
{
    public function __invoke(Enrollment $enrollment)
    {
        $user = auth()->user();

        $isOwner = (int) $enrollment->user_id === (int) $user?->id;
        $isAdmin = in_array($user?->role, [RoleEnum::SuperAdmin, RoleEnum::Admin], true);

        abort_unless($isOwner || $isAdmin, 403);

        $enrollment->ensureRollNumber();
        $enrollment->load(['user.profile.district', 'exam', 'intake', 'site.division', 'type']);

        $qrCode = app(QrCodeGenerator::class)->dataUri($enrollment->roll_number);

        return Pdf::view('admit-cards.admit-card', [
            'enrollment' => $enrollment,
            'qrCode' => $qrCode,
        ])
            ->format('a4')
            ->name('admit-card-'.$enrollment->roll_number.'.pdf');
    }
}
