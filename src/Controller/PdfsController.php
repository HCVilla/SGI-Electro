<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\Constraints\DateTime;

// Include Dompdf required namespaces
use Dompdf\Dompdf;
use Dompdf\Options;
use dompdf\autoload;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;

use App\Entity\Direccion;
use App\Entity\Cliente;
use App\Entity\Telefono;
use App\Entity\Usuario;
use App\Entity\DetalleHora;
use App\Entity\SubdivisionCliente;
use App\Entity\Resumen;
use App\Entity\Entrada;

class PdfsController extends AbstractController
{
    private EntityManagerInterface $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    #[Route('/pdfs', name: 'pdfs')]
    public function index(): Response
    {
        return $this->redirectToRoute('home');
    }

    #[Route('/miPdf', name: 'miPdf')]
    public function miPdf(): Response
    {
        // Configure Dompdf according to your needs
        $pdfOptions = new Options();
        $pdfOptions->set('defaultFont', 'Arial');

        // Instantiate Dompdf with our options
        $dompdf = new Dompdf($pdfOptions);

        //$header = $this->renderView('pdfs/header.html.twig');
        // Retrieve the HTML generated in our twig file
        $html = $this->renderView('pdfs/miPdf.html.twig', [
            'title' => "Welcome to our PDF Test"
        ]);


        $html = '<html>
            <head>
            <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
            <title>Ejemplo de Documento en PDF.</title>
            </head>
            <body>

            <h2>¿Que es DOMPDF?</h2>

            <p>Dompdf es una herramienta que permite leer un documento HTML y convertirlo a PDF. El objetivo de esta 
            herramienta no es crear un documento estéticamente profesional y personalizado, sino permitir con el mismo
            documento HTML generar un documento PDF para que el usuario lo pueda descargar más facilmente.</p>

            </body>
        </html>';

        // Load HTML to Dompdf
        $dompdf->loadHtml($html);

        // (Optional) Setup the paper size and orientation 'portrait' or 'portrait'
        $dompdf->setPaper('A4', 'portrait');

        // Render the HTML as PDF
        $dompdf->render();

        // Output the generated PDF to Browser (force download)
        $dompdf->stream("mypdf.pdf", [
            "Attachment" => true
        ]);

        return new Response();
    }

    #[Route('/listadoClientePdf', name: 'listadoClientePdf')]
    public function listadoClientePdf(Request $request): Response
    {
        $unCliente = new Cliente();
        $unResumen = new Resumen();

        $fecha_inicio = \DateTime::createFromFormat('!Y-m-d', (string) $request->query->get('fecha1', ''));
        $fecha_fin = \DateTime::createFromFormat('!Y-m-d', (string) $request->query->get('fecha2', ''));

        if (!$fecha_inicio || !$fecha_fin) {
            return $this->redirectToRoute('informeClienteHorasForm');
        }

        $fecha_resumen = \DateTime::createFromFormat('!Y-m-d', (string) $request->query->get('fecha_resumen', ''));
        if (!$fecha_resumen) {
            $fecha_resumen = $fecha_fin;
        }

        $cliente_id = (int) $request->query->get('cliente_id');

        $em = $this->entityManager;
        $cliente_repo = $this->entityManager->getRepository(Cliente::class);

        $clientes = $cliente_repo->findAll();
        $unCliente = $cliente_repo->find($cliente_id);

        if (!$unCliente) {
            return $this->redirectToRoute('informeClienteHorasForm');
        }

        $fecha_inicio = $fecha_inicio->format('Y-m-d');
        $fecha_fin = $fecha_fin->format('Y-m-d');
        //echo $fecha_inicio.$fecha_fin.$cliente_id;


        //var_dump($unCliente->getSubdivisiones());exit;
        /*si posee mas de un sector se pone VARIOS en el pdf sino el responsable del sector*/
        $sector = '';
        if (count($unCliente->getSubdivisiones()) > 0):
            $sector = 'VARIOS';
        else:
            $sector = $unCliente->getSubdivisiones()[0]->getResponsable();
        endif;
        /***busco si ya existe el resumen ***/
        $query = $em->createQuery(
            'SELECT r
                FROM App\Entity\Resumen r
                WHERE  r.cliente = :cliente
                AND r.fechaInicio = :fecha1
                AND r.fechaFin = :fecha2
                ORDER BY r.creado ASC'
        );
        $query->setParameters([
            'cliente' => $cliente_id,
            'fecha1' => $fecha_inicio,
            'fecha2' => $fecha_fin,
        ]);
        $resumen = $query->getResult();

        //dump($resumenes); exit.

        if (count($resumen) == 0):
            /*genero un resumen de cuenta nuevo , obtengo el ultimo valor y le sumo 1*/
            $resumenesCliente = $unCliente->getResumenes();
            //var_dump($resumenesCliente[0]);exit.

            if ($resumenesCliente[0] <> null):
                $unResumen->setNroResumen($resumenesCliente[count($resumenesCliente) - 1]->getNroResumen() + 1);
            else:
                $unResumen->setNroResumen(1);
            endif;
            $fechaaux = new \DateTime();
            $fecha_inicio_resumen = $fechaaux::createFromFormat('Y-m-d', $fecha_inicio);
            $fecha_fin_resumen = $fechaaux::createFromFormat('Y-m-d', $fecha_fin);

            $unResumen->setFechaInicio($fecha_inicio_resumen);
            $unResumen->setFechaFin($fecha_fin_resumen);

            /*localizo el ultimo resumen generado para el cliente*/

            $unResumen->setCreado(Resumen::nowInBusinessTimezone());
            $unResumen->setCliente($unCliente);

            $em->persist($unResumen);
            $em->flush();
//echo count($resumenesCliente);
        else:
            $unResumen = $resumen[0];
        endif;


        $query = $em->createQuery(
            'SELECT d
                FROM App\Entity\DetalleHora d
                WHERE  d.cliente = :cliente
                AND d.creado >= :fecha1
                AND d.creado <= :fecha2
                ORDER BY d.creado ASC'
        );
        $query->setParameters([
            'fecha1' => $fecha_inicio,
            'fecha2' => $fecha_fin,
            'cliente' => $cliente_id,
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
            'fecha1' => $fecha_inicio,
            'fecha2' => $fecha_fin,
            'cliente' => $cliente_id,
        ]);

        $gastosTotal = $query->getResult();

//            foreach ($gastosTotal as $g):
//                $date = date_format($g->getFechaGasto(), 'd/m/Y');
//                var_dump($date).'gasto#######################################<br>';
//                var_dump($g->getSubdivisionCliente()->getNombre());
//                exit;
//            endforeach.


        /***subdivisiones del cliente***/
        $query = $em->createQuery(
            'SELECT s
                FROM App\Entity\SubdivisionCliente s
                WHERE  s.cliente = :cliente
                ORDER BY s.creado ASC'
        );
        $query->setParameters([
            'cliente' => $cliente_id,
        ]);
        $secciones = $query->getResult();


        /***entradas o anticipo de dinero del cliente***/
        $query = $em->createQuery(
            'SELECT e
                FROM App\Entity\Entrada e
                WHERE  e.cliente = :cliente
                AND e.fechaEntrada >= :fecha1
                AND e.fechaEntrada <= :fecha2
                ORDER BY e.creado ASC'
        );
        $query->setParameters([
            'cliente' => $cliente_id,
            'fecha1' => $fecha_inicio,
            'fecha2' => $fecha_fin,
        ]);
        $entradas = $query->getResult();

//            dump($entradas); exit.


        $montoEntradas = 0;
        foreach ($entradas as $entrada):
            $montoEntradas = $montoEntradas + $entrada->getMonto();
        endforeach;
//            dump($montoEntradas);exit.


//            foreach ($secciones as $sec):
//                dump($sec->getNombre());
//                $aux[]= $aux['{$sec->getId()}'];
//            endforeach.

//            dump($gastosTotal);
//            dump($totalHorasCliente);exit.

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
//            foreach ($conj as $c):
//                foreach ($gastosTotal as $g):
//                    if ($c['seccion'] == $g->getSubdivisionCliente()->getNombre()):
//                        $aux = ['detalle' => ['tipo' => 'Gasto', 'det' => $g]];
//                        $conj[$i]['detalle'][] = $aux;
//                    endif.
//                endforeach.
//                    $i = $i++;
//            endforeach.

//            
//            foreach ($conj as $c):
//                $aux = $c['detalle'];
//                 foreach ($aux as $a):
//                     echo '**************';
//                 var_dump($a['detalle']['det']); exit;
//                 endforeach.
//                
//            endforeach.

// Configure Dompdf according to your needs
        // Los informes con muchos registros necesitan más memoria que el límite por defecto.
        @ini_set('memory_limit', '512M');
        @set_time_limit(300);

        $pdfOptions = new Options();
        $pdfOptions->set('defaultFont', 'Arial');

// Instantiate Dompdf with our options
        $dompdf = new Dompdf($pdfOptions);


        // Retrieve the HTML generated in our twig file
        $html = $this->renderView('pdfs/listadoClientePdfs.html.twig', [
            'clientes' => $clientes,
            'Conj_por_secciones' => $conj,
            'gastos' => $gastosTotal,
            'cliente' => $unCliente,
            'sector' => $sector,
            'nroresumen' => $unResumen->getNroResumen(),
            'entradas' => $entradas,
            'montoentradas' => $montoEntradas,
            'fecha_inicio' => $fecha_inicio,
            'fecha_fin' => $fecha_fin,
            'fecha_actual' => $fecha_resumen->format('d/m/Y')
        ]);

// Load HTML to Dompdf
        $dompdf->loadHtml($html, 'UTF-8');

// (Optional) Setup the paper size and orientation 'portrait' or 'portrait'
        $dompdf->setPaper('A4', 'portrait');

// Render the HTML as PDF
        $dompdf->render();

        // Pie de página "Página X de Y". Dompdf no resuelve counter(pages) en
        // CSS sobre elementos fijos (siempre devuelve 0), por eso lo dibujamos
        // con la API del canvas, que conoce el total real de páginas.
        $canvas = $dompdf->getCanvas();
        $fontMetrics = $dompdf->getFontMetrics();
        $footerFont = $fontMetrics->getFont('Helvetica', 'normal');
        $footerSize = 8;
        $footerColor = [0.39, 0.45, 0.55];
        $canvas->page_script(function (int $pageNumber, int $pageCount, $canvas, $fontMetrics) use ($footerFont, $footerSize, $footerColor) {
            $text = sprintf('Página %d de %d', $pageNumber, $pageCount);
            $textWidth = $fontMetrics->getTextWidth($text, $footerFont, $footerSize);
            $x = $canvas->get_width() - $textWidth - 19; // ~25px de margen derecho
            $y = $canvas->get_height() - 20;
            $canvas->text($x, $y, $text, $footerFont, $footerSize, $footerColor);
        });

// Devolver el PDF como respuesta de Symfony (descarga limpia y sin doble salida)
        return new Response($dompdf->output(), Response::HTTP_OK, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="resumen-cliente-' . $unResumen->getNroResumen() . '.pdf"',
        ]);
    }
}