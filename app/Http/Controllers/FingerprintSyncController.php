<?php

namespace App\Http\Controllers;

use App\Models\AttendanceLog;
use App\Models\Employee;
use App\Models\ScanDevice;
use Carbon\Carbon;
use Illuminate\Http\Request;

class FingerprintSyncController extends Controller
{
    /**
     * Simu batch rejistu prezensa husi script "fingerprint_sync.py" (ponte
     * remotu — halo iha kualker computador iha rede hanesan, la presiza
     * hela iha compudador ne'ebé konekta diretu ba dispositivu).
     */
    public function sync(Request $request)
    {
        $request->validate([
            'device_key' => 'required|string',
            'records'    => 'required|array',
            'records.*.fingerprint_id' => 'required|string',
            'records.*.timestamp'      => 'required|date',
        ]);

        $device = ScanDevice::where('api_key', $request->device_key)
            ->where('device_type', 'fingerprint')
            ->where('is_active', true)->first();

        abort_unless($device, 403, 'Estasaun fingerprint la valida ka la ativu.');

        $inserted = 0;
        $skippedNoMapping = [];
        $skippedDuplicate = 0;

        foreach ($request->records as $record) {
            $employee = Employee::where('fingerprint_id', $record['fingerprint_id'])->first();

            if (! $employee) {
                $skippedNoMapping[] = $record['fingerprint_id'];
                continue;
            }

            $scannedAt = Carbon::parse($record['timestamp']);

            // Evita duplikadu — se rejistu ho mesmu employee+ora ona iha
            $exists = AttendanceLog::where('employee_id', $employee->id)
                ->where('scanned_at', $scannedAt)
                ->exists();

            if ($exists) {
                $skippedDuplicate++;
                continue;
            }

            // Alterna tama/sai automátiku tuir total scan loron ne'e ba funsionáriu
            $todayScans = AttendanceLog::where('employee_id', $employee->id)
                ->whereDate('scanned_at', $scannedAt->toDateString())
                ->count();

            AttendanceLog::create([
                'employee_id' => $employee->id,
                'id_card_id'  => null, // fingerprint la uza ID card
                'device_id'   => $device->id,
                'scan_type'   => $todayScans % 2 === 0 ? 'tama' : 'sai',
                'scanned_at'  => $scannedAt,
            ]);

            $inserted++;
        }

        return response()->json([
            'success'            => true,
            'inserted'           => $inserted,
            'skipped_duplicate'  => $skippedDuplicate,
            'skipped_no_mapping' => array_unique($skippedNoMapping),
        ]);
    }
}
