<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;

use App\Entity\Usuario;
use App\Entity\Venta;
use App\Entity\Gasto;
use App\Entity\Cliente;
use App\Entity\SubdivisionCliente;

use App\Form\UsuarioForm;
use App\Form\GastoForm;

use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;
use Symfony\Component\Security\Core\Exception\BadCredentialsException;
use Symfony\Component\Security\Core\User\UserInterface;

use Symfony\Component\HttpFoundation\JsonResponse;

use Symfony\Component\Serializer\Serializer;
use Symfony\Component\Serializer\Encoder\XmlEncoder;
use Symfony\Component\Serializer\Encoder\JsonEncoder;
use Symfony\Component\Serializer\Normalizer\ObjectNormalizer;

class GastosController extends AbstractController
{
    private EntityManagerInterface $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    #[Route('/gastos', name: 'gastos')]
    public function index(): Response
    {
        return $this->redirectToRoute('listadoClienteGastos');
    }

    #[Route('/listadoClienteGastos', name: 'listadoClienteGastos')]
    public function listadoClienteGastos(): Response
    {
        $em = $this->entityManager;
        $cliente_repo = $this->entityManager->getRepository(Cliente::class);

        $clientes = $cliente_repo->findAll();


        return $this->render('gastos/listadoClienteGastos.html.twig', [
            'clientes' => $clientes,
        ]);
    }

    #[Route('/jsonFormularioCargarGasto', name: 'jsonFormularioCargarGasto')]
    public function jsonFormularioCargarGasto(Request $request): Response
    {
        //dump($request->request);
        $em = $this->entityManager;
        $cliente_repo = $this->entityManager->getRepository(Cliente::class);

        $unCliente = $cliente_repo->find($request->request->get('id'));

        $response = [
            'error' => false,
            'id' => $unCliente->getId(),
        ];

        return new Response(json_encode($response));
    }

    #[Route('/registroGasto', name: 'registroGasto')]
    public function registroGasto(Request $request, UserInterface $user): Response
    {
        //dump($request);// exit;   
        $em = $this->entityManager;
        $cliente_repo = $this->entityManager->getRepository(Cliente::class);
        $unCliente = $cliente_repo->find($request->query->get("id"));

        $usuario_repo = $this->entityManager->getRepository(Usuario::class);
        $usuarios = $usuario_repo->findAll();

        $secciones = 0;
        $secciones = $unCliente->getSubdivisiones();

        if ($request->isMethod('POST')) {
            //dump($request); exit; 

            $data = $request->request->all();

            $unGasto = new Gasto();

            $unGasto->setCreado(new \DateTime('now'));
            $unGasto->setDetalle($data['gasto_form_detalle']);
            $unGasto->setMonto($data['gasto_form_monto']);

            $fechaaux = new \DateTime();
            $dia = $data['gasto_form_fecha'];
            $dia = $fechaaux::createFromFormat('d/m/Y', $dia);
            $dia = date_format($dia, 'm/d/Y');

            //dump($dia);exit;
            $now = new \DateTime($dia);

            $unGasto->setFechaGasto($now);

            /*****usuario***subdivision*****/
            $em = $this->entityManager;
            $usuario_repo = $this->entityManager->getRepository(Usuario::class);
            $subdivision_repo = $this->entityManager->getRepository(SubdivisionCliente::class);

            $unGasto->setUsuario($usuario_repo->find($data['detalle_hora_form_usuario']));
            $unGasto->setSubdivisionCliente($subdivision_repo->find($data['detalle_hora_form_seccion']));
            $unGasto->setCliente($unCliente);
            $unGasto->setTipo('cliente');

            //dump($usuario_repo->find($data['detalle_hora_form_usuario']));exit;

            $em->persist($unGasto);
            $em->flush();
            /*return $this->redirect($this->generateUrl(detalle_cliente, ['id'=>cliente->getId()]))*/
            return $this->redirectToRoute('listadoClienteGastos');
        }

        return $this->render('gastos/registroGasto.html.twig', [
            'usuarios' => $usuarios,
            'secciones' => $secciones,
            'cliente' => $unCliente
        ]);
    }


    #[Route('/gastoPorCliente', name: 'gastoPorCliente')]
    public function gastoPorCliente(Request $request): Response
    {

        $em = $this->entityManager;
        $cliente_repo = $this->entityManager->getRepository(Cliente::class);

        $unCliente = $cliente_repo->find($request->query->get("id"));
        //$trabajosRealizados = new ArrayObject();
        $clienteGastos = $unCliente->getGastos();

        return $this->render('gastos/gastosPorCliente.html.twig', [

            'gastos' => $clienteGastos,
            'cliente' => $unCliente
        ]);

    }

    #[Route('/jsonEditarGastoCliente', name: 'jsonEditarGastoCliente')]
    public function jsonEditarGastoCliente(Request $request): Response
    {
        $em = $this->entityManager;
        $gasto_repo = $this->entityManager->getRepository(Gasto::class);

        $unGasto = $gasto_repo->find($request->request->get('id'));

        $fecha = $unGasto->getCreado();
        $aux = $fecha->format('Y-m-d');
        //dump($unUsuario);
        $response = [
            'error' => false,
            'id' => $unGasto->getId(),
            'detalle' => $unGasto->getDetalle(),
            'monto' => $unGasto->getMonto(),
            'dia' => $aux,
            'unCliente' => $unGasto
        ];
        return new Response(json_encode($response));
    }

    #[Route('/editarGastoCliente', name: 'editarGastoCliente')]
    public function editarGastoCliente(Request $request): Response
    {
        $em = $this->entityManager;
        $gasto_repo = $this->entityManager->getRepository(Gasto::class);

        $unGasto = $gasto_repo->find($request->request->get('id'));

//        var_dump($request->request);exit;
        $unGasto->setDetalle($request->request->get('detalle_edit'));
        $unGasto->setMonto($request->request->get('monto_edit'));
        //$unCliente->setUsername($request->request->get('username_edit'));

//        var_dump($unGasto);exit;
        $em = $this->entityManager;
        $em->persist($unGasto);
        $em->flush();

        return $this->render('gastos/gastosPorCliente.html.twig', [

            'gastos' => $unGasto->getCliente()->getGastos(),
            'cliente' => $unGasto->getCliente()
        ]);
    }
}