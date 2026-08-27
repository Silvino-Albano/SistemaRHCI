<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Symfony\Component\Process\Process;

/**
 * Convert dokumentu Word/Excel (.doc/.docx/.xls/.xlsx) ba PDF, uza
 * LibreOffice headless (`soffice --headless --convert-to pdf`).
 *
 * ⚠️ REKISITU: LibreOffice tenke instaladu:
 *  - Windows (dev lokál): download husi libreoffice.org, installer normál
 *  - Linux (servidor produsaun): `sudo apt install libreoffice`
 *
 * Método `findSofficeBinary()` DETEKTA AUTOMÁTIKU fatin `soffice` iha
 * rua-rua SO — sein presiza configura PATH manuál.
 */
class DocumentConversionService
{
    protected ?string $sofficeBinary = null;

    /** Convert binário file ba PDF. Retorna null se falha/la disponivel. */
    public function convertToPdf(string $binaryContent, string $originalExtension): ?string
    {
        $extension = strtolower(ltrim($originalExtension, '.'));
        if (! in_array($extension, ['doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx'])) {
            return null;
        }

        $binary = $this->findSofficeBinary();
        if (! $binary) {
            Log::info('DocumentConversionService: soffice/LibreOffice la hetan iha sistema ida-ne\'e — convert skip.');

            return null;
        }

        $tempDir = sys_get_temp_dir() . '/doc_convert_' . uniqid('', true);
        if (! mkdir($tempDir, 0755, true) && ! is_dir($tempDir)) {
            Log::warning('DocumentConversionService: la konsege kria tempDir');

            return null;
        }

        $inputPath = $tempDir . '/input.' . $extension;
        file_put_contents($inputPath, $binaryContent);

        try {
            $process = new Process([
                $binary, '--headless', '--norestore',
                '--convert-to', 'pdf', '--outdir', $tempDir, $inputPath,
            ]);
            $process->setTimeout(90);
            $process->run();

            $outputPath = $tempDir . '/input.pdf';

            if (! $process->isSuccessful() || ! file_exists($outputPath)) {
                Log::warning('DocumentConversionService: convert falha', [
                    'binary'       => $binary,
                    'error_output' => $process->getErrorOutput(),
                    'output'       => $process->getOutput(),
                ]);

                return null;
            }

            return file_get_contents($outputPath);
        } catch (\Throwable $e) {
            Log::warning('DocumentConversionService: exception — ' . $e->getMessage());

            return null;
        } finally {
            $this->cleanup($tempDir);
        }
    }

    /**
     * Buka fatin `soffice` automátiku — verifika:
     * 1. `config('services.libreoffice.binary')` (override manuál, .env)
     * 2. Fatin standard Windows (Program Files)
     * 3. `soffice`/`soffice.exe` iha PATH sistema (Linux/Mac/Windows se ona
     *    adisiona ba PATH)
     */
    protected function findSofficeBinary(): ?string
    {
        if ($this->sofficeBinary !== null) {
            return $this->sofficeBinary ?: null;
        }

        // 1) Override manuál (.env: LIBREOFFICE_BINARY=C:\...\soffice.exe)
        $configured = config('services.libreoffice.binary');
        if ($configured && file_exists($configured)) {
            return $this->sofficeBinary = $configured;
        }

        // 2) Fatin standard Windows
        if (PHP_OS_FAMILY === 'Windows') {
            $windowsPaths = [
                'C:\\Program Files\\LibreOffice\\program\\soffice.exe',
                'C:\\Program Files (x86)\\LibreOffice\\program\\soffice.exe',
            ];
            foreach ($windowsPaths as $path) {
                if (file_exists($path)) {
                    return $this->sofficeBinary = $path;
                }
            }
        }

        // 3) Fatin standard macOS
        if (PHP_OS_FAMILY === 'Darwin') {
            $macPath = '/Applications/LibreOffice.app/Contents/MacOS/soffice';
            if (file_exists($macPath)) {
                return $this->sofficeBinary = $macPath;
            }
        }

        // 4) Buka iha PATH sistema (funciona ba Linux normalmente,
        // no Windows/Mac se user ona adisiona manuál ba PATH)
        $command = PHP_OS_FAMILY === 'Windows' ? 'where soffice' : 'which soffice';
        $found = trim((string) shell_exec($command . ' 2>' . (PHP_OS_FAMILY === 'Windows' ? 'NUL' : '/dev/null')));
        if ($found && file_exists(explode("\n", $found)[0])) {
            return $this->sofficeBinary = explode("\n", $found)[0];
        }

        $this->sofficeBinary = ''; // marka "la hetan", evita buka fila-fali kada chamada

        return null;
    }

    protected function cleanup(string $dir): void
    {
        foreach (glob("{$dir}/*") ?: [] as $file) {
            @unlink($file);
        }
        @rmdir($dir);
    }
}
