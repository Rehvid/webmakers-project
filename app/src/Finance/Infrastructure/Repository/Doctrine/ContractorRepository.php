<?php

declare(strict_types=1);

namespace App\Finance\Infrastructure\Repository\Doctrine;

use App\Finance\Domain\Entity\Contractor;
use App\Finance\Domain\Repository\ContractorRepositoryInterface;
use App\Shared\Infrastructure\Repository\Doctrine\AbstractRepository;

/**
 * @extends AbstractRepository<Contractor>
 */
final class ContractorRepository extends AbstractRepository implements ContractorRepositoryInterface
{
    protected function getEntityClass(): string
    {
        return Contractor::class;
    }

    public function findContractorsWithOverdueInvoicesExceedingAmount(int $amount): array
    {
        /** @var Contractor[] $result */
        $result = $this->createQueryBuilder('c')
            ->select('c')
            ->leftJoin('c.invoices', 'invoice')
            ->andWhere('invoice.dueDate < :now')
            ->andWhere('invoice.isPaid = :isPaid')
            ->groupBy('c.id')
            ->having('SUM(invoice.amount) > :amount')
            ->setParameter('now', new \DateTimeImmutable())
            ->setParameter('isPaid', false)
            ->setParameter('amount', $amount)
            ->getQuery()
            ->getResult();

        return $result;
    }
}
