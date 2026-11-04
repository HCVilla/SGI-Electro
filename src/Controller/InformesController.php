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
use App\Entity\ValorHora;
use App\Entity\Entrada;


use App\Form\ClienteForm;
use App\Form\RegisterType;
use App\Form\DireccionForm;
use App\Form\SubdivisionForm;
use App\Form\DetalleHoraForm;

use App\Entity\DetalleHoraRepository;

use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;
use Symfony\Component\Security\Core\Exception\BadCredentialsException;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Validator\Constraints\DateTime;


use Symfony\Component\Serializer\Normalizer\DateTimeNormalizer;
use Symfony\Component\Serializer\Serializer;


class InformesController extends AbstractController
{
    private EntityManagerInterface $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    #[Route('/informes', name: 'informes')]
    public function index(): Response
    {
        return $this->render('informes/index.html.twig', [
            'controller_name' => 'InformesController',
        ]);
    }

//           public function dateSort($a, $b) {
//            $dateA = strtotime($a['creado']);
//            $dateB = strtotime($b['creado']);
//            return ($dateA - $dateB);
//        }

    #[Route('/informeClienteHorasForm', name: 'informeClienteHorasForm')]
    public function informeClienteHorasForm(Request $request): Response
    {

        function dateSort($a, $b): int
        {
            $dateA = strtotime($a['creado']);
            $dateB = strtotime($b['creado']);
            return ($dateA - $dateB);
        }
        $combinedArray = new ArrayCollection();
        $em = $this->entityManager;
        $cliente_repo = $this->entityManager->getRepository(Cliente::class);
        $totalHorasCliente = 0;
        $unCliente = '';
        //$detalleHora_repo = $this->entityManager->getRepository(DetalleHora::class);
        //$detalleHora_repo_repo = $this->entityManager->getRepository(DetalleHoraRepository::class);

        $clientes = $cliente_repo->findAll();
        if ($request->isMethod('POST')) {
            $data = $request->request->all();

            //dump($data); echo $data['detalle_hora_form_usuario'];
            $unCliente = $cliente_repo->find($data['informe_horas_cliente_form_cliente']);
            //$totalHorasCliente = $detalleHora_repo->findByHorasClientePorFecha($data['informe_horas_cliente_form_fecha1'],$data['informe_horas_cliente_form_fecha2'],$data['informe_horas_cliente_form_cliente']);


            //$serializer = new Serializer(array(new DateTimeNormalizer()));

            //$dateAsString = $serializer->normalize(new \DateTime($fecha1));

            $em = $this->entityManager;
            $serializer = new Serializer([new DateTimeNormalizer()]);
            $fecha1 = $data['informe_horas_cliente_form_fecha1'];
            $fecha2 = $data['informe_horas_cliente_form_fecha2'];
            $cliente = $data['informe_horas_cliente_form_cliente'];

            $fecha1_valor = $fecha1;
            $fecha2_valor = $fecha2;

            // Fecha a la que pertenece el resumen (no necesariamente la fecha de hoy).
            $fecha_resumen_dt = \DateTime::createFromFormat('!d/m/Y', $data['informe_horas_cliente_form_fecha_resumen'] ?? '');
            if (!$fecha_resumen_dt) {
                $fecha_resumen_dt = \DateTime::createFromFormat('!d/m/Y', $fecha2);
            }
            if (!$fecha_resumen_dt) {
                $fecha_resumen_dt = new \DateTime();
            }
            $fecha_resumen = $fecha_resumen_dt->format('Y-m-d');
            $fecha_resumen_valor = $fecha_resumen_dt->format('d/m/Y');

//            dump($fecha1);
//dump($fecha2);exit.

            $fechaaux = new \DateTime();
            $fecha1 = $fechaaux::createFromFormat('d/m/Y', $fecha1);
            $fecha2 = $fechaaux::createFromFormat('d/m/Y', $fecha2);

            $fecha1 = date_format($fecha1, 'Y-m-d');
            $fecha2 = date_format($fecha2, 'Y-m-d');

//            $fecha1 = $fechaaux::createFromFormat('Y-m-d H:i:s',$fecha1);

//            $fecha1 = $serializer->normalize(
//                    new \DateTime($fecha1), null, array(DateTimeNormalizer::FORMAT_KEY => 'm/d/Y')
//            );

//            $fecha2 = $serializer->normalize(
//                    new \DateTime($fecha2), null, array(DateTimeNormalizer::FORMAT_KEY => 'm/d/Y')
//            );
            //dump($fecha1);exit;
//            $fecha1 = $serializer->denormalize($fecha1, \DateTime::class);
//            $fecha2 = $serializer->denormalize($fecha2, \DateTime::class);


            $query = $em->createQuery(
                'SELECT d
                FROM App\Entity\DetalleHora d

                WHERE  d.cliente = :cliente
                AND d.creado >= :fecha1
                AND d.creado <= :fecha2


                ORDER BY d.creado ASC'
            );
            $query->setParameters([
                'fecha1' => $fecha1,
                'fecha2' => $fecha2,
                'cliente' => $cliente,
            ]);
            //dump($query); exit;
            $totalHorasCliente = $query->getResult();

            $query = $em->createQuery(
                'SELECT g
                FROM App\Entity\Gasto g
                WHERE  g.cliente = :cliente
                AND g.fechaGasto >= :fecha1
                AND g.fechaGasto <= :fecha2

                ORDER BY g.fechaGasto ASC'
            );
            $query->setParameters([
                'fecha1' => $fecha1,
                'fecha2' => $fecha2,
                'cliente' => $cliente,
            ]);

            $gastosTotal = $query->getResult();


            /***subdivisiones del cliente******************************************/
            $query = $em->createQuery(
                'SELECT s
                FROM App\Entity\SubdivisionCliente s
                WHERE  s.cliente = :cliente
                ORDER BY s.creado ASC'
            );
            $query->setParameters([
                'cliente' => $cliente,
            ]);
            $secciones = $query->getResult();
            $aux = [];
//            foreach ($secciones as $sec):
//                dump($sec->getNombre());
//                $aux[]= $aux['{$sec->getId()}'];
//            endforeach.

//            dump($gastosTotal);
//            dump($totalHorasCliente);exit.


            /***entradas del cliente****************************************************/
            $query = $em->createQuery(
                'SELECT e
                FROM App\Entity\Entrada e
                WHERE  e.cliente = :cliente
                AND e.fechaEntrada >= :fecha1
                AND e.fechaEntrada <= :fecha2
                ORDER BY e.fechaEntrada ASC'
            );
            $query->setParameters([
                'cliente' => $cliente,
                'fecha1' => $fecha1,
                'fecha2' => $fecha2,
            ]);
            $entradas = $query->getResult();
//dump($entradas);exit.
            /***entradas del cliente****************************************************/

//          en la variable conj genero un arreglo que contenga los detalle horas por secciones
            $conj = [];
            foreach ($secciones as $s):
                $conjunto = ['seccion' => '', 'detalle' => []];
                $conjunto['seccion'] = $s->getNombre();
                foreach ($totalHorasCliente as $t):
                    if ($s->getNombre() == $t->getSubdivision()->getNombre()):
                        $aux = ['detalle' => ['tipo' => 'Hora', 'det' => $t]];
                        $conjunto['detalle'][] = $aux;
                    endif;
                endforeach;
                $conj[] = $conjunto;
            endforeach;

//          en el mismo conjunto llamado conj cargo los gastos asociados a cada seccion
//
//            $i = 0;
            foreach ($conj as $i => $c):
                foreach ($gastosTotal as $g):
                    if ($c['seccion'] == $g->getSubdivisionCliente()->getNombre()):
                        $aux = ['detalle' => ['tipo' => 'Gasto', 'det' => $g]];
                        $conj[$i]['detalle'][] = $aux;
                    endif;
                endforeach;
            endforeach;

//            dump($conj);exit.

            return $this->render('informes/informeHorasCliente.html.twig', [
                'clientes' => $clientes,
                'cliente' => $unCliente,
                'totalHorasCliente' => $totalHorasCliente,
                'gastos' => $gastosTotal,
                'secciones' => $unCliente->getSubdivisiones(),
                'Conj_por_secciones' => $conj,
                'fecha_1' => $fecha1,
                'fecha_2' => $fecha2,
                'fecha_resumen' => $fecha_resumen,
                'fecha1_valor' => $fecha1_valor,
                'fecha2_valor' => $fecha2_valor,
                'fecha_resumen_valor' => $fecha_resumen_valor,
                'entradas' => $entradas
            ]);

        }

        return $this->render('informes/informeHorasCliente.html.twig', [
            'clientes' => $clientes,
            'cliente' => $unCliente,
            'totalHorasCliente' => $totalHorasCliente,
            'fecha_resumen' => date('Y-m-d'),
            'fecha1_valor' => '',
            'fecha2_valor' => '',
            'fecha_resumen_valor' => '',

        ]);
    }

    #[Route('/informeBalanceForm', name: 'informeBalanceForm')]
    public function informeBalanceForm(Request $request): Response
    {


        $em = $this->entityManager;
        $valor_hora_repo = $this->entityManager->getRepository(ValorHora::class);
        $usuario_repo = $this->entityManager->getRepository(Usuario::class);
        $all_usuarios = $usuario_repo->findAll();

        if ($request->isMethod('POST')) {
            $data = $request->request->all();

            $fecha1 = $data['balance_form_fecha1'];
            $fecha2 = $data['balance_form_fecha2'];
            //$cliente = $data['informe_horas_cliente_form_cliente'].


            $fechaaux = new \DateTime();
            $fecha1 = $fechaaux::createFromFormat('d/m/Y', $fecha1);
            $fecha2 = $fechaaux::createFromFormat('d/m/Y', $fecha2);

            $fecha1 = date_format($fecha1, 'Y-m-d');
            $fecha2 = date_format($fecha2, 'Y-m-d');
//            dump($fecha1);
//dump($fecha2);exit.

/*************************gastos de todos los usuarios entre fecha********************************/
            $all_gastos_usuarios = [];
            $all_entrada_x_usuario = [];

            foreach ($all_usuarios as $usu):

                $query = $em->createQuery(
                    'SELECT g
                FROM App\Entity\Gasto g
                WHERE  g.usuario = :usuario
                AND g.fechaGasto >= :fecha1
                AND g.fechaGasto <= :fecha2
                ORDER BY g.fechaGasto ASC'
                );
                $query->setParameters([
                    'fecha1' => $fecha1,
                    'fecha2' => $fecha2,
                    'usuario' => $usu->getId(),
                ]);

                $gastos = $query->getResult();

                $usu_gasto = ['usuario' => $usu, 'detalle' => $gastos];
                $all_gastos_usuarios[] = $usu_gasto;

                $query = $em->createQuery(
                    'SELECT e
                FROM App\Entity\Entrada e
                WHERE  e.usuario = :usuario
                AND e.fechaEntrada >= :fecha1
                AND e.fechaEntrada <= :fecha2
                ORDER BY e.fechaEntrada ASC'
                );
                $query->setParameters([
                    'fecha1' => $fecha1,
                    'fecha2' => $fecha2,
                    'usuario' => $usu->getId(),
                ]);

                $entrada = $query->getResult();

                $usu_entrada = ['usuario' => $usu, 'detalle' => $entrada];
                $all_entrada_x_usuario[] = $usu_entrada;

            endforeach;
/************************Fin gastos de todos los usuarios entre fecha****************************/

/*************************horas trabajadas de todos los usuarios entre fecha************************************/
            $all_horas_usuarios = [];
            foreach ($all_usuarios as $usu):

//                $usu_valor_hora = $valor_hora_repo->findOneBy($usu_valor_hora);

                $query = $em->createQuery(
                    'SELECT d
                FROM App\Entity\DetalleHora d
                WHERE  d.usuario = :usuario
                AND d.creado >= :fecha1
                AND d.creado <= :fecha2
                ORDER BY d.creado ASC'
                );
                $query->setParameters([
                    'fecha1' => $fecha1,
                    'fecha2' => $fecha2,
                    'usuario' => $usu->getId(),
                ]);

                $horas = $query->getResult();

                /********************************/

                $query = $em->createQuery(
                    'SELECT MAX(vh.valor)
                FROM App\Entity\ValorHora vh
                WHERE  vh.usuario = :usuario'
                );
                $query->setParameters([
                    'usuario' => $usu->getId(),
                ]);

                $valor_hora = $query->getResult();

                $usu_horas = ['usuario' => $usu, 'valorhora' => $valor_hora[0][1] ?? null, 'detalle' => $horas];
                $all_horas_usuarios[] = $usu_horas;
//dump($valor_hora[0][1]);
            endforeach;

////            dump($all_horas_usuarios);exit.
//$array_todos = Array('fecha'=>'','hora_trabajo'=>array());
//foreach ($all_horas_usuarios as $detalle_usu):
//                $det_aux = $detalle_usu['detalle'];
//
//                foreach ($det_aux as $det):
//                    foreach ($array_todos as $a_t):
////                        dump($a_t);
////                        exit;
//                        if ($a_t == ""):
//                            $fecha_aux = $det->getCreado()->format('Y-m-d');
////                        dump($fecha_aux);exit;
//                            $agregar = ['fecha' => $fecha_aux, 'hora_trabajo' => $det['detalle']];
//                            $a_t[] = $agregar;
//                        else:
//                            if ($a_t['fecha'] == $det->getCreado()->format('Y-m-d')):
//                                $a_t['hora_trabajo'][] = $det['detalle'];
//                            else:
//                                $agregar = ['fecha' => $det->getCreado()->format('Y-m-d'), 'hora_trabajo' => $det['detalle']];
//                                $array_todos[] = $agregar;
//                            endif.
//                        endif.
//
//                    endforeach.
//
//                    //$result = $date->format('Y-m-d');
//                    //dump($date);
//                    /*                     * ******** */
//
//                endforeach.
//            endforeach.
//            dump($array_todos);
//    exit.
/*************************Fin horas trabajadas de todos los usuarios entre fecha********************************/

            return $this->render('informes/informeBalanceForm.html.twig', [
                'post' => true,
                'allgastos' => $all_gastos_usuarios,
                'allhoras' => $all_horas_usuarios,
                'allentradas' => $all_entrada_x_usuario,
                'fecha_inicio' => $fecha1,
                'fecha_fin' => $fecha2
            ]);
        }


        return $this->render('informes/informeBalanceForm.html.twig', [
            'post' => false
        ]);
    }


    #[Route('/balanceGeneral', name: 'balanceGeneral')]
    public function balanceGeneral(Request $request): Response
    {
        $data = $request->query->all();


        $fecha_inicio = $data['fecha_inicio'];
        $fecha_fin = $data['fecha_fin'];

        $em = $this->entityManager;
        $valor_hora_repo = $this->entityManager->getRepository(ValorHora::class);
        $usuario_repo = $this->entityManager->getRepository(Usuario::class);
        $all_usuarios = $usuario_repo->findAll();

        /*Busco los objetos Javier Y Franco*/
        $franco = $usuario_repo->find(9);
        $javier = $usuario_repo->find(10);
        /****************entradas Franco************************/
        $query = $em->createQuery(
            'SELECT SUM(e.monto)
                FROM App\Entity\Entrada e
                WHERE  e.usuario = :usuario
                AND e.fechaEntrada >= :fecha1
                AND e.fechaEntrada <= :fecha2
                ORDER BY e.fechaEntrada ASC'
        );
        $query->setParameters([
            'fecha1' => $fecha_inicio,
            'fecha2' => $fecha_fin,
            'usuario' => $franco->getId(),
        ]);

        $entradasFranco = $query->getResult();
/****************entradas Franco************************/

/****************entradas Javier************************/
        $query = $em->createQuery(
            'SELECT SUM(e.monto)
                FROM App\Entity\Entrada e
                WHERE  e.usuario = :usuario
                AND e.fechaEntrada >= :fecha1
                AND e.fechaEntrada <= :fecha2
                ORDER BY e.fechaEntrada ASC'
        );
        $query->setParameters([
            'fecha1' => $fecha_inicio,
            'fecha2' => $fecha_fin,
            'usuario' => $javier->getId(),
        ]);

        $entradasJavier = $query->getResult();
/****************entradas Javier************************/

/****************gastos Franco************************/

        $query = $em->createQuery(
            'SELECT SUM(g.monto)
                FROM App\Entity\Gasto g
                WHERE  g.usuario = :usuario
                AND g.fechaGasto >= :fecha1
                AND g.fechaGasto <= :fecha2
                ORDER BY g.fechaGasto ASC'
        );
        $query->setParameters([
            'fecha1' => $fecha_inicio,
            'fecha2' => $fecha_fin,
            'usuario' => $franco->getId(),
        ]);

        $gastosFranco = $query->getResult();
/****************gastos Franco************************/

/****************gastos Javier************************/

        $query = $em->createQuery(
            'SELECT SUM(g.monto)
                FROM App\Entity\Gasto g
                WHERE  g.usuario = :usuario
                AND g.fechaGasto >= :fecha1
                AND g.fechaGasto <= :fecha2
                ORDER BY g.fechaGasto ASC'
        );
        $query->setParameters([
            'fecha1' => $fecha_inicio,
            'fecha2' => $fecha_fin,
            'usuario' => $javier->getId(),
        ]);

        $gastosJavier = $query->getResult();
/****************gastos Javier************************/
//                dump($gastosJavier[0][1]);
//        exit;
        return $this->render('informes/informeBalanceMensual.html.twig', [
            'entradasFranco' => round($entradasFranco[0][1] ?? 0, 2),
            'entradasJavier' => round($entradasJavier[0][1] ?? 0, 2),
            'gastosFranco' => round($gastosFranco[0][1] ?? 0, 2),
            'gastosJavier' => round($gastosJavier[0][1] ?? 0, 2),
            'fecha_balance' => $fecha_inicio,
            'fecha_inicio' => $fecha_inicio,
            'fecha_fin' => $fecha_fin
        ]);
//        dump($gastosJavier);
//        exit;
    }
}