<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use App\Entity\Usuario;
use App\Entity\Venta;
use App\Form\RegisterType;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;
use Symfony\Component\Security\Core\Exception\BadCredentialsException;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Serializer\Serializer;
use Symfony\Component\Serializer\Encoder\XmlEncoder;
use Symfony\Component\Serializer\Encoder\JsonEncoder;
use Symfony\Component\Serializer\Normalizer\ObjectNormalizer;
use Doctrine\ORM\EntityManagerInterface;

class HomeController extends AbstractController
{
    private EntityManagerInterface $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    #[Route('/home', name: 'home')]
    public function index(): Response
    {
        return $this->render('home/index.html.twig', [
            'stats' => $this->dashboardStats(),
        ]);
    }

    #[Route('/', name: 'homepage')]
    #[Route('/inicioSGI', name: 'inicioSGI')]
    public function login(AuthenticationUtils $autenticacion): Response
    {
        if ($this->getUser()) {
            return $this->render('home/index.html.twig', [
                'stats' => $this->dashboardStats(),
            ]);
        }

        return $this->render('home/login.html.twig', [
            'error' => $autenticacion->getLastAuthenticationError(),
            'ultimo_usuario' => $autenticacion->getLastUsername(),
        ]);
    }

    /**
     * Métricas básicas para el panel principal. Si la base no responde,
     * el dashboard se muestra en cero en lugar de romper la página.
     */
    private function dashboardStats(): array
    {
        $stats = [
            'clientes' => 0,
            'usuarios' => 0,
            'trabajos' => 0,
            'horas' => 0.0,
            'gastosMes' => 0.0,
            'preventivosVencidos' => 0,
        ];

        try {
            $stats['clientes'] = (int) $this->entityManager
                ->createQuery('SELECT COUNT(c.id) FROM App\Entity\Cliente c')
                ->getSingleScalarResult();

            $stats['usuarios'] = (int) $this->entityManager
                ->createQuery('SELECT COUNT(u.id) FROM App\Entity\Usuario u')
                ->getSingleScalarResult();

            $stats['trabajos'] = (int) $this->entityManager
                ->createQuery('SELECT COUNT(d.id) FROM App\Entity\DetalleHora d')
                ->getSingleScalarResult();

            $stats['horas'] = (float) $this->entityManager
                ->createQuery('SELECT COALESCE(SUM(d.cantHoras), 0) FROM App\Entity\DetalleHora d')
                ->getSingleScalarResult();

            $inicioMes = new \DateTime('first day of this month 00:00:00');
            $inicioMesProximo = new \DateTime('first day of next month 00:00:00');

            $stats['gastosMes'] = (float) $this->entityManager
                ->createQuery('SELECT COALESCE(SUM(g.monto), 0) FROM App\Entity\Gasto g WHERE g.fechaGasto >= :inicio AND g.fechaGasto < :fin')
                ->setParameter('inicio', $inicioMes)
                ->setParameter('fin', $inicioMesProximo)
                ->getSingleScalarResult();

            $stats['preventivosVencidos'] = (int) $this->entityManager
                ->createQuery('SELECT COUNT(t.id) FROM App\Entity\TrabajoPreventivo t WHERE t.activo = true AND t.proximoAviso <= :hoy')
                ->setParameter('hoy', new \DateTime('today'))
                ->getSingleScalarResult();
        } catch (\Throwable) {
            // Dashboard tolerante a fallos de base de datos.
        }

        return $stats;
    }

    #[Route('/logout', name: 'logout')]
    public function logout(): void
    {
        throw new \LogicException('This route is intercepted by the logout key on your firewall.');
    }
}