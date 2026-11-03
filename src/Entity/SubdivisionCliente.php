<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

#[ORM\Table(name: 'subdivisiones_cliente')]
#[ORM\Index(name: 'fk_subdivisiones_cliente_cliente', columns: ['cliente_id'])]
#[ORM\Entity]
class SubdivisionCliente
{
    #[ORM\Column(name: 'id', type: 'integer', nullable: false)]
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'IDENTITY')]
    private ?int $id = null;

    #[ORM\Column(name: 'nombre', type: 'string', length: 100, nullable: true)]
    private ?string $nombre = null;

    #[ORM\Column(name: 'detalle', type: 'text', length: 65535, nullable: true)]
    private ?string $detalle = null;

    #[ORM\Column(name: 'creado', type: 'datetime', nullable: true)]
    private ?\DateTimeInterface $creado = null;

    #[ORM\Column(name: 'responsable', type: 'string', length: 100, nullable: true)]
    private ?string $responsable = null;

    #[ORM\ManyToOne(targetEntity: Cliente::class, inversedBy: 'subdivisiones')]
    #[ORM\JoinColumn(name: 'cliente_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private ?Cliente $cliente = null;

    #[ORM\OneToMany(targetEntity: Gasto::class, mappedBy: 'subdivisionCliente')]
    private Collection $gastos;

    public function __construct()
    {
        $this->gastos = new ArrayCollection();
    }

    public function getGastos(): Collection
    {
        return $this->gastos;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNombre(): ?string
    {
        return $this->nombre;
    }

    public function setNombre(?string $nombre): self
    {
        $this->nombre = $nombre;

        return $this;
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

    public function getCreado(): ?\DateTimeInterface
    {
        return $this->creado;
    }

    public function setCreado(?\DateTimeInterface $creado): self
    {
        $this->creado = $creado;

        return $this;
    }

    public function getResponsable(): ?string
    {
        return $this->responsable;
    }

    public function setResponsable(?string $responsable): self
    {
        $this->responsable = $responsable;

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

    public function getGasto(): ?Gasto
    {
        return $this->gasto ?? null;
    }

    public function setGasto(?Gasto $gasto): self
    {
        $this->gasto = $gasto;

        return $this;
    }
}