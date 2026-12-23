<?php

namespace App\Repository;

use App\Entity\ServiceInquiry;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<ServiceInquiry>
 */
class ServiceInquiryRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ServiceInquiry::class);
    }

    /**
     * @return list<ServiceInquiry>
     */
    public function findFiltered(?string $type = null, ?string $status = null): array
    {
        $qb = $this->createQueryBuilder('i')
            ->orderBy('i.createdAt', 'DESC')
            ->addOrderBy('i.id', 'DESC');

        if ('pasantias' === $type) {
            $qb->andWhere('i.service = :internship')
                ->setParameter('internship', 'pasantias');
        } elseif ('servicios' === $type) {
            $qb->andWhere('i.service != :internship')
                ->setParameter('internship', 'pasantias');
        }

        if (null !== $status && '' !== $status && array_key_exists($status, ServiceInquiry::STATUSES)) {
            $qb->andWhere('i.status = :status')
                ->setParameter('status', $status);
        }

        return $qb->getQuery()->getResult();
    }

    public function countByStatus(string $status): int
    {
        return (int) $this->createQueryBuilder('i')
            ->select('COUNT(i.id)')
            ->where('i.status = :status')
            ->setParameter('status', $status)
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function countInternships(): int
    {
        return (int) $this->createQueryBuilder('i')
            ->select('COUNT(i.id)')
            ->where('i.service = :internship')
            ->setParameter('internship', 'pasantias')
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function hasRecentDuplicate(string $email, string $service, string $message, int $windowSeconds = 120): bool
    {
        $since = new \DateTimeImmutable(sprintf('-%d seconds', $windowSeconds));

        $count = (int) $this->createQueryBuilder('i')
            ->select('COUNT(i.id)')
            ->where('LOWER(i.email) = LOWER(:email)')
            ->andWhere('i.service = :service')
            ->andWhere('i.message = :message')
            ->andWhere('i.createdAt >= :since')
            ->setParameter('email', $email)
            ->setParameter('service', $service)
            ->setParameter('message', $message)
            ->setParameter('since', $since)
            ->getQuery()
            ->getSingleScalarResult();

        return $count > 0;
    }
}
