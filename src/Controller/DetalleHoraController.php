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

        $clientes = $cliente_repo->findAll();

//        foreach ($clientes as $cliente):
//            $horas = $cliente->getDetallesHoras();
//            foreach ($horas as $hora):
//                dump($hora);
//            endforeach;
//        endforeach.

        return $this->render('detalle_hora/listadoTrabajoCliente.html.twig', [

            'clientes' => $clientes,
        ]);
    }


    #[Route('/detalleHorasCliente', name: 'detalleHorasCliente')]
    public function detalleHorasCliente(Request $request): Response
    {

        $em = $this->entityManager;
        $cliente_repo = $this->entityManager->getRepository(Cliente::class);

        $unCliente = $cliente_repo->find($request->query->get("id"));
        //$trabajosRealizados = new ArrayObject();
        $trabajosRealizados = $unCliente->getDetallesHoras();
        $sectores = $unCliente->getSubdivisiones();

        return $this->render('detalle_hora/trabajoPorCliente.html.twig', [

            'trabajos' => $trabajosRealizados,
            'cliente' => $unCliente,
            'sectores' => $sectores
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
            'sectores' => $unCliente->getSubdivisiones()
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
            'sectores' => $sectores
        ]);
    }
}