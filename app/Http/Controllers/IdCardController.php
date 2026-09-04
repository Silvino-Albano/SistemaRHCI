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

    /** Jera QR code foun (invalida token antigu — se card lakon/komprometidu) */
    public function regenerate(Request $request, Employee $employee)
    {
        abort_unless($this->canManage($employee), 403);

        IdCard::where('employee_id', $employee->id)->where('status', 'ativu')
            ->update(['status' => 'revogadu']);

        $this->ensureCard($employee);

        return back()->with('status', 'ID Card foun jera ona (QR antigu invalida).');
    }

    /**
     * Jera (dala ida deit, depois cache file) versaun logo BLUR + opasidade
     * baixu (~16%) ba watermark iha kotuk kartaun. DomPDF la suporta CSS
     * filter:blur(), entaun hau uza PHP GD atu "pre-processa" imajen
     * antes, retorna base64 data URI (garante DomPDF "le" sein depende
     * konfigurasaun servidor web).
     *
     * ⚠️ NOTA: ida-ne'e mak ÚNIKU versaun método ida-ne'e iha klase ida-ne'e
     * (versaun antigu ne'ebé duplika naran hasai — PHP la bele iha 2 método
     * ho naran hanesan iha 1 klase, kauza "Fatal error: Cannot redeclare").
     */
    protected function ensureWatermarkLogo(): string
    {
        $cachePath = storage_path('app/public/watermark-logo-blurred.png');

        if (! file_exists($cachePath)) {
            $source = public_path('images/logo-conselho.png');

            $image = imagecreatefrompng($source);
            $size = 500;

            $resized = imagecreatetruecolor($size, $size);
            imagealphablending($resized, false);
            imagesavealpha($resized, true);
            imagecopyresampled($resized, $image, 0, 0, 0, 0, $size, $size, imagesx($image), imagesy($image));

            for ($i = 0; $i < 12; $i++) {
                imagefilter($resized, IMG_FILTER_GAUSSIAN_BLUR);
            }

            $watermark = imagecreatetruecolor($size, $size);
            imagealphablending($watermark, false);
            imagesavealpha($watermark, true);
            $transparent = imagecolorallocatealpha($watermark, 0, 0, 0, 127);
            imagefill($watermark, 0, 0, $transparent);

            for ($x = 0; $x < $size; $x++) {
                for ($y = 0; $y < $size; $y++) {
                    $rgba = imagecolorat($resized, $x, $y);
                    $alpha = ($rgba >> 24) & 0x7F;
                    $newAlpha = min(127, $alpha + (int) ((127 - $alpha) * 0.84));
                    $color = imagecolorallocatealpha(
                        $watermark,
                        ($rgba >> 16) & 0xFF,
                        ($rgba >> 8) & 0xFF,
                        $rgba & 0xFF,
                        $newAlpha
                    );
                    imagesetpixel($watermark, $x, $y, $color);
                }
            }

            imagepng($watermark, $cachePath);
            imagedestroy($image);
            imagedestroy($resized);
            imagedestroy($watermark);
        }

        $data = base64_encode(file_get_contents($cachePath));

        return 'data:image/png;base64,' . $data;
    }

    public function pdf(Request $request, Employee $employee)
    {
        abort_unless($this->canManage($employee), 403);

        /*
        |--------------------------------------------------------------------------
        | CHECK FOTO & ASINATURA
        |--------------------------------------------------------------------------
        */
        if (! $employee->hasPhoto() || ! $employee->hasSignature()) {
            $missing = ! $employee->hasPhoto() && ! $employee->hasSignature()
                ? 'foto no asinatura'
                : (! $employee->hasPhoto() ? 'foto' : 'asinatura');

            return redirect(route('employees.show', $employee) . '?tab=foto-asinatura')
                ->with('error', 'La bele jera ID Card: funsionáriu "' . $employee->full_name . '" seidauk iha ' . $missing . '. Favor kompleta uluk iha tab "Foto & Asinatura".');
        }

        /*
        |--------------------------------------------------------------------------
        | GARANTE ID CARD
        |--------------------------------------------------------------------------
        */
        $card = $this->ensureCard($employee);

        /*
        |--------------------------------------------------------------------------
        | GENERATE QR CODE
        |--------------------------------------------------------------------------
        */
        $renderer = new ImageRenderer(new RendererStyle(220, 1), new SvgImageBackEnd());
        $writer = new Writer($renderer);
        $verifyUrl = route('id-cards.verify', $card->qr_code);
        $qrSvg = $writer->writeString($verifyUrl);
        $qrDataUri = 'data:image/svg+xml;base64,' . base64_encode($qrSvg);

        /*
        |--------------------------------------------------------------------------
        | GET PRESIDENT
        |--------------------------------------------------------------------------
        */
        $presidente = Employee::whereHas('role', fn ($q) => $q->where('code', 'presidente'))
            ->where('status', 'ativu')->first();

        /*
        |--------------------------------------------------------------------------
        | WATERMARK LOGO
        |--------------------------------------------------------------------------
        */
        $watermarkLogo = $this->ensureWatermarkLogo();

        /*
        |--------------------------------------------------------------------------
        | LOAD PDF VIEW
        |--------------------------------------------------------------------------
        */
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.id-card', [
            'employee'      => $employee,
            'card'          => $card,
            'qrSvg'         => $qrSvg,
            'qrDataUri'     => $qrDataUri,
            'watermarkLogo' => $watermarkLogo,
            'presidente'    => $presidente,
        ]);

        /*
        |--------------------------------------------------------------------------
        | CR80 PORTRAIT — 54mm x 85.6mm = 153.07pt x 242.65pt
        |--------------------------------------------------------------------------
        */
        $pdf->setPaper([0, 0, 153.07, 242.65]);

        /*
        |--------------------------------------------------------------------------
        | DOWNLOAD
        |--------------------------------------------------------------------------
        */
        return $pdf->download('id-card-' . $employee->employee_code . '.pdf');
    }
}