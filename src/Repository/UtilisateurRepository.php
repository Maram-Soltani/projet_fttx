<?php

namespace App\Repository;

use App\Entity\Utilisateur;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Utilisateur>
 */
class UtilisateurRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Utilisateur::class);
    }

    /**
     * Retourne le nombre d'utilisateurs par rôle, ex :
     * [['code' => 'ROLE_ADMIN', 'libelle' => 'Administrateur', 'total' => 2], ...]
     *
     * @return array<int, array{code: string, libelle: string, total: int}>
     */
    public function countByRole(): array
    {
        $rows = $this->createQueryBuilder('u')
            ->select('r.code AS code, r.libelle AS libelle, COUNT(u.id) AS total')
            ->innerJoin('u.role', 'r')
            ->groupBy('r.id')
            ->getQuery()
            ->getResult();

        foreach ($rows as &$row) {
            $row['total'] = (int) $row['total'];
        }

        return $rows;
    }

    public function countAll(): int
    {
        return (int) $this->createQueryBuilder('u')
            ->select('COUNT(u.id)')
            ->getQuery()
            ->getSingleScalarResult();
    }
}
