<?php

namespace App\Http\Controllers;

use App\Models\IdCard;

class VerifyIdCardController extends Controller
{
    /** Pájina públiku — kualker ema scan QR ho telemóvel hare ida-ne'e (la'ós kiosk) */
    public function show(string $qrCode)
    {
        $card = IdCard::where('qr_code', $qrCode)->first();

        if (! $card) {
            return view('id-cards.verify', ['found' => false]);
        }

        $employee = $card->employee;

        return view('id-cards.verify', [
            'found'    => true,
            'valid'    => $card->status === 'ativu' && $employee->status === 'ativu' && $card->expires_at?->isFuture(),
            'card'     => $card,
            'employee' => $employee,
        ]);
    }
}
