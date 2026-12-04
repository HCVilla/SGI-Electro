<?php

namespace App\Repository;

use App\Entity\TrabajoPreventivo;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<TrabajoPreventivo>
 */
class TrabajoPreventivoRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, TrabajoPreventivo::class);
    }

    /**
     * Trabajos pendientes (activos) ordenados por el aviso más próximo.
     *
     * @return TrabajoPreventivo[]
     */
    public function findPendientes(): array
    {
        return $this->createQueryBuilder('t')
            ->andWhere('t.activo = :activo')
            ->setParameter('activo', true)
            ->orderBy('t.proximoAviso', 'ASC')
            ->addOrderBy('t.id', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Trabajos activos cuyo aviso ya venció.
     *
     * @return TrabajoPreventivo[]
     */
    public function findVencidos(?\DateTimeInterface $hoy = null): array
    {
        return $this->createQueryBuilder('t')
            ->andWhere('t.activo = :activo')
            ->andWhere('t.proximoAviso <= :hoy')
            ->setParameter('activo', true)
            ->setParameter('hoy', $hoy ?: new \DateTime('today'))
            ->orderBy('t.proximoAviso', 'ASC')
            ->addOrderBy('t.id', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Trabajos activos que vencen dentro de los próximos días indicados.
     *
     * @return TrabajoPreventivo[]
     */
    public function findProximos(int $dias = 30, ?\DateTimeInterface $hoy = null): array
    {
        $hoy = $hoy ?: new \DateTime('today');
        $limite = (clone $hoy)->modify(sprintf('+%d days', max(1, $dias)));

        return $this->createQueryBuilder('t')
            ->andWhere('t.activo = :activo')
            ->andWhere('t.proximoAviso > :hoy')
            ->andWhere('t.proximoAviso <= :limite')
            ->setParameter('activo', true)
            ->setParameter('hoy', $hoy)
            ->setParameter('limite', $limite)
            ->orderBy('t.proximoAviso', 'ASC')
            ->addOrderBy('t.id', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Historial de trabajos ya realizados.
     *
     * @return TrabajoPreventivo[]
     */
    public function findRealizados(): array
    {
        return $this->createQueryBuilder('t')
            ->andWhere('t.activo = :activo')
            ->setParameter('activo', false)
            ->orderBy('t.ultimoRealizado', 'DESC')
            ->addOrderBy('t.id', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function contarVencidos(?\DateTimeInterface $hoy = null): int
    {
        return (int) $this->createQueryBuilder('t')
            ->select('COUNT(t.id)')
            ->andWhere('t.activo = :activo')
            ->andWhere('t.proximoAviso <= :hoy')
            ->setParameter('activo', true)
            ->setParameter('hoy', $hoy ?: new \DateTime('today'))
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function contarProximos(int $dias = 30, ?\DateTimeInterface $hoy = null): int
    {
        $hoy = $hoy ?: new \DateTime('today');
        $limite = (clone $hoy)->modify(sprintf('+%d days', max(1, $dias)));

        return (int) $this->createQueryBuilder('t')
            ->select('COUNT(t.id)')
            ->andWhere('t.activo = :activo')
            ->andWhere('t.proximoAviso > :hoy')
            ->andWhere('t.proximoAviso <= :limite')
            ->setParameter('activo', true)
            ->setParameter('hoy', $hoy)
            ->setParameter('limite', $limite)
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function contarPendientes(): int
    {
        return (int) $this->createQueryBuilder('t')
            ->select('COUNT(t.id)')
            ->andWhere('t.activo = :activo')
            ->setParameter('activo', true)
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function contarRealizados(): int
    {
        return (int) $this->createQueryBuilder('t')
            ->select('COUNT(t.id)')
            ->andWhere('t.activo = :activo')
            ->setParameter('activo', false)
            ->getQuery()
            ->getSingleScalarResult();
    }
}
