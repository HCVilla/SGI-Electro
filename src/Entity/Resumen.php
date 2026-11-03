<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Table(name: 'resumen')]
#[ORM\Index(name: 'fk_resumen_cliente', columns: ['cliente_id'])]
#[ORM\Entity]
class Resumen
{
    #[ORM\Column(name: 'id', type: 'integer', nullable: false)]
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'IDENTITY')]
    private ?int $id = null;

    #[ORM\Column(name: 'detalle', type: 'text', length: 65535, nullable: true)]
    private ?string $detalle = null;

    #[ORM\Column(name: 'nro_resumen', type: 'integer', nullable: true)]
    private ?int $nroResumen = null;

    #[ORM\Column(name: 'fecha_inicio', type: 'datetime', nullable: true)]
    private ?\DateTimeInterface $fechaInicio = null;

    #[ORM\Column(name: 'fecha_fin', type: 'datetime', nullable: true)]
    private ?\DateTimeInterface $fechaFin = null;

    #[ORM\Column(name: 'creado', type: 'datetime', nullable: true)]
    private ?\DateTimeInterface $creado = null;

    #[ORM\ManyToOne(targetEntity: Cliente::class, inversedBy: 'resumenes')]
    #[ORM\JoinColumn(name: 'cliente_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private ?Cliente $cliente = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNroResumen(): ?int
    {
        return $this->nroResumen;
    }

    public function setNroResumen(?int $nroResumen): self
    {
        $this->nroResumen = $nroResumen;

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

    public function getFechaInicio(): ?\DateTimeInterface
    {
        return $this->fechaInicio;
    }

    public function setFechaInicio(?\DateTimeInterface $fechaInicio): self
    {
        $this->fechaInicio = $fechaInicio;

        return $this;
    }

    public function getFechaFin(): ?\DateTimeInterface
    {
        return $this->fechaFin;
    }

    public function setFechaFin(?\DateTimeInterface $fechaFin): self
    {
        $this->fechaFin = $fechaFin;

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
}