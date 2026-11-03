<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;

use App\Entity\Direccion;
use App\Entity\Cliente;
use App\Entity\Telefono;
use App\Entity\Usuario;
use App\Entity\DetalleHora;
use App\Entity\SubdivisionCliente;
use App\Entity\ValorHora;


use App\Form\ValorHoraForm;

class ValorHoraController extends AbstractController
{
    private EntityManagerInterface $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    #[Route('/valor/hora', name: 'valor_hora')]
    public function index(): Response
    {
        return $this->redirectToRoute('listadoUsuarioValorHora');
    }

    #[Route('/cargarValorHora', name: 'cargarValorHora')]
    public function cargarValorHora(Request $request): Response
    {
        $valorHora = new ValorHora();
        $form = $this->createForm(ValorHoraForm::class, $valorHora);

        $form->handleRequest($request);


        $em = $this->entityManager;
        $usuario_repo = $this->entityManager->getRepository(Usuario::class);
        $unUsuario = $usuario_repo->find($request->query->get("id"));
//        foreach ($subdivisionesCliente as $sub):
//            dump($sub);
//        endforeach.
//
//        dump($unCliente);exit.
        if ($form->isSubmitted() && $form->isValid()) {
            //$user->setRole('ROLE_USER');
            //dump($request); dump($request->query->get("id"));exit.
            $em = $this->entityManager;
            $usuario_repo = $this->entityManager->getRepository(Usuario::class);
            $unUsuario = $usuario_repo->find($request->query->get("id"));

//            dump($unUsuario);exit.
            $valorHora->setCreado(new \DateTime('now'));

            $valorHora->setUsuario($unUsuario);

            $em = $this->entityManager;
            $em->persist($valorHora);
            $em->flush();

            $usuarios = $usuario_repo->findAll();
            //$usuarios = $usuario_repo->findBy( array(), array('creado' => 'DESC') );

            return $this->render('usuario/listadoUsuarioValorHora.html.twig', [
                'usuarios' => $usuarios,
            ]);

//            return $this->redirectToRoute('cargarValorHora',[
//                'id' =>$request->query->get("id")
//            ]);
        }


        return $this->render('valor_hora/registroValorHora.html.twig', [
            'form' => $form->createView(),
            'usuario' => $unUsuario,
            'id' => $request->query->get("id")
        ]);
    }

    #[Route('/valoresPorUsuario', name: 'valoresPorUsuario')]
    public function valoresPorUsuario(Request $request): Response
    {
        $em = $this->entityManager;
        $usuario_repo = $this->entityManager->getRepository(Usuario::class);
        $unUsuario = $usuario_repo->find($request->query->get("id"));

        return $this->render('valor_hora/valoresHoraUsuario.html.twig', [
            'usuario' => $unUsuario,
            'valoresHora' => $unUsuario->getValoresHora()
        ]);
    }

    #[Route('/jsonEliminarValorHora', name: 'jsonEliminarValorHora')]
    public function jsonEliminarValorHora(Request $request): Response
    {


        $em = $this->entityManager;

        $usuario_repo = $this->entityManager->getRepository(Usuario::class);
        $unUsuario = $usuario_repo->find($request->request->get("id_usuario"));

        $valor_hora_repo = $this->entityManager->getRepository(ValorHora::class);

        $unValorHora = $valor_hora_repo->find($request->request->get('id'));

        $fecha = $unValorHora->getCreado();
        $aux = $fecha->format('Y-m-d');
        //dump($unUsuario);
        //dump($request); dump($request->query->get("id"));exit.
        $response = [
            'error' => false,
            'id' => $unValorHora->getId(),
            'id_usuario' => $unUsuario->getId(),
        ];
        return new Response(json_encode($response));
    }

    #[Route('/eliminarValorHora', name: 'eliminarValorHora')]
    public function eliminarValorHora(Request $request): Response
    {

        // dump($request); dump($request->query->get("id"));exit.
        $em = $this->entityManager;
        $valor_hora_repo = $this->entityManager->getRepository(ValorHora::class);

        //$unUsuario = new Usuario();
        $unValorHora = $valor_hora_repo->find($request->request->get('id'));
        //var_dump($unUsuario);exit.
        $em->remove($unValorHora);
        $em->flush();


        $usuario_repo = $this->entityManager->getRepository(Usuario::class);
        $unUsuario = $usuario_repo->find($request->request->get("id_usuario"));

        return $this->render('valor_hora/valoresHoraUsuario.html.twig', [
            'usuario' => $unUsuario,
            'valoresHora' => $unUsuario->getValoresHora()
        ]);
    }


}