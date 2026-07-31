<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class PublicDashboardController extends Controller
{
    public function index(Request $request)
    {
        // Cache 10 minutu — pájina PÚBLIKU, tráfegu bele boot (kompartilha
        // sosiál/imprensa), dadus HR la muda dala-dala, entaun la presiza
        // re-query database kada visita ida-ida.
        $data = Cache::remember('public-dashboard-data', now()->addMinutes(10), function () {
            $overview = DB::table('v_public_overview')->first();

            $porDiresaun = DB::table('v_public_by_direcao')->orderByDesc('total')->get();
            $porGrau = DB::table('v_public_by_grade')->orderBy('grade_code')->get();
            $porTipuEmprego = DB::table('v_public_by_employment_type')->get();
            $porJenero = DB::table('v_public_by_gender')->get();
            $porIdade = DB::table('v_public_by_age_range')->get();
            $porHabilitasaun = DB::table('v_public_by_education')->get();
            $porTempuServisu = DB::table('v_public_years_of_service')->get();
            $porKresimentu = DB::table('v_public_headcount_growth')->orderBy('year')->get();

            $totalEmployees = $overview->total_employees ?? 0;
            $attendanceRate = $totalEmployees ? round(($overview->present_today ?? 0) / $totalEmployees * 100) : 0;
            $activityRate = $totalEmployees ? round(($overview->activity_logged_today ?? 0) / $totalEmployees * 100) : 0;

            return [
                'overview'         => $overview,
                'totalEmployees'   => $totalEmployees,
                'attendanceRate'   => $attendanceRate,
                'activityRate'     => $activityRate,
                'porDiresaun'      => $porDiresaun,
                'porGrau'          => $porGrau,
                'porTipuEmprego'   => $porTipuEmprego,
                'porJenero'        => $porJenero,
                'porIdade'         => $porIdade,
                'porHabilitasaun'  => $porHabilitasaun,
                'porTempuServisu'  => $porTempuServisu,
                'porKresimentu'    => $porKresimentu,
                'geradaAs'         => now()->format('d/m/Y H:i'),
            ];
        });

        return view('public.dashboard', $data);
    }
}
