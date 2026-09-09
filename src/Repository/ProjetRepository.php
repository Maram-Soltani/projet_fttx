<?php

namespace App\Repository;

use App\Entity\Projet;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Projet>
 */
class ProjetRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Projet::class);
    }

    /**
     * Recherche/filtre pour la liste des projets.
     *
     * @return Projet[]
     */
    public function search(?string $q, ?string $statut, ?string $localisation): array
    {
        $qb = $this->createQueryBuilder('p')
            ->orderBy('p.dateCreation', 'DESC');

        if ($q) {
            $qb->andWhere('p.nom LIKE :q OR p.reference LIKE :q OR p.nomClient LIKE :q')
                ->setParameter('q', '%'.$q.'%');
        }

        if ($statut) {
            $qb->andWhere('p.statut = :statut')
                ->setParameter('statut', $statut);
        }

        if ($localisation) {
            $qb->andWhere('p.localisation LIKE :localisation')
                ->setParameter('localisation', '%'.$localisation.'%');
        }

        return $qb->getQuery()->getResult();
    }

    /**
     * Pour chaque ingénieur/chef de projet (créateur de projets), additionne
     * le nombre de clients (nombreMenages saisi en phase Étude) sur
     * l'ensemble de ses projets.
     *
     * @return array<int, array{id: int, nom: string, prenom: string, nbClients: int}>
     */
    public function sumClientsParResponsable(): array
    {
        $rows = $this->createQueryBuilder('p')
            ->select('resp.id AS id, resp.nom AS nom, resp.prenom AS prenom, SUM(e.nombreMenages) AS nbClients')
            ->innerJoin('p.createdBy', 'resp')
            ->innerJoin('p.etudeProjet', 'e')
            ->groupBy('resp.id')
            ->orderBy('nbClients', 'DESC')
            ->getQuery()
            ->getResult();

        foreach ($rows as &$row) {
            $row['nbClients'] = (int) $row['nbClients'];
        }

        return $rows;
    }

    public function countAll(): int
    {
        return (int) $this->createQueryBuilder('p')
            ->select('COUNT(p.id)')
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function countByStatuts(array $statuts): int
    {
        return (int) $this->createQueryBuilder('p')
            ->select('COUNT(p.id)')
            ->where('p.statut IN (:statuts)')
            ->setParameter('statuts', $statuts)
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function countByPhase(string $phase): int
    {
        return (int) $this->createQueryBuilder('p')
            ->select('COUNT(p.id)')
            ->where('p.phaseActuelle = :phase')
            ->setParameter('phase', $phase)
            ->getQuery()
            ->getSingleScalarResult();
    }

    /**
     * @return array<string, int>
     */
    public function countGroupedByPhase(): array
    {
        $rows = $this->createQueryBuilder('p')
            ->select('p.phaseActuelle AS phase, COUNT(p.id) AS total')
            ->groupBy('p.phaseActuelle')
            ->getQuery()
            ->getResult();

        $counts = [];
        foreach ($rows as $row) {
            $counts[$row['phase']] = (int) $row['total'];
        }

        return $counts;
    }

    /**
     * @return array<int, array{nom: string, total: int, production: int, validation: int, bloques: int}>
     */
    public function summaryByRegion(int $limit = 4): array
    {
        $rows = $this->createQueryBuilder('p')
            ->select('r.id AS regionId, r.nom AS nom, p.phaseActuelle AS phase, p.statut AS statut, COUNT(p.id) AS total')
            ->innerJoin('p.region', 'r')
            ->groupBy('r.id, p.phaseActuelle, p.statut')
            ->getQuery()
            ->getResult();

        $regions = [];
        foreach ($rows as $row) {
            $id = $row['regionId'];
            if (!isset($regions[$id])) {
                $regions[$id] = ['nom' => $row['nom'], 'total' => 0, 'production' => 0, 'validation' => 0, 'bloques' => 0];
            }
            $count = (int) $row['total'];
            $regions[$id]['total'] += $count;
            if (in_array($row['statut'], ['SUSPENDU', 'REJETE'], true)) {
                $regions[$id]['bloques'] += $count;
            }
            if ('PRODUCTION' === $row['phase']) {
                $regions[$id]['production'] += $count;
            }
            if ('VALIDATION' === $row['phase']) {
                $regions[$id]['validation'] += $count;
            }
        }

        usort($regions, fn (array $a, array $b) => $b['total'] <=> $a['total']);

        return array_slice(array_values($regions), 0, $limit);
    }

    /**
     * @return Projet[]
     */
    public function findRecent(int $limit = 5): array
    {
        return $this->createQueryBuilder('p')
            ->orderBy('p.dateCreation', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }
}
