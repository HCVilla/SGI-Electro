<?php

namespace App\Twig;

use App\Repository\TrabajoPreventivoRepository;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

/**
 * Expone el conteo de trabajos preventivos vencidos para el menú lateral.
 */
class TrabajoPreventivoExtension extends AbstractExtension
{
    public function __construct(private readonly TrabajoPreventivoRepository $repository)
    {
    }

    public function getFunctions(): array
    {
        return [
            new TwigFunction('preventivos_vencidos', [$this, 'contarVencidos']),
        ];
    }

    public function contarVencidos(): int
    {
        try {
            return $this->repository->contarVencidos();
        } catch (\Throwable) {
            // Si la tabla todavía no existe, el menú no debe romper la aplicación.
            return 0;
        }
    }
}
