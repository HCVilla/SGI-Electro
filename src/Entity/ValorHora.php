<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Table(name: 'valor_hora')]
#[ORM\Index(name: 'fk_valor_hora_usuario', columns: ['usuario_id'])]
#[ORM\Entity]
class ValorHora
{
    #[ORM\Column(name: 'id', type: 'integer', nullable: false)]
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'IDENTITY')]
    private ?int $id = null;

    #[ORM\Column(name: 'valor', type: 'float', precision: 10, scale: 0, nullable: true)]
    private ?float $valor = null;

    #[ORM\Column(name: 'observacion', type: 'text', length: 65535, nullable: true)]
    private ?string $observacion = null;

    #[ORM\Column(name: 'creado', type: 'datetime', nullable: true)]
    private ?\DateTimeInterface $creado = null;

    #[ORM\ManyToOne(targetEntity: Usuario::class, inversedBy: 'valoresHora')]
    #[ORM\JoinColumn(name: 'usuario_id', referencedColumnName: 'id')]
    private ?Usuario $usuario = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getValor(): ?float
    {
        return $this->valor;
    }

    public function getObservacion(): ?string
    {
        return $this->observacion;
    }

    public function getCreado(): ?\DateTimeInterface
    {
        return $this->creado;
    }

    public function getUsuario(): ?Usuario
    {
        return $this->usuario;
    }

    public function setId(?int $id): void
    {
        $this->id = $id;
    }

    public function setValor(?float $valor): void
    {
        $this->valor = $valor;
    }

    public function setObservacion(?string $observacion): void
    {
        $this->observacion = $observacion;
    }

    public function setCreado(?\DateTimeInterface $creado): void
    {
        $this->creado = $creado;
    }

    public function setUsuario(?Usuario $usuario): void
    {
        $this->usuario = $usuario;
    }
}