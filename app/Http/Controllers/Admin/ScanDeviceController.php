<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ScanDevice;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ScanDeviceController extends Controller
{
    public function index()
    {
        $devices = ScanDevice::withCount('attendanceLogs')->orderBy('device_code')->get();

        return view('admin.scan-devices.index', compact('devices'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'device_code' => 'required|string|max:50|unique:scan_devices,device_code',
            'location'    => 'required|string|max:150',
            'device_type' => 'required|in:qr_kiosk,fingerprint',
            'ip_address'  => 'nullable|ip',
        ]);

        ScanDevice::create([
            ...$validated,
            'api_key'   => Str::random(40),
            'is_active' => true,
        ]);

        return back()->with('status', 'Estasaun scan foun kria ona.');
    }

    public function toggle(ScanDevice $scanDevice)
    {
        $scanDevice->update(['is_active' => ! $scanDevice->is_active]);

        return back()->with('status', 'Estasaun ' . ($scanDevice->is_active ? 'ativa' : 'dizativa') . ' ona.');
    }

    /** Jera API key foun — se key antigu lakon/vaza (segurança) */
    public function regenerateKey(ScanDevice $scanDevice)
    {
        $scanDevice->update(['api_key' => Str::random(40)]);

        return back()->with('status', 'API Key foun jera ona ba "' . $scanDevice->device_code . '" — favor atualiza konfigurasaun kiosk/script.');
    }

    public function destroy(ScanDevice $scanDevice)
    {
        $scanDevice->delete();

        return back()->with('status', 'Estasaun hasai ona.');
    }
}
