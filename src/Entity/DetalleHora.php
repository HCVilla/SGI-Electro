<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Table(name: 'detalle_horas')]
#[ORM\Index(name: 'fk_detalle_horas_usuario', columns: ['usuario_id'])]
#[ORM\Index(name: 'fk_detalle_horas_subdivision_cliente', columns: ['subdivision_id'])]
#[ORM\Index(name: 'fk_detalle_horas_cliente', columns: ['cliente_id'])]
#[ORM\Entity]
class DetalleHora
{
    #[ORM\Column(name: 'id', type: 'integer', nullable: false)]
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'IDENTITY')]
    private ?int $id = null;

    #[ORM\Column(name: 'cant_horas', type: 'decimal', precision: 5, scale: 2, nullable: true)]
    private $cantHoras = null;

    #[ORM\Column(name: 'valor_hora', type: 'float', precision: 10, scale: 0, nullable: true)]
    private $valorHora = null;

    #[ORM\Column(name: 'detalle_trabajo', type: 'text', length: 65535, nullable: true)]
    private ?string $detalleTrabajo = null;

    #[ORM\Column(name: 'creado', type: 'datetime', nullable: true)]
    private ?\DateTimeInterface $creado = null;

    #[ORM\ManyToOne(targetEntity: Cliente::class, inversedBy: 'detallesHoras')]
    #[ORM\JoinColumn(name: 'cliente_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private ?Cliente $cliente = null;

    #[ORM\ManyToOne(targetEntity: SubdivisionCliente::class)]
    #[ORM\JoinColumn(name: 'subdivision_id', referencedColumnName: 'id')]
    private ?SubdivisionCliente $subdivision = null;

    #[ORM\ManyToOne(targetEntity: Usuario::class, inversedBy: 'detalleHoras')]
    #[ORM\JoinColumn(name: 'usuario_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private ?Usuario $usuario = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCantHoras()
    {
        return $this->cantHoras;
    }

    public function setCantHoras($cantHoras): self
    {
        $this->cantHoras = $cantHoras;

        return $this;
    }

    public function getDetalleTrabajo(): ?string
    {
        return $this->detalleTrabajo;
    }

    public function setDetalleTrabajo(?string $detalleTrabajo): self
    {
        $this->detalleTrabajo = $detalleTrabajo;

        return $this;
    }

    public function getCreado(): ?\DateTimeInterface
    {
        return $this->creado;
    }

    public function setCreado(?\DateTimeInterface $creado): self
    {
        $this->creado = $creado;

        return $this;
    }

    public function getCliente(): ?Cliente
    {
        return $this->cliente;
    }

    public function setCliente(?Cliente $cliente): self
    {
        $this->cliente = $cliente;

        return $this;
    }

    public function getSubdivision(): ?SubdivisionCliente
    {
        return $this->subdivision;
    }

    public function setSubdivision(?SubdivisionCliente $subdivision): self
    {
        $this->subdivision = $subdivision;

        return $this;
    }

    public function getUsuario(): ?Usuario
    {
        return $this->usuario;
    }

    public function setUsuario(?Usuario $usuario): self
    {
        $this->usuario = $usuario;

        return $this;
    }

    public function getValorHora()
    {
        return $this->valorHora;
    }

    public function setValorHora($valorHora)
    {
        $this->valorHora = $valorHora;
    }
}