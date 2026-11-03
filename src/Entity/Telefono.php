<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Table(name: 'telefonos')]
#[ORM\Index(name: 'fk_telefonos_cliente', columns: ['cliente_id'])]
#[ORM\Entity]
class Telefono
{
    #[ORM\Column(name: 'id', type: 'integer', nullable: false)]
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'IDENTITY')]
    private ?int $id = null;

    #[ORM\Column(name: 'tipo', type: 'string', length: 50, nullable: true)]
    private ?string $tipo = null;

    #[ORM\Column(name: 'nro', type: 'string', length: 50, nullable: true)]
    private ?string $nro = null;

    #[ORM\Column(name: 'creado', type: 'datetime', nullable: true)]
    private ?\DateTimeInterface $creado = null;

    #[ORM\ManyToOne(targetEntity: Cliente::class, inversedBy: 'telefonos')]
    #[ORM\JoinColumn(name: 'cliente_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private ?Cliente $cliente = null;

    public function getId(): ?int
    {
        return $this->id;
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

    public function getNro(): ?string
    {
        return $this->nro;
    }

    public function setNro(?string $nro): self
    {
        $this->nro = $nro;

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