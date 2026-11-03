<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Validator\Constraints\DateTime;

use Symfony\Component\Serializer\Normalizer\DateTimeNormalizer;
use Symfony\Component\Serializer\Serializer;

use App\Entity\Direccion;
use App\Entity\Cliente;
use App\Entity\Telefono;
use App\Entity\Usuario;
use App\Entity\DetalleHora;
use App\Entity\SubdivisionCliente;
use App\Entity\Resumen;


class ResumenesController extends AbstractController
{
    private EntityManagerInterface $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    #[Route('/resumenes', name: 'resumenes')]
    public function index(): Response
    {
        return $this->redirectToRoute('resumenesCliente');
    }

    #[Route('/resumenesCliente', name: 'resumenesCliente')]
    public function resumenesCliente(Request $request): Response
    {

        $em = $this->entityManager;
        $cliente_repo = $this->entityManager->getRepository(Cliente::class);
        $clientes = $cliente_repo->findAll();

        if ($request->isMethod('POST')) {

            $cliente_id = $request->request->get('resumen_cliente_form_cliente');
            $fecha_inicio = $request->request->get('resumen_cliente_form_fecha1');
            $fecha_fin = $request->request->get('resumen_cliente_form_fecha2');

            $cliente = $cliente_repo->find($cliente_id);

            $fechaaux = new \DateTime();
            $fecha_inicio = $fechaaux::createFromFormat('d/m/Y', $fecha_inicio);
            $fecha_fin = $fechaaux::createFromFormat('d/m/Y', $fecha_fin);

            $fecha_inicio = date_format($fecha_inicio, 'Y-m-d');
            $fecha_fin = date_format($fecha_fin, 'Y-m-d');
            /***subdivisiones del cliente***/
            $query = $em->createQuery(
                "SELECT r
                FROM App\Entity\Resumen r
                WHERE  r.cliente=:cliente
                AND r.fechaInicio >= :fecha1
                AND r.fechaFin <= :fecha2
                ORDER BY r.creado ASC"
            );
            $query->setParameters([
                'cliente' => $cliente_id,
                'fecha1' => $fecha_inicio,
                'fecha2' => $fecha_fin,
            ]);

            //var_dump($query->getSQL()); exit;
            $totalResumnesCliente = $query->getResult();

//            dump($totalResumnesCliente);exit.

            return $this->render('resumenes/resumenesCliente.html.twig', [
                'clientes' => $clientes,
                'unCliente' => $cliente,
                'totalResumnesCliente' => $totalResumnesCliente
            ]);
        }


        $totalResumnesCliente = '';

        return $this->render('resumenes/resumenesCliente.html.twig', [
            'clientes' => $clientes,
            'unCliente' => '',
            'totalResumnesCliente' => $totalResumnesCliente
        ]);
    }

    #[Route('/jsonEditarResumen', name: 'jsonEditarResumen')]
    public function jsonEditarResumen(Request $request): Response
    {

        $em = $this->entityManager;
        $resumen_repo = $this->entityManager->getRepository(Resumen::class);

        $unResumen = $resumen_repo->find($request->request->get('id'));
        $cliente_id = $request->request->get('cliente');

        $fecha = $unResumen->getCreado();
        $aux = $fecha->format('Y-m-d');

//        $usuario_repo = $this->entityManager->getRepository(Usuario::class);
//        $unUsuario = $usuario_repo->find($request->request->get("id_usuario"));
        //dump($unUsuario);
        $response = [
            'error' => false,
            'id' => $unResumen->getId(),
//            'id_usuario' => $unUsuario->getId(),
            'nroresumen' => $unResumen->getNroResumen(),
            'detalle' => $unResumen->getDetalle(),
            'cliente' => $cliente_id
        ];
        return new Response(json_encode($response));
    }

    #[Route('/editarResumen', name: 'editarResumen')]
    public function editarResumen(Request $request): Response
    {
        //exit;
        $em = $this->entityManager;
        $resumen_repo = $this->entityManager->getRepository(Resumen::class);

        $cliente_repo = $this->entityManager->getRepository(Cliente::class);
        //$cliente = $cliente_repo->find($request->request->get("cliente"));


        //$unUsuario = new Usuario();
        $unResumen = $resumen_repo->find($request->request->get('id'));
        //var_dump($unUsuario);exit;
        $unResumen->setNroResumen($request->request->get('nro_edit'));
        $unResumen->setDetalle($request->request->get('detalle_edit'));

        //var_dump($unUsuario);exit;
        $em = $this->entityManager;
        $em->persist($unResumen);
        $em->flush();

        $cliente = $cliente_repo->find($request->request->get("cliente"));

        //var_dump($request->request->get("cliente")); exit;
        if ($cliente->getResumenes()):
            $totalResumnesCliente = $cliente->getResumenes();
        endif;

        $clientes = $cliente_repo->findAll();

        return $this->render('resumenes/resumenesCliente.html.twig', [
            'clientes' => $clientes,
            'unCliente' => $cliente,
            'totalResumnesCliente' => $totalResumnesCliente
        ]);
    }

    #[Route('/jsonEliminarResumen', name: 'jsonEliminarResumen')]
    public function jsonEliminarResumen(Request $request): Response
    {
        $em = $this->entityManager;
        $unResumen = $this->entityManager->getRepository(Resumen::class);

        $unResumen = $unResumen->find($request->request->get('id'));
        $cliente_id = $request->request->get('cliente');

        $fecha = $unResumen->getCreado();
        $aux = $fecha->format('Y-m-d');
//        echo $request->request->get('cliente');exit;
        //dump($unUsuario);
        $response = [
            'error' => false,
            'id' => $unResumen->getId(),
            'cliente' => $cliente_id
        ];
        return new Response(json_encode($response));
    }

    #[Route('/eliminarResumen', name: 'eliminarResumen')]
    public function eliminarResumen(Request $request): Response
    {

        //echo $request->request->get('id').'dddddd'.$request->request->get("cliente_id").'fffff';exit;
        $em = $this->entityManager;

        $resumen_repo = $this->entityManager->getRepository(Resumen::class);
        $unResumen = $resumen_repo->find($request->request->get('id'));

        $cliente_repo = $this->entityManager->getRepository(Cliente::class);
        $unCliente = $cliente_repo->find($request->request->get("cliente_id"));
        $clientes = $cliente_repo->findAll();

        $totalResumnesCliente = false;
        if ($unCliente->getResumenes()):
            $totalResumnesCliente = $unCliente->getResumenes();
        endif;

//        dump($request->request->get('id'));
//        dump($unCliente);exit;
        $em->remove($unResumen);
        $em->flush();

        return $this->render('resumenes/resumenesCliente.html.twig', [
            'clientes' => $clientes,
            'unCliente' => $unCliente,
            'totalResumnesCliente' => $totalResumnesCliente
        ]);

//        return $this->redirect($this->generateUrl('resumenesCliente',array(
//                        'clientes' => $clientes,
//                        'unCliente' => $unCliente,
//                        'totalResumnesCliente' => $totalResumnesCliente
//            )));

    }
}