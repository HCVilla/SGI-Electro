<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;

use App\Entity\Direccion;
use App\Entity\Cliente;
use App\Entity\Telefono;
use App\Entity\Usuario;
use App\Entity\DetalleHora;
use App\Entity\SubdivisionCliente;
use App\Entity\Gasto;


use App\Form\ClienteForm;
use App\Form\RegisterType;
use App\Form\DireccionForm;
use App\Form\SubdivisionForm;
use App\Form\DetalleHoraForm;

use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;
use Symfony\Component\Security\Core\Exception\BadCredentialsException;
use Symfony\Component\Security\Core\User\UserInterface;
use Doctrine\ORM\EntityManagerInterface;

class ClienteController extends AbstractController
{
    private EntityManagerInterface $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    #[Route('/cliente', name: 'cliente')]
    #[Route('/inicioCliente', name: 'inicioCliente')]
    public function index(): Response
    {
        return $this->redirectToRoute('listadoCliente');
    }

    #[Route('/registroCliente', name: 'registroCliente')]
    public function registroCliente(Request $request, UserInterface $user): Response
    {
        $cliente = new Cliente();

        $form = $this->createForm(ClienteForm::class, $cliente);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $cliente->setCreado(new \DateTime('now'));
            $cliente->setUsuario($user);

            $em = $this->entityManager;
            $em->persist($cliente);
            $em->flush();

            $this->addFlash('success', 'Cliente creado correctamente.');

            /*return $this->redirect($this->generateUrl(detalle_cliente, ['id'=>cliente->getId()]))*/
            return $this->redirectToRoute('listadoCliente');
        }

        return $this->render('cliente/registroCliente.html.twig', [
            'form' => $form->createView()
        ]);
    }

    #[Route('/listadoCliente', name: 'listadoCliente')]
    public function listadoCliente(): Response
    {
        $em = $this->entityManager;
        $cliente_repo = $this->entityManager->getRepository(Cliente::class);

        $clientes = $cliente_repo->findAll();


        return $this->render('cliente/listadoCliente.html.twig', [
            'clientes' => $clientes,
        ]);
    }


    /*metodos json*/

    #[Route('/jsonVerCliente', name: 'jsonVerCliente')]
    public function jsonVerCliente(Request $request): Response
    {
        //var_dump($request);    
        //dump($request); exit;   
        $em = $this->entityManager;
        $cliente_repo = $this->entityManager->getRepository(Cliente::class);

        $unCliente = $cliente_repo->find($request->request->get('id'));
        //$response = new JsonResponse();
        //$response->setStatusCode(200);
        //var_dump($unUsuario); exit();
        $fecha = $unCliente->getCreado();
        $aux = $fecha->format('Y-m-d');
        dump($aux);
        $response = [
            'error' => false,
            'id' => $unCliente->getId(),
            'nombre' => $unCliente->getNombre(),
            'apellido' => $unCliente->getApellido(),
            'email' => $unCliente->getEmail(),
            'dia' => $aux
        ];
        return new Response(json_encode($response));
    }

    #[Route('/jsonEditarCliente', name: 'jsonEditarCliente')]
    public function jsonEditarCliente(Request $request): Response
    {
        $em = $this->entityManager;
        $cliente_repo = $this->entityManager->getRepository(Cliente::class);

        $unCliente = $cliente_repo->find($request->request->get('id'));

        $fecha = $unCliente->getCreado();
        $aux = $fecha->format('Y-m-d');
        //dump($unUsuario);
        $response = [
            'error' => false,
            'id' => $unCliente->getId(),
            'nombre' => $unCliente->getNombre(),
            'apellido' => $unCliente->getApellido(),
            'email' => $unCliente->getEmail(),
            'dia' => $aux,
            'unCliente' => $unCliente
        ];
        return new Response(json_encode($response));
    }

    #[Route('/editarCliente', name: 'editarCliente')]
    public function editarCliente(Request $request): Response
    {
        $em = $this->entityManager;
        $cliente_repo = $this->entityManager->getRepository(Cliente::class);

        $unCliente = $cliente_repo->find($request->request->get('id'));
        //var_dump($request->request);exit;
        $unCliente->setNombre($request->request->get('nombre_edit'));
        $unCliente->setApellido($request->request->get('apellido_edit'));
        $unCliente->setEmail($request->request->get('email_edit'));
        //$unCliente->setUsername($request->request->get('username_edit'));

        //var_dump($unUsuario);exit;
        $em = $this->entityManager;
        $em->persist($unCliente);
        $em->flush();

        return $this->redirect($this->generateUrl('listadoCliente'));
    }


    #[Route('/jsonAgregarTelefonos', name: 'jsonAgregarTelefonos')]
    public function jsonAgregarTelefonos(Request $request): Response
    {
        $em = $this->entityManager;
        $cliente_repo = $this->entityManager->getRepository(Cliente::class);

        $unCliente = $cliente_repo->find($request->request->get('id'));

        $fecha = $unCliente->getCreado();
        $aux = $fecha->format('Y-m-d');
        //dump($unUsuario);

        $telefonosArreglo = $unCliente->getTelefonos();
        $nroCelular = '';
        $nroFijo = '';
        $idNroFijo = '';
        $idCelular = '';
        if (count($telefonosArreglo)):
            foreach ($telefonosArreglo as $telefono):
                //dump($telefono);
                if ($telefono->getTipo() == 'FIJO'):
                    $nroCelular = $telefono->getNro();
                    $idCelular = $telefono->getId();
                elseif ($telefono->getTipo() == 'CELULAR'):
                    $nroFijo = $telefono->getNro();
                    $idNroFijo = $telefono->getId();
                endif;
            endforeach;
        endif;

        $response = [
            'error' => false,
            'id' => $unCliente->getId(),
            'telefono' => $nroFijo,
            'celular' => $nroCelular,
            'idFijo' => $idNroFijo,
            'idCelu' => $idCelular

        ];
        return new Response(json_encode($response));
    }

    #[Route('/agregarTelefonos', name: 'agregarTelefonos')]
    public function agregarTelefonos(Request $request): Response
    {
        $em = $this->entityManager;
        $cliente_repo = $this->entityManager->getRepository(Cliente::class);

        $unCliente = $cliente_repo->find($request->request->get('id'));


        if ($request->request->get('telefono_fijo_nro') <> ''):
            $telefono_repo = $this->entityManager->getRepository(Telefono::class);
            $unTelefonoAux = $telefono_repo->find($request->request->get('id_fijo'));
            if ($unTelefonoAux):
                $unTelefonoAux->setNro($request->request->get('telefono_fijo_nro'));
                $em = $this->entityManager;
                $em->persist($unTelefonoAux);
                $em->flush();
            else:
                $unTelefono = new Telefono();
                $unTelefono->setCliente($unCliente);
                $unTelefono->setCreado(new \DateTime('now'));
                $unTelefono->setNro($request->request->get('telefono_fijo_nro'));
                $unTelefono->setTipo('FIJO');
                $em = $this->entityManager;
                $em->persist($unTelefono);
                $em->flush();
            endif;


        endif;
        if ($request->request->get('celular_nro') <> ''):
            $telefono_repo = $this->entityManager->getRepository(Telefono::class);
            $unTelefonoAux = $telefono_repo->find($request->request->get('id_celu'));
            if ($unTelefonoAux):
                $unTelefonoAux->setNro($request->request->get('celular_nro'));
                $em = $this->entityManager;
                $em->persist($unTelefonoAux);
                $em->flush();
            else:
                $unTelefono = new Telefono();
                $unTelefono->setCliente($unCliente);
                $unTelefono->setCreado(new \DateTime('now'));
                $unTelefono->setNro($request->request->get('celular_nro'));
                $unTelefono->setTipo('CELULAR');
                $em = $this->entityManager;
                $em->persist($unTelefono);
                $em->flush();
            endif;

        endif;

        return $this->redirect($this->generateUrl('listadoCliente'));
    }


    #[Route('/jsonEliminarCliente', name: 'jsonEliminarCliente')]
    public function jsonEliminarCliente(Request $request): Response
    {
        $em = $this->entityManager;
        $cliente_repo = $this->entityManager->getRepository(Cliente::class);

        $unCliente = $cliente_repo->find($request->request->get('id'));

        $fecha = $unCliente->getCreado();
        $aux = $fecha->format('Y-m-d');
        //dump($unUsuario);
        $response = [
            'error' => false,
            'id' => $unCliente->getId()
        ];
        return new Response(json_encode($response));
    }

    #[Route('/eliminarCliente', name: 'eliminarCliente')]
    public function eliminarCliente(Request $request): Response
    {
        $em = $this->entityManager;
        $cliente_repo = $this->entityManager->getRepository(Cliente::class);

        $unCliente = $cliente_repo->find($request->request->get('id'));
//        dump($request->request->get('id'));
//        dump($unCliente);exit;
        $em->remove($unCliente);
        $em->flush();
        return $this->redirect($this->generateUrl('listadoCliente'));
    }


    #[Route('/agregarDireccion', name: 'agregarDireccion')]
    public function agregarDireccion(Request $request, UserInterface $user, AuthenticationUtils $autenticacion): Response
    {
        $em = $this->entityManager;
        $cliente_repo = $this->entityManager->getRepository(Cliente::class);

        /*//Recoger GET
        $var=$request->query->get("page");
        var_dump("GET:".$var);
         
        //Recoger POST
        $var=$request->request->get("page");
        var_dump("POST:".$var);       

        die();*/

        $unCliente = $cliente_repo->find($request->query->get("id"));

        $direcciones = $unCliente->getDirecciones();

        $unaDireccionAux = new Direccion();
        if (count($direcciones)):
            foreach ($direcciones as $direccion):
                $direccionNombreCalle = $direccion->getCalle();
                $unaDireccionAux = $direccion;
            endforeach;
        else:
            $direccionNombreCalle = '';
        endif;
        $direccion = new Direccion();

        $form = $this->createForm(DireccionForm::class, $direccion);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $direccion->setCreado(new \DateTime('now'));
            $direccion->setCliente($unCliente);
            $em->persist($direccion);
            $em->flush();
            /*return $this->redirect($this->generateUrl(detalle_cliente, ['id'=>cliente->getId()]))*/
            return $this->redirectToRoute('listadoCliente');
        }

        return $this->render('cliente/registroDireccionCliente.html.twig', [
            'form' => $form->createView(),
            'usuario_nombre' => $unCliente->getNombre(),
            'usuario_apellido' => $unCliente->getApellido(),
            'direccion_nombre' => $direccionNombreCalle,
            'direcciones' => $direcciones

        ]);    

    }

    #[Route('/agregarSubdivision', name: 'agregarSubdivision')]
    public function agregarSubdivision(Request $request, UserInterface $user): Response
    {
        /*//Recoger GET
        $var=$request->query->get("page");
        var_dump("GET:".$var);
         
        //Recoger POST*/
//        $var=$request->request->get("page");
//        var_dump("POST:".$var);       
// 
//        die();
        $em = $this->entityManager;
        $cliente_repo = $this->entityManager->getRepository(Cliente::class);
        $unCliente = $cliente_repo->find($request->query->get("id"));

//        
//        $unaDireccionAux = new Direccion();
//        if (count($direcciones)):
//            foreach ($direcciones as $direccion):
//                $direccionNombreCalle = $direccion->getCalle();
//                $unaDireccionAux = $direccion;
//            endforeach;
//            else:
//                $direccionNombreCalle = '';
//        endif;

        if (count($unCliente->getSubdivisiones())):
            $subdivisionesCliente = $unCliente->getSubdivisiones();
        else:
            $subdivisionesCliente = '';
        endif;

//        dump($unaSubdivision); exit.

        $subdivision = new SubdivisionCliente();

        $form = $this->createForm(SubdivisionForm::class, $subdivision);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
//             $var=$request->request->get("page");
//            dump("POST:".$var);       
//            dump($subdivision);
//            die();
            $subdivision->setCreado(new \DateTime('now'));
            $subdivision->setCliente($unCliente);
            $em->persist($subdivision);
            $em->flush();
            /*return $this->redirect($this->generateUrl(detalle_cliente, ['id'=>cliente->getId()]))*/
            return $this->redirectToRoute('listadoCliente');
        }

        return $this->render('cliente/registroSubdivisionCliente.html.twig', [
            'form' => $form->createView(),
            'usuario_nombre' => $unCliente->getNombre(),
            'usuario_apellido' => $unCliente->getApellido(),
            'subdivisionesCliente' => $subdivisionesCliente,
            'cliente' => $unCliente
        ]);    

    }

    #[Route('/jsonEditarSubdivision', name: 'jsonEditarSubdivision')]
    public function jsonEditarSubdivision(Request $request): Response
    {

        $em = $this->entityManager;
        $subdivision_repo = $this->entityManager->getRepository(SubdivisionCliente::class);

        $unaSubdivision = $subdivision_repo->find($request->request->get('id'));

        $fecha = $unaSubdivision->getCreado();
        $aux = $fecha->format('Y-m-d');

//        $usuario_repo = $this->entityManager->getRepository(Usuario::class);
//        $unUsuario = $usuario_repo->find($request->request->get("id_usuario"));
        //dump($unUsuario);
        $response = [
            'error' => false,
            'id' => $unaSubdivision->getId(),
//            'id_usuario' => $unUsuario->getId(),
            'nombre' => $unaSubdivision->getNombre(),
            'detalle' => $unaSubdivision->getDetalle(),
            'responsable' => $unaSubdivision->getResponsable()
        ];
        return new Response(json_encode($response));
    }

    #[Route('/editarSubdivision', name: 'editarSubdivision')]
    public function editarSubdivision(Request $request): Response
    {
        $em = $this->entityManager;
        $subdivision_repo = $this->entityManager->getRepository(SubdivisionCliente::class);

        $cliente_repo = $this->entityManager->getRepository(Cliente::class);
        $unCliente = $cliente_repo->find($request->request->get("id_cliente"));

        if (count($unCliente->getSubdivisiones())):
            $subdivisionesCliente = $unCliente->getSubdivisiones();
        else:
            $subdivisionesCliente = '';
        endif;

//        $unUsuario = new Usuario();
        $unaSubdivision = $subdivision_repo->find($request->request->get('id'));
        //var_dump($unUsuario);exit;
        $unaSubdivision->setNombre($request->request->get('nombre_edit'));
        $unaSubdivision->setDetalle($request->request->get('detalle_edit'));
        $unaSubdivision->setResponsable($request->request->get('responsable_edit'));

        //var_dump($unUsuario);exit;
        $em = $this->entityManager;
        $em->persist($unaSubdivision);
        $em->flush();

        $subdivision = new SubdivisionCliente();
        $form = $this->createForm(SubdivisionForm::class, $subdivision);
        $form->handleRequest($request);

        return $this->render('cliente/registroSubdivisionCliente.html.twig', [
            'form' => $form->createView(),
            'usuario_nombre' => $unCliente->getNombre(),
            'usuario_apellido' => $unCliente->getApellido(),
            'subdivisionesCliente' => $subdivisionesCliente,
            'cliente' => $unCliente
        ]);
    }

    #[Route('/eliminarSubdivision', name: 'eliminarSubdivision')]
    public function eliminarSubdivision(Request $request): Response
    {
        $em = $this->entityManager;
        $subdivision_repo = $this->entityManager->getRepository(SubdivisionCliente::class);
        $unaSubdivision = $subdivision_repo->find($request->query->get('id'));
        $cliente_repo = $this->entityManager->getRepository(Cliente::class);
        $unCliente = $cliente_repo->find($request->query->get("idcliente"));


//        dump($request->request->get('id'));
//        dump($unCliente);exit;
        $em->remove($unaSubdivision);
        $em->flush();

        if (count($unCliente->getSubdivisiones())):
            $subdivisionesCliente = $unCliente->getSubdivisiones();
        else:
            $subdivisionesCliente = '';
        endif;

        $subdivision = new SubdivisionCliente();

        $form = $this->createForm(SubdivisionForm::class, $subdivision);
        $form->handleRequest($request);
        return $this->render('cliente/registroSubdivisionCliente.html.twig', [
            'form' => $form->createView(),
            'usuario_nombre' => $unCliente->getNombre(),
            'usuario_apellido' => $unCliente->getApellido(),
            'subdivisionesCliente' => $subdivisionesCliente,
            'cliente' => $unCliente
        ]);  
    }

    #[Route('/jsonBorrarGastoCliente', name: 'jsonBorrarGastoCliente')]
    public function jsonBorrarGastoCliente(Request $request): Response
    {
        $em = $this->entityManager;
        $gasto_repo = $this->entityManager->getRepository(Gasto::class);

        $gastoCliente = $gasto_repo->find($request->request->get('id'));

        $fecha = $gastoCliente->getCreado();
        $aux = $fecha->format('Y-m-d');
        //dump($request->request->get("id_cliente"));exit;
        $response = [
            'error' => false,
            'id' => $gastoCliente->getId(),
            'id_cliente' => $request->request->get("id_cliente")
        ];
        return new Response(json_encode($response));
    }

    #[Route('/eliminarGastoCliente', name: 'eliminarGastoCliente')]
    public function eliminarGastoCliente(Request $request): Response
    {
        $em = $this->entityManager;
        $gasto_repo = $this->entityManager->getRepository(Gasto::class);

        //$unUsuario = new Usuario();
        $gastoCliente = $gasto_repo->find($request->request->get('id'));
        //var_dump($unUsuario);exit;
        $em->remove($gastoCliente);
        $em->flush();

        $cliente_repo = $this->entityManager->getRepository(Cliente::class);
        $unCliente = $cliente_repo->find($request->request->get("id_cliente"));
        $allGastos = $unCliente->getGastos();

        return $this->render('gastos/gastosPorCliente.html.twig', [
            'gastos' => $allGastos,
            'cliente' => $unCliente
        ]);
    }
}