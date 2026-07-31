<?php

namespace App\Http\Controllers;

use App\Models\AttendanceLog;
use App\Models\IdCard;
use App\Models\ScanDevice;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AttendanceScanController extends Controller
{
    /**
     * Pájina "kiosk" — hatudu iha tablet/computador besik odamatan.
     * LA presiza login individuál (uza device_key ba identifika estasaun).
     */
    public function station(Request $request)
    {
        $device = ScanDevice::where('api_key', $request->device_key)->where('is_active', true)->first();

        if (! $device) {
            abort(404, 'Estasaun scan la konfigura ka la ativu. Favor konfirma device_key.');
        }

        return view('attendance.scan-station', compact('device'));
    }

    /**
     * API — simu QR code (husi scanner USB HID, ne'ebé "hakerek" hanesan
     * keyboard) no rejista prezensa. Alterna tama/sai automátiku tuir
     * total scan ohin ba funsionáriu ne'e.
     */
    public function scan(Request $request)
    {
        $request->validate([
            'qr_code'   => 'required|string',
            'device_key'=> 'required|string',
        ]);

        $device = ScanDevice::where('api_key', $request->device_key)->where('is_active', true)->first();
        abort_unless($device, 403, 'Estasaun la valida.');

        // QR agora liga ba URL verifikasaun (ex: https://.../verify/TOKEN) —
        // ekstrai mesak TOKEN (rohan URL) atu la'ós URL kompletu
        $scanned = trim($request->qr_code);
        $qrToken = str_contains($scanned, '/') ? basename(parse_url($scanned, PHP_URL_PATH) ?? $scanned) : $scanned;

        $card = IdCard::where('qr_code', $qrToken)->where('status', 'ativu')->first();

        if (! $card) {
            return response()->json(['success' => false, 'message' => 'QR code la reconhesidu ka kartaun inativu.'], 404);
        }

        $employee = $card->employee;

        if ($employee->status !== 'ativu') {
            return response()->json(['success' => false, 'message' => 'Funsionáriu ida-ne\'e la ativu.'], 403);
        }

        $now = Carbon::now();

        // Konta total scan ohin ba funsionáriu ne'e → determina tama/sai
        // (0,2,4.. = tama; 1,3.. = sai) — ida-ne'e suporta natural 4 scan
        // kada loron (tama dader, sai meiodia, tama tarde, sai loron)
        $todayScans = AttendanceLog::where('employee_id', $employee->id)
            ->whereDate('scanned_at', $now->toDateString())
            ->count();

        $scanType = $todayScans % 2 === 0 ? 'tama' : 'sai';

        AttendanceLog::create([
            'employee_id' => $employee->id,
            'id_card_id'  => $card->id,
            'device_id'   => $device->id,
            'scan_type'   => $scanType,
            'scanned_at'  => $now,
        ]);

        // Verifika atrasu (mesak ba scan "tama" primeiru ohin — dader)
        $isLate = false;
        if ($scanType === 'tama' && $todayScans === 0) {
            $morningStart = $now->copy()->setTimeFromTimeString(config('attendance.morning_start'))
                ->addMinutes(config('attendance.late_grace_minutes'));
            $isLate = $now->gt($morningStart);
        }

        return response()->json([
            'success'    => true,
            'employee'   => [
                'name'  => $employee->full_name,
                'code'  => $employee->employee_code,
                'photo' => $employee->hasPhoto() ? $employee->photoDataUri() : null,
            ],
            'scan_type'  => $scanType,
            'scan_label' => $this->scanLabel($scanType, $todayScans),
            'time'       => $now->format('H:i:s'),
            'is_late'    => $isLate,
        ]);
    }

    protected function scanLabel(string $scanType, int $previousScansToday): string
    {
        return match (true) {
            $scanType === 'tama' && $previousScansToday === 0 => 'Tama Dader',
            $scanType === 'sai'  && $previousScansToday === 1 => 'Sai Meiodia',
            $scanType === 'tama' && $previousScansToday === 2 => 'Tama Tarde',
            $scanType === 'sai'  && $previousScansToday === 3 => 'Sai Loron',
            default => ucfirst($scanType) . ' (#' . ($previousScansToday + 1) . ')',
        };
    }
}
