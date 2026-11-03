<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Table(name: 'usuarios')]
#[ORM\Entity]
class Usuario implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Column(name: 'id', type: 'integer', nullable: false)]
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'IDENTITY')]
    private ?int $id = null;

    #[ORM\Column(name: 'role', type: 'string', length: 50, nullable: true)]
    private ?string $role = null;

    #[ORM\Column(name: 'nombre', type: 'string', length: 100, nullable: true)]
    #[Assert\NotBlank(message: 'No puede ser vacio')]
    #[Assert\Regex(pattern: '/[a-zA-Z ]+/')]
    private ?string $nombre = null;

    #[ORM\Column(name: 'apellido', type: 'string', length: 200, nullable: true)]
    #[Assert\NotBlank(message: 'No puede ser vacio')]
    #[Assert\Regex(pattern: '/[a-zA-Z ]+/')]
    private ?string $apellido = null;

    #[ORM\Column(name: 'username', type: 'string', length: 100, nullable: true)]
    private ?string $username = null;

    #[ORM\Column(name: 'password', type: 'string', length: 255, nullable: true)]
    #[Assert\NotBlank(message: 'La clave no puede ser nula')]
    private ?string $password = null;

    #[ORM\Column(name: 'email', type: 'string', length: 255, nullable: true)]
    #[Assert\Email(message: 'El email \'{{ value }}\' no es valido', checkMX: true)]
    private ?string $email = null;

    #[ORM\Column(name: 'activo', type: 'boolean', nullable: true)]
    private ?bool $activo = null;

    #[ORM\Column(name: 'admin', type: 'boolean', nullable: true)]
    private ?bool $admin = null;

    #[ORM\Column(name: 'creado', type: 'datetime', nullable: true)]
    private ?\DateTimeInterface $creado = null;

    #[ORM\OneToMany(targetEntity: Cliente::class, mappedBy: 'usuario')]
    private Collection $clientes;

    #[ORM\OneToMany(targetEntity: Gasto::class, mappedBy: 'usuario')]
    private Collection $gastos;

    #[ORM\OneToMany(targetEntity: ValorHora::class, mappedBy: 'usuario')]
    #[ORM\OrderBy(['creado' => \SortDirection::Descending])]
    private Collection $valoresHora;

    #[ORM\OneToMany(targetEntity: DetalleHora::class, mappedBy: 'usuario')]
    #[ORM\OrderBy(['creado' => \SortDirection::Descending])]
    private Collection $detalleHoras;

    #[ORM\OneToMany(targetEntity: Entrada::class, mappedBy: 'usuario')]
    private Collection $entradas;

    public function __construct()
    {
        $this->clientes = new ArrayCollection();
        $this->gastos = new ArrayCollection();
        $this->valoresHora = new ArrayCollection();
        $this->detalleHoras = new ArrayCollection();
        $this->entradas = new ArrayCollection();
    }

    public function getEntradas(): Collection
    {
        return $this->entradas;
    }

    public function getDetalleHoras(): Collection
    {
        return $this->detalleHoras;
    }

    public function getValoresHora(): Collection
    {
        return $this->valoresHora;
    }

    public function getClientes(): Collection
    {
        return $this->clientes;
    }

    public function getGastos(): Collection
    {
        return $this->gastos;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getRole(): ?string
    {
        return $this->role;
    }

    public function setRole(?string $role): self
    {
        $this->role = $role;

        return $this;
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

    public function getUsername(): ?string
    {
        return $this->username;
    }

    public function setUsername(?string $username): self
    {
        $this->username = $username;

        return $this;
    }

    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(?string $password): self
    {
        $this->password = $password;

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

    public function getActivo(): ?bool
    {
        return $this->activo;
    }

    public function setActivo(?bool $activo): self
    {
        $this->activo = $activo;

        return $this;
    }

    public function getAdmin(): ?bool
    {
        return $this->admin;
    }

    public function setAdmin(?bool $admin): self
    {
        $this->admin = $admin;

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

    public function getUserIdentifier(): string
    {
        return $this->email ?? $this->username ?? '';
    }

    public function getRoles(): array
    {
        $roles = ['ROLE_USER'];

        if ($this->role) {
            $role = str_starts_with($this->role, 'ROLE_')
                ? $this->role
                : 'ROLE_'.strtoupper($this->role);

            $roles[] = $role;
        }

        return array_values(array_unique($roles));
    }

    public function eraseCredentials(): void
    {
    }

    public function addCliente(Cliente $cliente): self
    {
        if (!$this->clientes->contains($cliente)) {
            $this->clientes[] = $cliente;
            $cliente->setUsuario($this);
        }

        return $this;
    }

    public function removeCliente(Cliente $cliente): self
    {
        if ($this->clientes->contains($cliente)) {
            $this->clientes->removeElement($cliente);
            if ($cliente->getUsuario() === $this) {
                $cliente->setUsuario(null);
            }
        }

        return $this;
    }

    public function addGasto(Gasto $gasto): self
    {
        if (!$this->gastos->contains($gasto)) {
            $this->gastos[] = $gasto;
            $gasto->setUsuario($this);
        }

        return $this;
    }

    public function removeGasto(Gasto $gasto): self
    {
        if ($this->gastos->contains($gasto)) {
            $this->gastos->removeElement($gasto);
            if ($gasto->getUsuario() === $this) {
                $gasto->setUsuario(null);
            }
        }

        return $this;
    }

    public function addValoresHora(ValorHora $valoresHora): self
    {
        if (!$this->valoresHora->contains($valoresHora)) {
            $this->valoresHora[] = $valoresHora;
            $valoresHora->setUsuario($this);
        }

        return $this;
    }

    public function removeValoresHora(ValorHora $valoresHora): self
    {
        if ($this->valoresHora->contains($valoresHora)) {
            $this->valoresHora->removeElement($valoresHora);
            if ($valoresHora->getUsuario() === $this) {
                $valoresHora->setUsuario(null);
            }
        }

        return $this;
    }

    public function addDetalleHora(DetalleHora $detalleHora): self
    {
        if (!$this->detalleHoras->contains($detalleHora)) {
            $this->detalleHoras[] = $detalleHora;
            $detalleHora->setUsuario($this);
        }

        return $this;
    }

    public function removeDetalleHora(DetalleHora $detalleHora): self
    {
        if ($this->detalleHoras->contains($detalleHora)) {
            $this->detalleHoras->removeElement($detalleHora);
            if ($detalleHora->getUsuario() === $this) {
                $detalleHora->setUsuario(null);
            }
        }

        return $this;
    }
}