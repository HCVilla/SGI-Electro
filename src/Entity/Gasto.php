<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Table(name: 'gastos')]
#[ORM\Index(name: 'fk_gastos_usuario', columns: ['usuario_id'])]
#[ORM\Index(name: 'fk_gastos_cliente', columns: ['cliente_id'])]
#[ORM\Index(name: 'fk_gastos_subdivision_cliente', columns: ['subdivision_id'])]
#[ORM\Entity]
class Gasto
{
    #[ORM\Column(name: 'id', type: 'integer', nullable: false)]
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'IDENTITY')]
    private ?int $id = null;

    #[ORM\Column(name: 'detalle', type: 'text', length: 65535, nullable: true)]
    private ?string $detalle = null;

    #[ORM\Column(name: 'monto', type: 'float', precision: 10, scale: 0, nullable: true)]
    private ?float $monto = null;

    #[ORM\Column(name: 'fecha_gasto', type: 'datetime', nullable: true)]
    private ?\DateTimeInterface $fechaGasto = null;

    #[ORM\Column(name: 'creado', type: 'datetime', nullable: true)]
    private ?\DateTimeInterface $creado = null;

    #[ORM\ManyToOne(targetEntity: Usuario::class, inversedBy: 'gastos')]
    #[ORM\JoinColumn(name: 'usuario_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private ?Usuario $usuario = null;

    #[ORM\ManyToOne(targetEntity: Cliente::class, inversedBy: 'gastos')]
    #[ORM\JoinColumn(name: 'cliente_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private ?Cliente $cliente = null;

    #[ORM\ManyToOne(targetEntity: SubdivisionCliente::class, inversedBy: 'gastos')]
    #[ORM\JoinColumn(name: 'subdivision_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private ?SubdivisionCliente $subdivisionCliente = null;

    #[ORM\Column(name: 'tipo', type: 'string', length: 100, nullable: true)]
    private ?string $tipo = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDetalle(): ?string
    {
        return $this->detalle;
    }

    public function setDetalle(?string $detalle): self
    {
        $this->detalle = $detalle;

        return $this;
    }

    public function getMonto(): ?float
    {
        return $this->monto;
    }

    public function setMonto(?float $monto): self
    {
        $this->monto = $monto;

        return $this;
    }

    public function getFechaGasto(): ?\DateTimeInterface
    {
        return $this->fechaGasto;
    }

    public function setFechaGasto(?\DateTimeInterface $fechaGasto): self
    {
        $this->fechaGasto = $fechaGasto;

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

    public function getUsuario(): ?Usuario
    {
        return $this->usuario;
    }

    public function setUsuario(?Usuario $usuario): self
    {
        $this->usuario = $usuario;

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

    public function getSubdivisionCliente(): ?SubdivisionCliente
    {
        return $this->subdivisionCliente;
    }

    public function setSubdivisionCliente(?SubdivisionCliente $subdivisionCliente): self
    {
        $this->subdivisionCliente = $subdivisionCliente;

        return $this;
    }

    public function getTipo(): ?string
    {
        return $this->tipo;
    }

    public function setTipo(?string $tipo): self
    {
        $this->tipo = $tipo;

        return $this;
    }
}