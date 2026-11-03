<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

#[ORM\Table(name: 'clientes')]
#[ORM\Index(name: 'fk_clientes_usuario', columns: ['usuario_id'])]
#[ORM\Entity]
class Cliente
{
    #[ORM\Column(name: 'id', type: 'integer', nullable: false)]
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'IDENTITY')]
    private ?int $id = null;

    #[ORM\Column(name: 'nombre', type: 'string', length: 100, nullable: true)]
    #[Assert\NotBlank(message: 'No puede ser vacio')]
    #[Assert\Regex(pattern: '/[a-zA-Z ]+/')]
    private ?string $nombre = null;

    #[ORM\Column(name: 'apellido', type: 'string', length: 200, nullable: true)]
    #[Assert\NotBlank(message: 'No puede ser vacio')]
    #[Assert\Regex(pattern: '/[a-zA-Z ]+/')]
    private ?string $apellido = null;

    #[ORM\Column(name: 'edad', type: 'integer', nullable: true)]
    private ?int $edad = null;

    #[ORM\Column(name: 'imagen', type: 'string', length: 255, nullable: true)]
    private ?string $imagen = null;

    #[ORM\Column(name: 'tipo', type: 'integer', nullable: true)]
    #[Assert\Choice(choices: [1, 2], message: 'Elija un tipo válido.')]
    private ?int $tipo = null;

    #[ORM\Column(name: 'email', type: 'string', length: 100, nullable: true)]
    #[Assert\NotBlank(message: 'No puede ser vacio')]
    private ?string $email = null;

    #[ORM\Column(name: 'email2', type: 'string', length: 100, nullable: true)]
    private ?string $email2 = null;

    #[ORM\Column(name: 'sexo', type: 'string', length: 1, nullable: true, options: ['fixed' => true])]
    #[Assert\Choice(choices: ['M', 'F'], message: 'Elija un tipo válido.')]
    private ?string $sexo = null;

    #[ORM\Column(name: 'cuit_cuil', type: 'string', length: 12, nullable: true)]
    private ?string $cuitCuil = null;

    #[ORM\Column(name: 'creado', type: 'datetime', nullable: true)]
    private ?\DateTimeInterface $creado = null;

    #[ORM\ManyToOne(targetEntity: Usuario::class, inversedBy: 'clientes')]
    #[ORM\JoinColumn(name: 'usuario_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private ?Usuario $usuario = null;

    #[ORM\OneToMany(targetEntity: Direccion::class, mappedBy: 'cliente', cascade: ['persist', 'remove'])]
    private Collection $direcciones;

    #[ORM\OneToMany(targetEntity: SubdivisionCliente::class, mappedBy: 'cliente', cascade: ['persist', 'remove'])]
    private Collection $subdivisiones;

    #[ORM\OneToMany(targetEntity: Telefono::class, mappedBy: 'cliente', cascade: ['persist', 'remove'])]
    private Collection $telefonos;

    #[ORM\OneToMany(targetEntity: DetalleHora::class, mappedBy: 'cliente', cascade: ['persist', 'remove'])]
    private Collection $detallesHoras;

    #[ORM\OneToMany(targetEntity: Gasto::class, mappedBy: 'cliente', cascade: ['persist', 'remove'])]
    private Collection $gastos;

    #[ORM\OneToMany(targetEntity: Entrada::class, mappedBy: 'cliente', cascade: ['persist', 'remove'])]
    private Collection $entradas;

    #[ORM\OneToMany(targetEntity: Resumen::class, mappedBy: 'cliente', cascade: ['persist', 'remove'])]
    private Collection $resumenes;

    public function __construct()
    {
        $this->direcciones = new ArrayCollection();
        $this->telefonos = new ArrayCollection();
        $this->subdivisiones = new ArrayCollection();
        $this->detallesHoras = new ArrayCollection();
        $this->gastos = new ArrayCollection();
        $this->entradas = new ArrayCollection();
        $this->resumenes = new ArrayCollection();
    }

    public function getResumenes(): Collection
    {
        return $this->resumenes;
    }

    public function getEntradas(): Collection
    {
        return $this->entradas;
    }

    public function getGastos(): Collection
    {
        return $this->gastos;
    }

    public function getDetallesHoras(): Collection
    {
        return $this->detallesHoras;
    }

    public function getDirecciones(): Collection
    {
        return $this->direcciones;
    }

    public function getTelefonos(): Collection
    {
        return $this->telefonos;
    }

    public function getSubdivisiones(): Collection
    {
        return $this->subdivisiones;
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

    public function getApellido(): ?string
    {
        return $this->apellido;
    }

    public function setApellido(?string $apellido): self
    {
        $this->apellido = $apellido;

        return $this;
    }

    public function getEdad(): ?int
    {
        return $this->edad;
    }

    public function setEdad(?int $edad): self
    {
        $this->edad = $edad;

        return $this;
    }

    public function getImagen(): ?string
    {
        return $this->imagen;
    }

    public function setImagen(?string $imagen): self
    {
        $this->imagen = $imagen;

        return $this;
    }

    public function getTipo(): ?int
    {
        return $this->tipo;
    }

    public function setTipo(?int $tipo): self
    {
        $this->tipo = $tipo;

        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(?string $email): self
    {
        $this->email = $email;

        return $this;
    }

    public function getEmail2(): ?string
    {
        return $this->email2;
    }

    public function setEmail2(?string $email2): self
    {
        $this->email2 = $email2;

        return $this;
    }

    public function getSexo(): ?string
    {
        return $this->sexo;
    }

    public function setSexo(?string $sexo): self
    {
        $this->sexo = $sexo;

        return $this;
    }

    public function getCuitCuil(): ?string
    {
        return $this->cuitCuil;
    }

    public function setCuitCuil(?string $cuitCuil): self
    {
        $this->cuitCuil = $cuitCuil;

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

    public function addDireccione(Direccion $direccione): self
    {
        if (!$this->direcciones->contains($direccione)) {
            $this->direcciones[] = $direccione;
            $direccione->setCliente($this);
        }

        return $this;
    }

    public function removeDireccione(Direccion $direccione): self
    {
        if ($this->direcciones->contains($direccione)) {
            $this->direcciones->removeElement($direccione);
            if ($direccione->getCliente() === $this) {
                $direccione->setCliente(null);
            }
        }

        return $this;
    }

    public function addSubdivisione(SubdivisionCliente $subdivisione): self
    {
        if (!$this->subdivisiones->contains($subdivisione)) {
            $this->subdivisiones[] = $subdivisione;
            $subdivisione->setCliente($this);
        }

        return $this;
    }

    public function removeSubdivisione(SubdivisionCliente $subdivisione): self
    {
        if ($this->subdivisiones->contains($subdivisione)) {
            $this->subdivisiones->removeElement($subdivisione);
            if ($subdivisione->getCliente() === $this) {
                $subdivisione->setCliente(null);
            }
        }

        return $this;
    }

    public function addTelefono(Telefono $telefono): self
    {
        if (!$this->telefonos->contains($telefono)) {
            $this->telefonos[] = $telefono;
            $telefono->setCliente($this);
        }

        return $this;
    }

    public function removeTelefono(Telefono $telefono): self
    {
        if ($this->telefonos->contains($telefono)) {
            $this->telefonos->removeElement($telefono);
            if ($telefono->getCliente() === $this) {
                $telefono->setCliente(null);
            }
        }

        return $this;
    }

    public function addDetallesHora(DetalleHora $detallesHora): self
    {
        if (!$this->detallesHoras->contains($detallesHora)) {
            $this->detallesHoras[] = $detallesHora;
            $detallesHora->setCliente($this);
        }

        return $this;
    }

    public function removeDetallesHora(DetalleHora $detallesHora): self
    {
        if ($this->detallesHoras->contains($detallesHora)) {
            $this->detallesHoras->removeElement($detallesHora);
            if ($detallesHora->getCliente() === $this) {
                $detallesHora->setCliente(null);
            }
        }

        return $this;
    }

    public function addGasto(Gasto $gasto): self
    {
        if (!$this->gastos->contains($gasto)) {
            $this->gastos[] = $gasto;
            $gasto->setCliente($this);
        }

        return $this;
    }

    public function removeGasto(Gasto $gasto): self
    {
        if ($this->gastos->contains($gasto)) {
            $this->gastos->removeElement($gasto);
            if ($gasto->getCliente() === $this) {
                $gasto->setCliente(null);
            }
        }

        return $this;
    }
}