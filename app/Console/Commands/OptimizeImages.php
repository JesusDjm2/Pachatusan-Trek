<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

/**
 * Genera versiones WebP responsivas de las imágenes indicadas.
 *
 * Por cada foto "nombre.jpg" crea, en la misma carpeta, "nombre-480.webp",
 * "nombre-800.webp", "nombre-1200.webp"... (nunca más grandes que el original).
 * El partial resources/views/partials/picture.blade.php las detecta solo y arma
 * el <picture> con srcset, así cada dispositivo descarga el tamaño que necesita.
 *
 * Ejemplos:
 *   php artisan images:optimize public/img/glamping/sauna-01.jpg
 *   php artisan images:optimize public/img/glamping/masajes
 *   php artisan images:optimize public/img/glamping --force
 */
class OptimizeImages extends Command
{
    protected $signature = 'images:optimize
        {paths* : Archivos o carpetas (relativos a la raíz del proyecto)}
        {--widths=480,800,1200 : Anchos a generar, separados por coma}
        {--quality=78 : Calidad WebP (0-100)}
        {--force : Regenerar aunque las versiones ya existan}';

    protected $description = 'Crea versiones WebP responsivas (480/800/1200 px) de JPG y PNG';

    public function handle(): int
    {
        if (!function_exists('imagewebp')) {
            $this->error('La extensión GD de PHP no tiene soporte WebP.');
            return self::FAILURE;
        }

        $widths = collect(explode(',', $this->option('widths')))
            ->map(fn ($w) => (int) trim($w))
            ->filter(fn ($w) => $w > 0)
            ->sort()
            ->values()
            ->all();
        $quality = max(0, min(100, (int) $this->option('quality')));

        $files = [];
        foreach ($this->argument('paths') as $path) {
            $full = base_path($path);
            if (is_dir($full)) {
                foreach (glob(rtrim($full, '/\\') . '/*.{jpg,jpeg,png,JPG,JPEG,PNG}', GLOB_BRACE) as $f) {
                    $files[] = $f;
                }
            } elseif (is_file($full)) {
                $files[] = $full;
            } else {
                $this->warn("No existe: {$path}");
            }
        }

        $created = 0;
        foreach (array_unique($files) as $file) {
            $created += $this->optimize($file, $widths, $quality);
        }

        $this->info("Listo: {$created} archivos WebP generados.");
        return self::SUCCESS;
    }

    private function optimize(string $file, array $widths, int $quality): int
    {
        $info = @getimagesize($file);
        if (!$info) {
            $this->warn('No es una imagen válida: ' . basename($file));
            return 0;
        }

        $src = $info[2] === IMAGETYPE_PNG ? imagecreatefrompng($file) : imagecreatefromjpeg($file);
        if (!$src) {
            $this->warn('No se pudo leer: ' . basename($file));
            return 0;
        }

        // Respetar la orientación EXIF de las fotos de celular.
        if ($info[2] === IMAGETYPE_JPEG && function_exists('exif_read_data')) {
            $orientation = (@exif_read_data($file)['Orientation'] ?? 1);
            $angle = [3 => 180, 6 => -90, 8 => 90][$orientation] ?? 0;
            if ($angle) {
                $src = imagerotate($src, $angle, 0);
            }
        }

        $origW = imagesx($src);
        $origH = imagesy($src);

        // Anchos menores al original, más el original (limitado al ancho máximo pedido).
        $targets = array_filter($widths, fn ($w) => $w < $origW);
        $targets[] = min($origW, max($widths));
        $targets = array_values(array_unique($targets));

        $base = preg_replace('/\.(jpe?g|png)$/i', '', $file);
        $count = 0;

        foreach ($targets as $w) {
            $out = "{$base}-{$w}.webp";
            if (is_file($out) && !$this->option('force')) {
                continue;
            }

            $h = (int) round($origH * $w / $origW);
            $dst = imagecreatetruecolor($w, $h);
            imagealphablending($dst, false);
            imagesavealpha($dst, true);
            imagecopyresampled($dst, $src, 0, 0, 0, 0, $w, $h, $origW, $origH);
            imagewebp($dst, $out, $quality);
            imagedestroy($dst);
            clearstatcache(true, $out);

            $this->line(sprintf('  %s  %s KB', basename($out), number_format(filesize($out) / 1024)));
            $count++;
        }

        imagedestroy($src);
        return $count;
    }
}
