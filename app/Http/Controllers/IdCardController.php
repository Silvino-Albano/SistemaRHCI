<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\IdCard;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class IdCardController extends Controller
{
    protected function canManage(Employee $employee): bool
    {
        $user = auth()->user();

        return $employee->id === $user->employee_id || $user->isManagement() || $user->isFuncionarioExperiente();
    }

    /** Garante id_cards rejistu — kria se seidauk iha (método partilhadu iha IdCard model) */
    protected function ensureCard(Employee $employee): IdCard
    {
        return IdCard::ensureForEmployee($employee);
    }

    /**
     * Jera (dala ida deit, depois cache file) versaun logo BLUR+KLARU ba
     * watermark iha kotuk kartaun. dompdf la suporta CSS filter:blur(),
     * entaun hau uza PHP GD atu "pre-processa" imajen antes.
     */
    protected function ensureWatermarkLogo(): string
    {
        $cachedPath = public_path('images/logo-conselho-watermark.png');

        if (file_exists($cachedPath)) {
            return $cachedPath;
        }

        $source = public_path('images/logo-conselho.png');
        if (! file_exists($source) || ! function_exists('imagecreatefrompng')) {
            return $source; // fallback — GD la disponivel, uza logo normál
        }

        $img = @imagecreatefrompng($source);
        if (! $img) {
            return $source;
        }

        imagesavealpha($img, true);
        imagealphablending($img, true);

        // Blur (repete balu dala atu halo efeitu boot liu)
        for ($i = 0; $i < 6; $i++) {
            imagefilter($img, IMG_FILTER_GAUSSIAN_BLUR);
        }

        // "Fade" — kombina ho branku atu sai klaru/sottíl
        imagefilter($img, IMG_FILTER_COLORIZE, 220, 225, 235, 95);

        imagepng($img, $cachedPath);
        imagedestroy($img);

        return $cachedPath;
    }

    /** Jera QR code foun (invalida token antigu — se card lakon/komprometidu) */
    public function regenerate(Request $request, Employee $employee)
    {
        abort_unless($this->canManage($employee), 403);

        IdCard::where('employee_id', $employee->id)->where('status', 'ativu')
            ->update(['status' => 'revogadu']);

        $this->ensureCard($employee);

        return back()->with('status', 'ID Card foun jera ona (QR antigu invalida).');
    }

    public function pdf(Request $request, Employee $employee)
    {
        abort_unless($this->canManage($employee), 403);

        // Check-up dokumentu — la husik jera PDF se funsionáriu SEIDAUK iha
        // foto ka asinatura kompletu (mesmu se JS iha pájina listData/preview
        // ona bloka, ida-ne'e mak "seguransa dupla" server-side, evita
        // access direta liu URL).
        if (! $employee->hasPhoto() || ! $employee->hasSignature()) {
            $missing = ! $employee->hasPhoto() && ! $employee->hasSignature()
                ? 'foto no asinatura'
                : (! $employee->hasPhoto() ? 'foto' : 'asinatura');

            return redirect(route('employees.show', $employee) . '?tab=foto-asinatura')
                ->with('error', 'La bele jera ID Card: funsionáriu "' . $employee->full_name . '" seidauk iha ' . $missing . '. Favor kompleta uluk iha tab "Foto & Asinatura".');
        }

        $card = $this->ensureCard($employee);

        $renderer = new ImageRenderer(new RendererStyle(220, 1), new SvgImageBackEnd());
        $writer = new Writer($renderer);
        $verifyUrl = route('id-cards.verify', $card->qr_code);
        $qrSvg = $writer->writeString($verifyUrl);
        $qrDataUri = 'data:image/svg+xml;base64,' . base64_encode($qrSvg);

        $presidente = Employee::whereHas('role', fn ($q) => $q->where('code', 'presidente'))
            ->where('status', 'ativu')->first();

        $watermarkLogo = $this->ensureWatermarkLogo();

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.id-card', [
            'employee'       => $employee,
            'card'           => $card,
            'qrSvg'          => $qrSvg,
            'watermarkLogo'  => $watermarkLogo,
            'qrDataUri'  => $qrDataUri,
            'presidente' => $presidente,
        ])->setPaper([0, 0, 242.65, 153.07]); // 85.6mm x 54mm iha points (CR80 LANDSCAPE — array eksplísitu ona landscape, la presiza orientasaun string adisionál)

        return $pdf->download('id-card-' . $employee->employee_code . '.pdf');
    }
}
