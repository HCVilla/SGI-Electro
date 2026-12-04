<?php

namespace App\Entity;

use App\Repository\TrabajoPreventivoRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Aviso único de un trabajo preventivo a realizar en un cliente y área.
 * El próximo aviso se calcula una sola vez a partir de la fecha base + meses.
 */
#[ORM\Table(name: 'trabajos_preventivos')]
#[ORM\Index(name: 'idx_trabajos_preventivos_cliente', columns: ['cliente_id'])]
#[ORM\Index(name: 'idx_trabajos_preventivos_subdivision', columns: ['subdivision_id'])]
#[ORM\Index(name: 'idx_trabajos_preventivos_proximo_aviso', columns: ['proximo_aviso'])]
#[ORM\Entity(repositoryClass: TrabajoPreventivoRepository::class)]
class TrabajoPreventivo
{
    #[ORM\Column(name: 'id', type: 'integer', nullable: false)]
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'IDENTITY')]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Cliente::class)]
    #[ORM\JoinColumn(name: 'cliente_id', referencedColumnName: 'id', nullable: false, onDelete: 'CASCADE')]
    #[Assert\NotNull(message: 'Seleccione un cliente.')]
    private ?Cliente $cliente = null;

    #[ORM\ManyToOne(targetEntity: SubdivisionCliente::class)]
    #[ORM\JoinColumn(name: 'subdivision_id', referencedColumnName: 'id', nullable: true, onDelete: 'SET NULL')]
    #[Assert\NotNull(message: 'Seleccione un área del cliente.')]
    private ?SubdivisionCliente $subdivision = null;

    #[ORM\Column(name: 'fecha', type: 'date', nullable: false)]
    #[Assert\NotNull(message: 'Ingrese la fecha base.')]
    private ?\DateTimeInterface $fecha = null;

    #[ORM\Column(name: 'descripcion', type: 'text', nullable: false)]
    #[Assert\NotBlank(message: 'Ingrese una descripción.')]
    private ?string $descripcion = null;

    #[ORM\Column(name: 'meses', type: 'integer', nullable: false)]
    #[Assert\NotNull(message: 'Ingrese la cantidad de meses.')]
    #[Assert\Range(min: 1, max: 120, notInRangeMessage: 'La cantidad de meses debe estar entre {{ min }} y {{ max }}.')]
    private ?int $meses = null;

    #[ORM\Column(name: 'proximo_aviso', type: 'date', nullable: false)]
    private ?\DateTimeInterface $proximoAviso = null;

    #[ORM\Column(name: 'ultimo_realizado', type: 'date', nullable: true)]
    private ?\DateTimeInterface $ultimoRealizado = null;

    #[ORM\Column(name: 'activo', type: 'boolean', nullable: false, options: ['default' => true])]
    private bool $activo = true;

    #[ORM\Column(name: 'creado', type: 'datetime', nullable: true)]
    private ?\DateTimeInterface $creado = null;

    public function __construct()
    {
        $this->activo = true;
        $this->creado = new \DateTime();
    }

    public function getId(): ?int
    {
        return $this->id;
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

    public function getFecha(): ?\DateTimeInterface
    {
        return $this->fecha;
    }

    public function setFecha(?\DateTimeInterface $fecha): self
    {
        $this->fecha = $fecha;

        return $this;
    }

    public function getDescripcion(): ?string
    {
        return $this->descripcion;
    }

    public function setDescripcion(?string $descripcion): self
    {
        $this->descripcion = $descripcion;

        return $this;
    }

    public function getMeses(): ?int
    {
        return $this->meses;
    }

    public function setMeses(?int $meses): self
    {
        $this->meses = $meses;

        return $this;
    }

    public function getProximoAviso(): ?\DateTimeInterface
    {
        return $this->proximoAviso;
    }

    public function setProximoAviso(?\DateTimeInterface $proximoAviso): self
    {
        $this->proximoAviso = $proximoAviso;

        return $this;
    }

    public function getUltimoRealizado(): ?\DateTimeInterface
    {
        return $this->ultimoRealizado;
    }

    public function setUltimoRealizado(?\DateTimeInterface $ultimoRealizado): self
    {
        $this->ultimoRealizado = $ultimoRealizado;

        return $this;
    }

    public function isActivo(): bool
    {
        return $this->activo;
    }

    public function setActivo(bool $activo): self
    {
        $this->activo = $activo;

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

    /**
     * Calcula la fecha en la que debe generarse el aviso único.
     */
    public function calcularProximoAviso(): ?\DateTimeInterface
    {
        if (!$this->fecha instanceof \DateTimeInterface || !$this->meses) {
            return null;
        }

        $base = \DateTime::createFromFormat('!Y-m-d', $this->fecha->format('Y-m-d'));

        if ($base === false) {
            return null;
        }

        $diaOriginal = (int) $base->format('j');

        // Avanzamos meses desde el día 1 para evitar desbordes (31/01 + 1 mes = 28/02).
        $base->modify('first day of this month');
        $base->modify(sprintf('+%d months', $this->meses));

        $ultimoDiaDelMes = (int) $base->format('t');
        $base->setDate(
            (int) $base->format('Y'),
            (int) $base->format('n'),
            min($diaOriginal, $ultimoDiaDelMes)
        );

        return $base;
    }

    public function actualizarProximoAviso(): self
    {
        $this->proximoAviso = $this->calcularProximoAviso();

        return $this;
    }

    /**
     * Estado calculado contra la fecha actual: vencido, proximo, programado o realizado.
     */
    public function getEstado(): string
    {
        if (!$this->activo) {
            return 'realizado';
        }

        if (!$this->proximoAviso instanceof \DateTimeInterface) {
            return 'programado';
        }

        $hoy = new \DateTime('today');

        if ($this->proximoAviso <= $hoy) {
            return 'vencido';
        }

        $limite = (clone $hoy)->modify('+30 days');

        if ($this->proximoAviso <= $limite) {
            return 'proximo';
        }

        return 'programado';
    }
}
