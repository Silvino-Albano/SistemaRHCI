<?php

namespace App\Http\Controllers;

use App\Models\AttendanceLog;
use App\Models\IdCard;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $date = $request->date ?? today()->toDateString();

        $query = AttendanceLog::with('employee')
            ->whereDate('scanned_at', $date);

        // Funsionáriu komún só haree rekordu sira-nia rasik.
        // Xefe/Diretór/Prezidente/Konsellu/Admin haree rekordu hotu-hotu.
        if ($user->isFuncionario()) {
            $query->where('employee_id', $user->employee_id);
        }

        $attendances = $query->orderByDesc('scanned_at')->paginate(20);

        return view('attendance.index', compact('attendances', 'date'));
    }

    /**
     * Check-in/check-out manuál (bainhira seidauk iha scanner físiku).
     * Iha produsaun, rekordu ida-ne'e normalmente kria husi ekipamentu
     * scan_devices liu husi API separadu — método ida-ne'e mak fallback.
     */
    public function checkIn(Request $request)
    {
        $employee = $request->user()->employee;

        $idCard = IdCard::where('employee_id', $employee->id)
            ->where('status', 'ativu')
            ->first();

        AttendanceLog::create([
            'employee_id' => $employee->id,
            'id_card_id'  => $idCard?->id,
            'scan_type'   => 'tama',
            'scanned_at'  => now(),
        ]);

        return back()->with('status', 'Check-in rejistu ho susesu.');
    }

    public function checkOut(Request $request)
    {
        $employee = $request->user()->employee;

        $idCard = IdCard::where('employee_id', $employee->id)
            ->where('status', 'ativu')
            ->first();

        AttendanceLog::create([
            'employee_id' => $employee->id,
            'id_card_id'  => $idCard?->id,
            'scan_type'   => 'sai',
            'scanned_at'  => now(),
        ]);

        return back()->with('status', 'Check-out rejistu ho susesu.');
    }
}
