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
use App\Entity\Entrada;


use App\Form\EntradaForm;

use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;
use Symfony\Component\Security\Core\Exception\BadCredentialsException;
use Symfony\Component\Security\Core\User\UserInterface;

use Symfony\Component\HttpFoundation\JsonResponse;

use Symfony\Component\Serializer\Serializer;
use Symfony\Component\Serializer\Encoder\XmlEncoder;
use Symfony\Component\Serializer\Encoder\JsonEncoder;
use Symfony\Component\Serializer\Normalizer\ObjectNormalizer;

class EntradasController extends AbstractController
{
    private EntityManagerInterface $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    #[Route('/entradas', name: 'entradas')]
    public function index(): Response
    {
        return $this->redirectToRoute('listadoUsuarioEntrada');
    }

    #[Route('/listadoUsuarioEntrada', name: 'listadoUsuarioEntrada')]
    public function listadoUsuarioEntrada(): Response
    {
        $em = $this->entityManager;
        $usuario_repo = $this->entityManager->getRepository(Usuario::class);

        $usuarios = $usuario_repo->findAll();


        return $this->render('entradas/listadoUsuarioEntrada.html.twig', [
            'usuarios' => $usuarios,
        ]);
    }

    #[Route('/entradaUsuario', name: 'entradaUsuario')]
    public function entradaUsuario(Request $request, UserInterface $user): Response
    {
        $entrada = new Entrada();
        $form = $this->createForm(EntradaForm::class, $entrada);
        $form->handleRequest($request);
        //dump($request->request); exit;
        if ($form->isSubmitted() && $form->isValid()) {

            $em = $this->entityManager;
            $usuario_repo = $this->entityManager->getRepository(Usuario::class);
            $cliente_repo = $this->entityManager->getRepository(Cliente::class);


            $usuario = $usuario_repo->find($request->query->get("id"));

            if ($request->request->get('entrada_form_cliente')) {
                $cliente = $usuario_repo->find($request->query->get('entrada_form_cliente'));
            }

            $entrada->setUsuario($usuario);

            $entrada->setCreado(new \DateTime('now'));
//            $now = new \DateTime($dia);
//            $detalleHora->setCreado($now);
//            $dia = $request->query->get('fecha_entrada');
//            $now = new \DateTime($dia);
//            $entrada->setFechaEntrada($now);
//            
//            dump($entrada);exit;
//            dump($dia);exit;

            $em = $this->entityManager;
            $em->persist($entrada);
            $em->flush();

            return $this->redirectToRoute('listadoUsuarioEntrada', [
                'id' => $usuario->getId()
            ]);
        }
        return $this->render('entradas/registroEntrada.html.twig', [
            'form' => $form->createView()
        ]);
    }

    #[Route('/entradasPorUsuario', name: 'entradasPorUsuario')]
    public function entradasPorUsuario(Request $request, UserInterface $user): Response
    {
        $em = $this->entityManager;
        $usuario_repo = $this->entityManager->getRepository(Usuario::class);
        $unUsuario = $usuario_repo->find($request->query->get("id"));

        $allGastos = $unUsuario->getGastos();
        $allEntradas = $unUsuario->getEntradas();

        return $this->render('entradas/entradasPorUsuario.html.twig', [
            'entradas' => $allEntradas,
            'usuario' => $unUsuario
        ]);
    }

    #[Route('/jsonEditarEntrada', name: 'jsonEditarEntrada')]
    public function jsonEditarEntrada(Request $request): Response
    {
        $em = $this->entityManager;
        $entrada_repo = $this->entityManager->getRepository(Entrada::class);

        $unaEntrada = $entrada_repo->find($request->request->get('id'));

        $fecha = $unaEntrada->getCreado();
        $aux = $fecha->format('Y-m-d');

        $usuario_repo = $this->entityManager->getRepository(Usuario::class);
        $unUsuario = $usuario_repo->find($request->request->get("id_usuario"));
        //dump($unUsuario);
        $response = [
            'error' => false,
            'id' => $unaEntrada->getId(),
            'id_usuario' => $unUsuario->getId(),
            'detalle_edit' => $unaEntrada->getDetalle(),
            'monto_edit' => $unaEntrada->getMonto()
        ];
        return new Response(json_encode($response));
    }

    #[Route('/editarEntrada', name: 'editarEntrada')]
    public function editarEntrada(Request $request): Response
    {
        $em = $this->entityManager;
        $entrada_repo = $this->entityManager->getRepository(Entrada::class);

        //$unUsuario = new Usuario();
        $unaEntrada = $entrada_repo->find($request->request->get('id'));
        //var_dump($unUsuario);exit;
        $unaEntrada->setDetalle($request->request->get('detalle_edit'));
        $unaEntrada->setMonto($request->request->get('monto_edit'));

        //var_dump($unUsuario);exit;
        $em = $this->entityManager;
        $em->persist($unaEntrada);
        $em->flush();

        $usuario_repo = $this->entityManager->getRepository(Usuario::class);
        $unUsuario = $usuario_repo->find($request->request->get("id_usuario"));

        $allEntradas = $unUsuario->getEntradas();

        return $this->render('entradas/entradasPorUsuario.html.twig', [
            'entradas' => $allEntradas,
            'usuario' => $unUsuario
        ]);
    }

    #[Route('/jsonEliminarEntrada', name: 'jsonEliminarEntrada')]
    public function jsonEliminarEntrada(Request $request): Response
    {
        $em = $this->entityManager;
        $entrada_repo = $this->entityManager->getRepository(Entrada::class);

        $unaEntrada = $entrada_repo->find($request->request->get('id'));

        $fecha = $unaEntrada->getCreado();
        $aux = $fecha->format('Y-m-d');
        //dump($unUsuario);
        $response = [
            'error' => false,
            'id' => $unaEntrada->getId(),
            'id_usuario' => $request->request->get("id_usuario")
        ];
        return new Response(json_encode($response));
    }

    #[Route('/eliminarEntrada', name: 'eliminarEntrada')]
    public function eliminarEntrada(Request $request): Response
    {
        $em = $this->entityManager;
        $entrada_repo = $this->entityManager->getRepository(Entrada::class);

        //$unUsuario = new Usuario();
        $unaEntrada = $entrada_repo->find($request->request->get('id'));
        //var_dump($unUsuario);exit;
        $em->remove($unaEntrada);
        $em->flush();

        $usuario_repo = $this->entityManager->getRepository(Usuario::class);
        $unUsuario = $usuario_repo->find($request->request->get("id_usuario"));
        $allEntradas = $unUsuario->getEntradas();

        return $this->render('entradas/entradasPorUsuario.html.twig', [
            'entradas' => $allEntradas,
            'usuario' => $unUsuario
        ]);
    }
}