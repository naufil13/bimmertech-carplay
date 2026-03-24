<?php

namespace App\Repository;

use App\Entity\SoftwareVersion;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class SoftwareVersionRepository
    extends ServiceEntityRepository
    implements SoftwareVersionRepositoryInterface
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, SoftwareVersion::class);
    }

    /**
     * {@inheritdoc}
     *
     * Case-insensitive match; leading "v"/"V" is stripped before comparing,
     * mirroring the original PHP behaviour.
     */
    public function findMatch(string $version, bool $isLci, string $hwType): ?SoftwareVersion
    {
        $version = ltrim($version, 'vV');

        return $this->createQueryBuilder('s')
            ->where('LOWER(s.systemVersion) = LOWER(:version)')
            ->andWhere('s.isLci = :isLci')
            ->andWhere('UPPER(s.hwType) = UPPER(:hwType)')
            ->setParameter('version', $version)
            ->setParameter('isLci', $isLci)
            ->setParameter('hwType', $hwType)
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();
    }

    /** {@inheritdoc} */
    public function findAllSorted(string $orderByField = 'name', string $direction = 'ASC'): array
    {
        $allowed   = ['name', 'systemVersion', 'hwType', 'isLci', 'isLatest'];
        $direction = strtoupper($direction) === 'DESC' ? 'DESC' : 'ASC';

        if (!in_array($orderByField, $allowed, true)) {
            $orderByField = 'name';
        }

        return $this->createQueryBuilder('s')
            ->orderBy('s.' . $orderByField, $direction)
            ->addOrderBy('s.systemVersion', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /** {@inheritdoc} */
    public function save(SoftwareVersion $version): void
    {
        $em = $this->getEntityManager();
        $em->persist($version);
        $em->flush();
    }

    /** {@inheritdoc} */
    public function delete(SoftwareVersion $version): void
    {
        $em = $this->getEntityManager();
        $em->remove($version);
        $em->flush();
    }

    /** {@inheritdoc} */
    public function findById(int $id): ?SoftwareVersion
    {
        return $this->find($id);
    }
}