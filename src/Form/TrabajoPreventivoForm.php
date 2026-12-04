<?php

namespace App\Form;

use App\Entity\Cliente;
use App\Entity\SubdivisionCliente;
use App\Entity\TrabajoPreventivo;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class TrabajoPreventivoForm extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('cliente', EntityType::class, [
                'class' => Cliente::class,
                'label' => 'Cliente',
                'choice_label' => static function (Cliente $cliente): string {
                    $nombre = trim(sprintf('%s %s', (string) $cliente->getNombre(), (string) $cliente->getApellido()));

                    return $nombre !== '' ? $nombre : 'Cliente #' . $cliente->getId();
                },
                'placeholder' => 'Seleccione un cliente',
                'required' => true,
                'attr' => ['class' => 'form-control'],
            ])
            ->add('subdivision', EntityType::class, [
                'class' => SubdivisionCliente::class,
                'label' => 'Área del cliente',
                'choice_label' => static function (SubdivisionCliente $subdivision): string {
                    return $subdivision->getNombre() ?: 'Área #' . $subdivision->getId();
                },
                'placeholder' => 'Seleccione un área',
                'required' => true,
                'query_builder' => static function ($repositorio) {
                    return $repositorio->createQueryBuilder('s')
                        ->andWhere('s.cliente IS NOT NULL')
                        ->orderBy('s.nombre', 'ASC');
                },
                'choice_attr' => static function (SubdivisionCliente $subdivision): array {
                    return ['data-cliente' => (string) ($subdivision->getCliente()?->getId() ?? '')];
                },
                'help' => 'Las áreas se filtran según el cliente seleccionado.',
                'attr' => ['class' => 'form-control'],
            ])
            ->add('fecha', DateType::class, [
                'label' => 'Fecha base',
                'widget' => 'single_text',
                'html5' => false,
                'format' => 'dd/MM/yyyy',
                'required' => true,
                'attr' => [
                    'class' => 'form-control js-datepicker',
                    'autocomplete' => 'off',
                    'placeholder' => 'dd/mm/aaaa',
                ],
            ])
            ->add('descripcion', TextareaType::class, [
                'label' => 'Descripción',
                'required' => true,
                'attr' => [
                    'rows' => 3,
                    'placeholder' => 'Detalle del trabajo preventivo a realizar',
                ],
            ])
            ->add('meses', IntegerType::class, [
                'label' => 'Avisar después de (meses)',
                'required' => true,
                'attr' => [
                    'min' => 1,
                    'max' => 120,
                    'placeholder' => 'Ej.: 6',
                ],
                'help' => 'El aviso se genera una sola vez, al cumplirse esta cantidad de meses desde la fecha base.',
            ])
            ->add('submit', SubmitType::class, [
                'label' => 'Guardar',
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => TrabajoPreventivo::class,
        ]);
    }
}
