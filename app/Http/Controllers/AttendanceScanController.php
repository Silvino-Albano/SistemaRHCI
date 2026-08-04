<?php

namespace App\Http\Controllers;

use App\Models\AttendanceLog;
use App\Models\IdCard;
use App\Models\ScanDevice;
use App\Services\AttendanceClassifierService;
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
     * total scan ohin ba funsionáriu ne'e, klasifika atrasu/sai sedu/oras
     * extra tuir horáriu ofisiál Conselho de Imprensa (haree
     * AttendanceClassifierService).
     */
    public function scan(Request $request, AttendanceClassifierService $classifier)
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

        $todayScans = AttendanceLog::where('employee_id', $employee->id)
            ->whereDate('scanned_at', $now->toDateString())
            ->count();

        $result = $classifier->classify($now, $todayScans);

        AttendanceLog::create([
            'employee_id'    => $employee->id,
            'id_card_id'     => $card->id,
            'device_id'      => $device->id,
            'scan_type'      => $result['scan_type'],
            'session_label'  => $result['session_label'],
            'is_late'        => $result['is_late'],
            'is_early_leave' => $result['is_early_leave'],
            'is_overtime'    => $result['is_overtime'],
            'scanned_at'     => $now,
        ]);

        return response()->json([
            'success'        => true,
            'employee'       => [
                'name'  => $employee->full_name,
                'code'  => $employee->employee_code,
                'photo' => $employee->hasPhoto() ? $employee->photoDataUri() : null,
            ],
            'scan_type'      => $result['scan_type'],
            'scan_label'     => $classifier->sessionLabelText($result['session_label']),
            'time'           => $now->format('H:i:s'),
            'is_late'        => $result['is_late'],
            'is_early_leave' => $result['is_early_leave'],
            'is_overtime'    => $result['is_overtime'],
        ]);
    }
}
