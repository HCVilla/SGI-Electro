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

use App\Form\UsuarioForm;
use App\Form\GastoForm;

use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;
use Symfony\Component\Security\Core\Exception\BadCredentialsException;
use Symfony\Component\Security\Core\User\UserInterface;

use Symfony\Component\HttpFoundation\JsonResponse;

use Symfony\Component\Serializer\Serializer;
use Symfony\Component\Serializer\Encoder\XmlEncoder;
use Symfony\Component\Serializer\Encoder\JsonEncoder;
use Symfony\Component\Serializer\Normalizer\ObjectNormalizer;

class UsuarioController extends AbstractController
{
    private EntityManagerInterface $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    #[Route('/usuario', name: 'usuario')]
    #[Route('/inicioUsuario', name: 'inicioUsuario')]
    public function index(): Response
    {
        return $this->redirectToRoute('listadoUsuario');
    }

    #[Route('/login', name: 'login')]
    public function login(AuthenticationUtils $autenticacion): Response
    {
        if ($this->getUser()) {
            return $this->redirectToRoute('inicioSGI');
        }

        $error = $autenticacion->getLastAuthenticationError();

        $ultimoUsuario = $autenticacion->getLastUsername();

        return $this->render('home/login.html.twig', array(
            'error' => $error,
            'ultimo_usuario' => $ultimoUsuario
        ));

    }

    #[Route('/registroUsuario', name: 'registroUsuario')]
    public function registroUsuario(Request $request, UserPasswordHasherInterface $encoder): Response
    {
        $user = new Usuario();
        $form = $this->createForm(UsuarioForm::class, $user);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $user->setRole('ROLE_USER');

            $user->setCreado(new \DateTime('now'));

            $encode = $encoder->hashPassword($user, $user->getPassword());
            $user->setPassword($encode);

            $em = $this->entityManager;
            $em->persist($user);
            $em->flush();

            $this->addFlash('success', 'Usuario creado correctamente.');

            return $this->redirectToRoute('registroUsuario');
        }


        return $this->render('usuario/registroUsuario.html.twig', [
            'form' => $form->createView()
        ]);
    }

    #[Route('/listadoUsuario', name: 'listadoUsuario')]
    public function listadoUsuario(): Response
    {
        $em = $this->entityManager;
        $usuario_repo = $this->entityManager->getRepository(Usuario::class);

        $usuarios = $usuario_repo->findAll();


        return $this->render('usuario/listadoUsuario.html.twig', [
            'usuarios' => $usuarios,
        ]);
    }

    #[Route('/listadoUsuarioGasto', name: 'listadoUsuarioGasto')]
    public function listadoUsuarioGasto(): Response
    {
        $em = $this->entityManager;
        $usuario_repo = $this->entityManager->getRepository(Usuario::class);

        $usuarios = $usuario_repo->findAll();


        return $this->render('usuario/listadoUsuarioGasto.html.twig', [
            'usuarios' => $usuarios,
        ]);
    }

    #[Route('/gastoUsuario', name: 'gastoUsuario')]
    public function gastoUsuario(Request $request, UserInterface $user): Response
    {
        $gasto = new Gasto();
        $form = $this->createForm(GastoForm::class, $gasto);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            dump($request->request);
            $em = $this->entityManager;
            $usuario_repo = $this->entityManager->getRepository(Usuario::class);
            $usuario = $usuario_repo->find($request->query->get("id"));

            //$gasto = new Gasto();
            $gasto->setUsuario($usuario);
            $gasto->setTipo('usuario');

            $gasto->setCreado(new \DateTime('now'));

//            dump($gasto);exit;
//            $now = new \DateTime($dia);
//            $detalleHora->setCreado($now);
//            $dia = $request->request->get("gasto_formfecha_gasto");
//            $dia2 = $request->request->get("gasto_form[fecha_gasto]");
//            $now = new \DateTime($dia);
//
//            dump($request->request->get('gasto_form_detalle'));
//            dump($dia);
//            dump($now);exit;


//            $gasto->setFechaGasto($now);

            $em = $this->entityManager;
            $em->persist($gasto);
            $em->flush();

            return $this->redirectToRoute('gastoPorUsuario', [
                'id' => $usuario->getId()
            ]);
        }


        return $this->render('usuario/registroGastoUsario.html.twig', [
            'form' => $form->createView()
        ]);
    }

    #[Route('/gastoPorUsuario', name: 'gastoPorUsuario')]
    public function gastoPorUsuario(Request $request, UserInterface $user): Response
    {
        $em = $this->entityManager;
        $usuario_repo = $this->entityManager->getRepository(Usuario::class);
        $unUsuario = $usuario_repo->find($request->query->get("id"));

        $allGastos = $unUsuario->getGastos();

        return $this->render('usuario/gastoPorUsario.html.twig', [
            'gastos' => $allGastos,
            'usuario' => $unUsuario
        ]);
    }

    #[Route('/jsonBorrarGasto', name: 'jsonBorrarGasto')]
    public function jsonBorrarGasto(Request $request): Response
    {
        $em = $this->entityManager;
        $gasto_repo = $this->entityManager->getRepository(Gasto::class);

        $gastoUsu = $gasto_repo->find($request->request->get('id'));

        $fecha = $gastoUsu->getCreado();
        $aux = $fecha->format('Y-m-d');
        //dump($unUsuario);
        $response = [
            'error' => false,
            'id' => $gastoUsu->getId(),
            'id_usuario' => $request->request->get("id_usuario")
        ];
        return new Response(json_encode($response));
    }

    #[Route('/eliminarGasto', name: 'eliminarGasto')]
    public function eliminarGasto(Request $request): Response
    {
        $em = $this->entityManager;
        $gasto_repo = $this->entityManager->getRepository(Gasto::class);

        //$unUsuario = new Usuario();
        $gastoUsu = $gasto_repo->find($request->request->get('id'));
        //var_dump($unUsuario);exit;
        $em->remove($gastoUsu);
        $em->flush();

        $usuario_repo = $this->entityManager->getRepository(Usuario::class);
        $unUsuario = $usuario_repo->find($request->request->get("id_usuario"));
        $allGastos = $unUsuario->getGastos();

        return $this->render('usuario/gastoPorUsario.html.twig', [
            'gastos' => $allGastos,
            'usuario' => $unUsuario
        ]);
    }

    #[Route('/jsonEditarGasto', name: 'jsonEditarGasto')]
    public function jsonEditarGasto(Request $request): Response
    {
        $em = $this->entityManager;
        $gasto_repo = $this->entityManager->getRepository(Gasto::class);

        $unGasto = $gasto_repo->find($request->request->get('id'));

        $fecha = $unGasto->getCreado();
        $aux = $fecha->format('Y-m-d');

        $usuario_repo = $this->entityManager->getRepository(Usuario::class);
        $unUsuario = $usuario_repo->find($request->request->get("id_usuario"));
        //dump($unUsuario);
        $response = [
            'error' => false,
            'id' => $unGasto->getId(),
            'id_usuario' => $unUsuario->getId(),
            'detalle_edit' => $unGasto->getDetalle(),
            'monto_edit' => $unGasto->getMonto()
        ];
        return new Response(json_encode($response));
    }

    #[Route('/editarGasto', name: 'editarGasto')]
    public function editarGasto(Request $request): Response
    {
        $em = $this->entityManager;
        $gasto_repo = $this->entityManager->getRepository(Gasto::class);

        //$unUsuario = new Usuario();
        $unGasto = $gasto_repo->find($request->request->get('id'));
        //var_dump($unUsuario);exit;
        $unGasto->setDetalle($request->request->get('detalle_edit'));
        $unGasto->setMonto($request->request->get('monto_edit'));

        //var_dump($unUsuario);exit;
        $em = $this->entityManager;
        $em->persist($unGasto);
        $em->flush();

        $usuario_repo = $this->entityManager->getRepository(Usuario::class);
        $unUsuario = $usuario_repo->find($request->request->get("id_usuario"));

        $allGastos = $unUsuario->getGastos();

        return $this->render('usuario/gastoPorUsario.html.twig', [
            'gastos' => $allGastos,
            'usuario' => $unUsuario
        ]);
    }

    #[Route('/listadoUsuarioValorHora', name: 'listadoUsuarioValorHora')]
    public function listadoUsuarioValorHora(): Response
    {
        $em = $this->entityManager;
        $usuario_repo = $this->entityManager->getRepository(Usuario::class);

        $usuarios = $usuario_repo->findAll();


        return $this->render('usuario/listadoUsuarioValorHora.html.twig', [
            'usuarios' => $usuarios,
        ]);
    }


    /*metodos json*/

    #[Route('/jsonVerUsuario', name: 'jsonVerUsuario')]
    public function jsonVerUsuario(Request $request): Response
    {
        //var_dump($request);    
        //dump($request); exit;   
        $em = $this->entityManager;
        $usuario_repo = $this->entityManager->getRepository(Usuario::class);

        $unUsuario = $usuario_repo->find($request->request->get('id'));
        //$response = new JsonResponse();
        //$response->setStatusCode(200);
        //var_dump($unUsuario); exit();
        $fecha = $unUsuario->getCreado();
        $aux = $fecha->format('Y-m-d');
        dump($aux);
        $response = [
            'error' => false,
            'id' => $unUsuario->getId(),
            'username' => $unUsuario->getUsername(),
            'nombre' => $unUsuario->getNombre(),
            'apellido' => $unUsuario->getApellido(),
            'email' => $unUsuario->getEmail(),
            'dia' => $aux
        ];
        return new Response(json_encode($response));
    }

    #[Route('/jsonEditarUsuario', name: 'jsonEditarUsuario')]
    public function jsonEditarUsuario(Request $request): Response
    {
        $em = $this->entityManager;
        $usuario_repo = $this->entityManager->getRepository(Usuario::class);

        $unUsuario = $usuario_repo->find($request->request->get('id'));

        $fecha = $unUsuario->getCreado();
        $aux = $fecha->format('Y-m-d');
        //dump($unUsuario);
        $response = [
            'error' => false,
            'id' => $unUsuario->getId(),
            'nombre' => $unUsuario->getNombre(),
            'username' => $unUsuario->getUsername(),
            'apellido' => $unUsuario->getApellido(),
            'email' => $unUsuario->getEmail(),
            'dia' => $aux,
            'unUsuario' => $unUsuario
        ];
        return new Response(json_encode($response));
    }

    #[Route('/editarUsuario', name: 'editarUsuario')]
    public function editarUsuario(Request $request): Response
    {
        $em = $this->entityManager;
        $usuario_repo = $this->entityManager->getRepository(Usuario::class);

        //$unUsuario = new Usuario();
        $unUsuario = $usuario_repo->find($request->request->get('id'));
        //var_dump($unUsuario);exit;
        $unUsuario->setNombre($request->request->get('nombre_edit'));
        $unUsuario->setApellido($request->request->get('apellido_edit'));
        $unUsuario->setEmail($request->request->get('email_edit'));
        $unUsuario->setUsername($request->request->get('username_edit'));

        //var_dump($unUsuario);exit;
        $em = $this->entityManager;
        $em->persist($unUsuario);
        $em->flush();

        return $this->redirect($this->generateUrl('listadoUsuario'));
    }


    #[Route('/jsonEliminarUsuario', name: 'jsonEliminarUsuario')]
    public function jsonEliminarUsuario(Request $request): Response
    {
        $em = $this->entityManager;
        $usuario_repo = $this->entityManager->getRepository(Usuario::class);

        $unUsuario = $usuario_repo->find($request->request->get('id'));

        $fecha = $unUsuario->getCreado();
        $aux = $fecha->format('Y-m-d');
        //dump($unUsuario);
        $response = [
            'error' => false,
            'id' => $unUsuario->getId()
        ];
        return new Response(json_encode($response));
    }

    #[Route('/eliminarUsuario', name: 'eliminarUsuario')]
    public function eliminarUsuario(Request $request): Response
    {
        $em = $this->entityManager;
        $usuario_repo = $this->entityManager->getRepository(Usuario::class);

        //$unUsuario = new Usuario();
        $unUsuario = $usuario_repo->find($request->request->get('id'));
        //var_dump($unUsuario);exit;
        $em->remove($unUsuario);
        $em->flush();
        return $this->redirect($this->generateUrl('listadoUsuario'));
    }


/* public function eliminarUsuario(Usuario $unUsuario)
    {
        $em = $this->entityManager;
        $em->remove($unUsuario);
        $em->flush();
    return $this->redirect($this->generateUrl('listadoUsuario'));
    }*/
}