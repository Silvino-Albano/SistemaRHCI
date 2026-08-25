<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class BlockedIpController extends Controller
{
    public function index()
    {
        $index = Cache::get('security:blocked_ips_index', []);
        $blocked = [];

        foreach ($index as $ip => $expiresAt) {
            $detail = Cache::get("security:blocked_ip:{$ip}");
            if ($detail) { // sei aktivu (TTL seidauk expira)
                $blocked[] = [
                    'ip'         => $ip,
                    'blocked_at' => $detail['blocked_at'] ?? '—',
                    'requests'   => $detail['request_count'] ?? '—',
                    'path'       => $detail['path'] ?? '—',
                    'user_agent' => $detail['user_agent'] ?? '—',
                    'expires_at' => $expiresAt,
                ];
            }
        }

        return view('admin.blocked-ips.index', compact('blocked'));
    }

    public function unblock(Request $request, string $ip)
    {
        Cache::forget("security:blocked_ip:{$ip}");

        $index = Cache::get('security:blocked_ips_index', []);
        unset($index[$ip]);
        Cache::put('security:blocked_ips_index', $index, now()->addDays(30));

        return back()->with('status', "IP {$ip} hasai husi lista bloke ona.");
    }
}
