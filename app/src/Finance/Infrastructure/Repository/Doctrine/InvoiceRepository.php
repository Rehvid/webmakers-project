<?php

declare(strict_types=1);

namespace App\Finance\Infrastructure\Repository\Doctrine;

use App\Finance\Domain\Entity\Invoice;
use App\Finance\Domain\Repository\InvoiceRepositoryInterface;
use App\Shared\Infrastructure\Repository\Doctrine\AbstractRepository;

/**
 * @extends AbstractRepository<Invoice>
 */
final class InvoiceRepository extends AbstractRepository implements InvoiceRepositoryInterface
{
    protected function getEntityClass(): string
    {
        return Invoice::class;
    }

    public function findUnpaidOverdue(): array
    {
        $now = new \DateTimeImmutable();

        /** @var Invoice[] $results */
        $results = $this->createQueryBuilder('i')
            ->andWhere('i.dueDate < :now')
            ->andWhere('i.isPaid = :isPaid')
            ->setParameter('now', $now)
            ->setParameter('isPaid', false)
            ->getQuery()
            ->getResult();

        return $results;
    }
}
