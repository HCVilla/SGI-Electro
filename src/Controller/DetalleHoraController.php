<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;


use App\Entity\Direccion;
use App\Entity\Cliente;
use App\Entity\Telefono;
use App\Entity\Usuario;
use App\Entity\DetalleHora;
use App\Entity\SubdivisionCliente;


use App\Form\ClienteForm;
use App\Form\RegisterType;
use App\Form\DireccionForm;
use App\Form\SubdivisionForm;
use App\Form\DetalleHoraForm;

use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;
use Symfony\Component\Security\Core\Exception\BadCredentialsException;
use Symfony\Component\Security\Core\User\UserInterface;


use Symfony\Component\HttpKernel\Profiler\Profiler;

class DetalleHoraController extends AbstractController
{
    private EntityManagerInterface $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    #[Route('/detalle/hora', name: 'detalle_hora')]
    #[Route('/index', name: 'inicio')]
    public function index(): Response
    {
        return $this->redirectToRoute('trabajoCliente');
    }

    #[Route('/registroDetalleHoras', name: 'registroDetalleHoras')]
    public function registroDetalleHoras(Request $request, UserInterface $user): Response
    {


        $em = $this->entityManager;
        $cliente_repo = $this->entityManager->getRepository(Cliente::class);
        $usuario_repo = $this->entityManager->getRepository(Usuario::class);
        $subdivisiones_repo = $this->entityManager->getRepository(SubdivisionCliente::class);

        $unCliente = $cliente_repo->find($request->query->get("id"));
        $usuarios = $usuario_repo->findAll();
        //$subdivisionesCliente = $unCliente->getSubdivisiones();
        $subdivisionesCliente = $unCliente->getSubdivisiones();

//        foreach ($subdivisionesCliente as $sub):
//            dump($sub);
//        endforeach.
//
//        dump($unCliente);exit.



        if ($request->isMethod('POST')) {


            $data = $request->request->all();

//            dump($data); echo $data['detalle_hora_form_usuario'];exit;

            $unCliente = $cliente_repo->find($request->query->get("id"));
            $unUsuario = $usuario_repo->find($data['detalle_hora_form_usuario']);
            //dump($data['detalle_hora_form_subdivision']);exit;
            $detalleHora = new DetalleHora();

            if ($data['detalle_hora_form_subdivision'] != ""):
                $unaSubdivision = $subdivisiones_repo->find($data['detalle_hora_form_subdivision']);
                $detalleHora->setSubdivision($unaSubdivision);
            endif;

            //dump($unaSubdivision);            exit();

            $detalleHora->setCantHoras($data['detalle_hora_form_horas']);
            $detalleHora->setValorHora($data['detalle_hora_form_valorHora']);
            $detalleHora->setDetalleTrabajo($data['detalle_hora_form_detalle']);
            $dia = $data['detalle_hora_form_dia'];

            $now = \DateTime::createFromFormat('d/m/Y', $dia) ?: new \DateTime($dia);
//$twodaysfromnow = new \DateTime($dia);
//            //$date = \DateTime::createFromFormat('Y/m/d', $dia);
            $detalleHora->setCreado($now);

            $detalleHora->setCliente($unCliente);

            $detalleHora->setUsuario($unUsuario);

//            dump($detalleHora);exit.

//            $cliente->setCreado(new \DateTime('now'));
//            $cliente->setUsuario($user);
//            

            $em->persist($detalleHora);
            $em->flush();
            /*return $this->redirect($this->generateUrl(detalle_cliente, ['id'=>cliente->getId()]))*/
            return $this->redirectToRoute('trabajoCliente');
        }

        return $this->render('detalle_hora/registroDetalleHora.html.twig', [
            'uncliente' => $unCliente,
            'subdivisiones' => $subdivisionesCliente,
            'usuarios' => $usuarios
        ]);
    }

    #[Route('/trabajoCliente', name: 'trabajoCliente')]
    public function trabajoCliente(): Response
    {
        $em = $this->entityManager;
        $cliente_repo = $this->entityManager->getRepository(Cliente::class);
        $usuario_repo = $this->entityManager->getRepository(Usuario::class);

        $clientes = $cliente_repo->findAll();

//        foreach ($clientes as $cliente):
//            $horas = $cliente->getDetallesHoras();
//            foreach ($horas as $hora):
//                dump($hora);
//            endforeach;
//        endforeach.

        return $this->render('detalle_hora/listadoTrabajoCliente.html.twig', [

            'clientes' => $clientes,
            'usuarios' => $usuario_repo->findAll(),
        ]);
    }


    #[Route('/detalleHorasCliente', name: 'detalleHorasCliente')]
    public function detalleHorasCliente(Request $request): Response
    {

        $em = $this->entityManager;
        $cliente_repo = $this->entityManager->getRepository(Cliente::class);
        $usuario_repo = $this->entityManager->getRepository(Usuario::class);

        $unCliente = $cliente_repo->find($request->query->get("id"));
        //$trabajosRealizados = new ArrayObject();
        $trabajosRealizados = $unCliente->getDetallesHoras();
        $sectores = $unCliente->getSubdivisiones();

        return $this->render('detalle_hora/trabajoPorCliente.html.twig', [

            'trabajos' => $trabajosRealizados,
            'cliente' => $unCliente,
            'sectores' => $sectores,
            'usuarios' => $usuario_repo->findAll()
        ]);

    }

    #[Route('/jsonEditarDetalleHora', name: 'jsonEditarDetalleHora')]
    public function jsonEditarDetalleHora(Request $request): Response
    {
        $em = $this->entityManager;
        $trabajo_repo = $this->entityManager->getRepository(DetalleHora::class);

        $unTrabajo = $trabajo_repo->find($request->request->get("id"));

        $fecha = $unTrabajo->getCreado();
        $aux = $fecha->format('Y-m-d');

//        $usuario_repo = $this->entityManager->getRepository(Usuario::class);
//        $unUsuario = $usuario_repo->find($request->request->get("id_usuario"));
//        dump($unTrabajo);exit.

        $request->request->get("id-cliente");
        $response = [
            'error' => false,
            'id' => $unTrabajo->getId(),
            'id_cliente' => $request->request->get("id_cliente"),
            'detalle_edit' => $unTrabajo->getDetalleTrabajo(),
            'valor_hora_edit' => $unTrabajo->getValorHora()
        ];
        return new Response(json_encode($response));
    }

    #[Route('/editarDetalleHora', name: 'editarDetalleHora')]
    public function editarDetalleHora(Request $request): Response
    {
        $em = $this->entityManager;
        $trabajo_repo = $this->entityManager->getRepository(DetalleHora::class);
        $sector_repo = $this->entityManager->getRepository(SubdivisionCliente::class);

        $unTrabajo = $trabajo_repo->find($request->request->get("id"));
        $unSector = $sector_repo->find($request->request->get("sector_edit"));

        $unTrabajo->setValorHora($request->request->get('valor_hora_edit'));
        //var_dump($unSector);exit;
        $unTrabajo->setDetalleTrabajo($request->request->get('detalle_edit'));
        if ($unSector):
            $unTrabajo->setSubdivision($unSector);
        endif;


        //var_dump($unUsuario);exit;
        $em = $this->entityManager;
        $em->persist($unTrabajo);
        $em->flush();

        $cliente_repo = $this->entityManager->getRepository(Cliente::class);

        $unCliente = $cliente_repo->find($request->request->get("id_cliente"));
        //$trabajosRealizados = new ArrayObject();
        $trabajosRealizados = $unCliente->getDetallesHoras();

        return $this->render('detalle_hora/trabajoPorCliente.html.twig', [

            'trabajos' => $trabajosRealizados,
            'cliente' => $unCliente,
            'sectores' => $unCliente->getSubdivisiones(),
            'usuarios' => $this->entityManager->getRepository(Usuario::class)->findAll()
        ]);
    }

    #[Route('/jsonEliminarTrabajo', name: 'jsonEliminarTrabajo')]
    public function jsonEliminarTrabajo(Request $request): Response
    {
        $em = $this->entityManager;
        $trabajo_repo = $this->entityManager->getRepository(DetalleHora::class);

        $unTrabajo = $trabajo_repo->find($request->request->get("id"));

//dump($unUsuario);
        $response = [
            'error' => false,
            'id' => $unTrabajo->getId(),
            'id_cliente' => $request->request->get("id_cliente")
        ];
        return new Response(json_encode($response));
    }

    #[Route('/borrarTrabajo', name: 'borrarTrabajo')]
    public function borrarTrabajo(Request $request): Response
    {
        $em = $this->entityManager;

        $trabajo_repo = $this->entityManager->getRepository(DetalleHora::class);

        $unTrabajo = $trabajo_repo->find($request->request->get("id"));

        $cliente_repo = $this->entityManager->getRepository(Cliente::class);

        $unCliente = $cliente_repo->find($request->request->get("id_cliente"));
        $trabajosRealizados = $unCliente->getDetallesHoras().
        $sectores = $unCliente->getSubdivisiones().

        $em->remove($unTrabajo);
        $em->flush();
        return $this->render('detalle_hora/trabajoPorCliente.html.twig', [

            'cliente' => $unCliente,
            'trabajos' => $trabajosRealizados,
            'sectores' => $sectores,
            'usuarios' => $this->entityManager->getRepository(Usuario::class)->findAll()
        ]);
    }

    #[Route('/actualizarValorHoraRango', name: 'actualizarValorHoraRango', methods: ['POST'])]
    public function actualizarValorHoraRango(Request $request): Response
    {
        $origen = $request->request->get('origen') === 'detalle' ? 'detalle' : 'listado';

        $cliente_repo = $this->entityManager->getRepository(Cliente::class);
        $unCliente = $cliente_repo->find($request->request->get('id_cliente'));

        if (!$unCliente) {
            $this->addFlash('danger', 'No se encontró el cliente indicado.');

            return $this->redirectToRoute('trabajoCliente');
        }

        if (!$this->isCsrfTokenValid('actualizar_valor_hora', (string) $request->request->get('_token'))) {
            $this->addFlash('danger', 'El formulario expiró. Volvé a intentarlo.');

            return $this->volverAlTrabajo($origen, $unCliente->getId());
        }

        $desde = $this->parsearFecha($request->request->get('desde'));
        $hasta = $this->parsearFecha($request->request->get('hasta'));

        if (!$desde || !$hasta) {
            $this->addFlash('danger', 'Ingresá fechas válidas en formato dd/mm/aaaa.');

            return $this->volverAlTrabajo($origen, $unCliente->getId());
        }

        if ($desde > $hasta) {
            $this->addFlash('danger', 'La fecha "desde" no puede ser posterior a la fecha "hasta".');

            return $this->volverAlTrabajo($origen, $unCliente->getId());
        }

        $valorRaw = trim((string) $request->request->get('valor_hora'));

        if (str_contains($valorRaw, ',')) {
            $valorRaw = str_replace('.', '', $valorRaw);
            $valorRaw = str_replace(',', '.', $valorRaw);
        }

        if ($valorRaw === '' || !is_numeric($valorRaw) || (float) $valorRaw < 0) {
            $this->addFlash('danger', 'Ingresá un valor hora numérico mayor o igual a cero.');

            return $this->volverAlTrabajo($origen, $unCliente->getId());
        }

        $subdivisionId = $request->request->get('subdivision');
        $usuarioId = $request->request->get('usuario');

        if ($subdivisionId === null || $subdivisionId === '' || $usuarioId === null || $usuarioId === '') {
            $this->addFlash('danger', 'Seleccioná un área y un usuario.');

            return $this->volverAlTrabajo($origen, $unCliente->getId());
        }

        $subdivision_repo = $this->entityManager->getRepository(SubdivisionCliente::class);
        $unaSubdivision = $subdivision_repo->find($subdivisionId);

        if (!$unaSubdivision || $unaSubdivision->getCliente()?->getId() !== $unCliente->getId()) {
            $this->addFlash('danger', 'El área seleccionada no pertenece al cliente.');

            return $this->volverAlTrabajo($origen, $unCliente->getId());
        }

        $usuario_repo = $this->entityManager->getRepository(Usuario::class);
        $unUsuario = $usuario_repo->find($usuarioId);

        if (!$unUsuario) {
            $this->addFlash('danger', 'No se encontró el usuario indicado.');

            return $this->volverAlTrabajo($origen, $unCliente->getId());
        }

        $desde->setTime(0, 0, 0);
        $hastaFin = (clone $hasta)->modify('+1 day');

        $query = $this->entityManager->createQuery(
            'UPDATE App\Entity\DetalleHora d
             SET d.valorHora = :valor
             WHERE d.cliente = :cliente
               AND d.creado >= :desde
               AND d.creado < :hastaFin
               AND d.subdivision = :subdivision
               AND d.usuario = :usuario'
        );
        $query->setParameters([
            'valor' => (float) $valorRaw,
            'cliente' => $unCliente,
            'desde' => $desde,
            'hastaFin' => $hastaFin,
            'subdivision' => $unaSubdivision,
            'usuario' => $unUsuario,
        ]);

        $afectados = $query->execute();

        if ($afectados === 1) {
            $this->addFlash('success', 'Se actualizó el valor hora de 1 registro.');
        } elseif ($afectados > 1) {
            $this->addFlash('success', sprintf('Se actualizaron los valores hora de %d registros.', $afectados));
        } else {
            $this->addFlash('warning', 'No se modificó ningún registro: no hay coincidencias o ya tenían ese valor hora.');
        }

        return $this->volverAlTrabajo($origen, $unCliente->getId());
    }

    private function parsearFecha($valor): ?\DateTime
    {
        $valor = trim((string) $valor);

        if ($valor === '') {
            return null;
        }

        foreach (['!d/m/Y', '!Y-m-d'] as $formato) {
            $fecha = \DateTime::createFromFormat($formato, $valor);
            $errores = \DateTime::getLastErrors();

            if ($fecha instanceof \DateTime
                && ($errores === false || ($errores['warning_count'] === 0 && $errores['error_count'] === 0))
            ) {
                return $fecha;
            }
        }

        return null;
    }

    private function volverAlTrabajo(string $origen, int $clienteId): Response
    {
        if ($origen === 'detalle') {
            return $this->redirectToRoute('detalleHorasCliente', ['id' => $clienteId]);
        }

        return $this->redirectToRoute('trabajoCliente');
    }
}
