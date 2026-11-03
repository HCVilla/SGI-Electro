<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Table(name: 'direcciones')]
#[ORM\Index(name: 'fk_direcciones_cliente', columns: ['cliente_id'])]
#[ORM\Entity]
class Direccion
{
    #[ORM\Column(name: 'id', type: 'integer', nullable: false)]
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'IDENTITY')]
    private ?int $id = null;

    #[ORM\Column(name: 'calle', type: 'string', length: 50, nullable: true)]
    private ?string $calle = null;

    #[ORM\Column(name: 'nro', type: 'float', precision: 10, scale: 0, nullable: true)]
    private ?float $nro = null;

    #[ORM\Column(name: 'localidad', type: 'string', length: 50, nullable: true)]
    private ?string $localidad = null;

    #[ORM\Column(name: 'provincia', type: 'string', length: 50, nullable: true)]
    private ?string $provincia = null;

    #[ORM\Column(name: 'creado', type: 'datetime', nullable: true)]
    private ?\DateTimeInterface $creado = null;

    #[ORM\ManyToOne(targetEntity: Cliente::class, inversedBy: 'direcciones')]
    #[ORM\JoinColumn(name: 'cliente_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private ?Cliente $cliente = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCalle(): ?string
    {
        return $this->calle;
    }

    public function setCalle(?string $calle): self
    {
        $this->calle = $calle;

        return $this;
    }

    public function getNro(): ?float
    {
        return $this->nro;
    }

    public function setNro(?float $nro): self
    {
        $this->nro = $nro;

        return $this;
    }

    public function getLocalidad(): ?string
    {
        return $this->localidad;
    }

    public function setLocalidad(?string $localidad): self
    {
        $this->localidad = $localidad;

        return $this;
    }

    public function getProvincia(): ?string
    {
        return $this->provincia;
    }

    public function setProvincia(?string $provincia): self
    {
        $this->provincia = $provincia;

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