<?php

namespace App\Controller;

use App\Entity\TrabajoPreventivo;
use App\Form\TrabajoPreventivoForm;
use App\Repository\TrabajoPreventivoRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/trabajos-preventivos')]
class TrabajoPreventivoController extends AbstractController
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly TrabajoPreventivoRepository $repository,
    ) {
    }

    #[Route('', name: 'trabajosPreventivos', methods: ['GET'])]
    public function index(Request $request): Response
    {
        $hoy = new \DateTime('today');
        $estado = (string) $request->query->get('estado', 'pendientes');

        $estadosValidos = ['pendientes', 'vencidos', 'proximos', 'realizados', 'todos'];

        if (!in_array($estado, $estadosValidos, true)) {
            $estado = 'pendientes';
        }

        $trabajos = match ($estado) {
            'vencidos' => $this->repository->findVencidos($hoy),
            'proximos' => $this->repository->findProximos(30, $hoy),
            'realizados' => $this->repository->findRealizados(),
            'todos' => $this->repository->findBy([], ['activo' => 'DESC', 'proximoAviso' => 'ASC']),
            default => $this->repository->findPendientes(),
        };

        return $this->render('trabajo_preventivo/index.html.twig', [
            'trabajos' => $trabajos,
            'estado' => $estado,
            'stats' => [
                'vencidos' => $this->repository->contarVencidos($hoy),
                'proximos' => $this->repository->contarProximos(30, $hoy),
                'pendientes' => $this->repository->contarPendientes(),
                'realizados' => $this->repository->contarRealizados(),
            ],
        ]);
    }

    #[Route('/nuevo', name: 'nuevoTrabajoPreventivo', methods: ['GET', 'POST'])]
    public function nuevo(Request $request): Response
    {
        $trabajo = new TrabajoPreventivo();
        $form = $this->createForm(TrabajoPreventivoForm::class, $trabajo);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            if (!$this->areaPerteneceAlCliente($trabajo)) {
                $this->addFlash('danger', 'El área seleccionada no pertenece al cliente. Volvé a seleccionarla.');
            } else {
                $trabajo->setCreado(new \DateTime());
                $trabajo->setActivo(true);
                $trabajo->actualizarProximoAviso();

                $this->entityManager->persist($trabajo);
                $this->entityManager->flush();

                $this->addFlash('success', sprintf(
                    'Trabajo preventivo guardado. El aviso se generará el %s.',
                    $trabajo->getProximoAviso()?->format('d/m/Y') ?? '—'
                ));

                return $this->redirectToRoute('trabajosPreventivos');
            }
        }

        return $this->render('trabajo_preventivo/formularioTrabajoPreventivo.html.twig', [
            'form' => $form->createView(),
            'trabajo' => $trabajo,
            'esEdicion' => false,
        ]);
    }

    #[Route('/{id}/editar', name: 'editarTrabajoPreventivo', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function editar(Request $request, int $id): Response
    {
        $trabajo = $this->repository->find($id);

        if (!$trabajo instanceof TrabajoPreventivo) {
            throw $this->createNotFoundException('Trabajo preventivo no encontrado.');
        }

        if (!$trabajo->isActivo()) {
            $this->addFlash('warning', 'Un trabajo ya realizado no se puede editar. Cargá uno nuevo para el próximo ciclo.');

            return $this->redirectToRoute('trabajosPreventivos', ['estado' => 'realizados']);
        }

        $form = $this->createForm(TrabajoPreventivoForm::class, $trabajo);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            if (!$this->areaPerteneceAlCliente($trabajo)) {
                $this->addFlash('danger', 'El área seleccionada no pertenece al cliente. Volvé a seleccionarla.');
            } else {
                $trabajo->actualizarProximoAviso();
                $this->entityManager->flush();

                $this->addFlash('success', sprintf(
                    'Trabajo preventivo actualizado. Próximo aviso: %s.',
                    $trabajo->getProximoAviso()?->format('d/m/Y') ?? '—'
                ));

                return $this->redirectToRoute('trabajosPreventivos');
            }
        }

        return $this->render('trabajo_preventivo/formularioTrabajoPreventivo.html.twig', [
            'form' => $form->createView(),
            'trabajo' => $trabajo,
            'esEdicion' => true,
        ]);
    }

    #[Route('/{id}/realizado', name: 'marcarTrabajoPreventivo', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function marcarRealizado(Request $request, int $id): Response
    {
        $trabajo = $this->repository->find($id);

        if (!$trabajo instanceof TrabajoPreventivo) {
            throw $this->createNotFoundException('Trabajo preventivo no encontrado.');
        }

        if (!$this->isCsrfTokenValid('marcar_trabajo_preventivo_' . $id, (string) $request->request->get('_token'))) {
            $this->addFlash('danger', 'Token de seguridad inválido. Volvé a intentarlo.');

            return $this->redirectToRoute('trabajosPreventivos');
        }

        if (!$trabajo->isActivo()) {
            $this->addFlash('warning', 'El trabajo preventivo ya estaba marcado como realizado.');

            return $this->redirectToRoute('trabajosPreventivos', ['estado' => 'realizados']);
        }

        $trabajo->setUltimoRealizado(new \DateTime('today'));
        $trabajo->setActivo(false);
        $this->entityManager->flush();

        $this->addFlash('success', 'Trabajo preventivo marcado como realizado. No volverá a generar avisos.');

        return $this->redirectToRoute('trabajosPreventivos');
    }

    #[Route('/{id}/eliminar', name: 'eliminarTrabajoPreventivo', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function eliminar(Request $request, int $id): Response
    {
        $trabajo = $this->repository->find($id);

        if (!$trabajo instanceof TrabajoPreventivo) {
            throw $this->createNotFoundException('Trabajo preventivo no encontrado.');
        }

        if (!$this->isCsrfTokenValid('eliminar_trabajo_preventivo_' . $id, (string) $request->request->get('_token'))) {
            $this->addFlash('danger', 'Token de seguridad inválido. Volvé a intentarlo.');

            return $this->redirectToRoute('trabajosPreventivos');
        }

        $this->entityManager->remove($trabajo);
        $this->entityManager->flush();

        $this->addFlash('success', 'Trabajo preventivo eliminado.');

        return $this->redirectToRoute('trabajosPreventivos', ['estado' => 'todos']);
    }

    private function areaPerteneceAlCliente(TrabajoPreventivo $trabajo): bool
    {
        $cliente = $trabajo->getCliente();
        $area = $trabajo->getSubdivision();

        if ($cliente === null || $area === null) {
            return false;
        }

        return $area->getCliente()?->getId() === $cliente->getId();
    }
}
