<?php

namespace App\Twig;

use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

/**
 * Expone la fecha de modificación de un asset público para invalidar caché.
 */
class AssetVersionExtension extends AbstractExtension
{
    public function __construct(private readonly string $projectDir)
    {
    }

    public function getFunctions(): array
    {
        return [
            new TwigFunction('asset_version', [$this, 'version']),
            new TwigFunction('public_asset_data_uri', [$this, 'dataUri']),
        ];
    }

    public function version(string $path): string
    {
        $file = $this->projectDir . '/public/' . ltrim($path, '/');

        return is_file($file) ? (string) filemtime($file) : '1';
    }

    /**
     * Devuelve un asset público embebido como data URI (útil para Dompdf,
     * que no puede leer rutas relativas fuera de su chroot).
     */
    public function dataUri(string $path): string
    {
        $file = $this->projectDir . '/public/' . ltrim($path, '/');

        if (!is_file($file)) {
            return '';
        }

        $mime = mime_content_type($file) ?: 'application/octet-stream';

        return 'data:' . $mime . ';base64,' . base64_encode((string) file_get_contents($file));
    }
}
