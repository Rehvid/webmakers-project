<?php

declare(strict_types=1);

namespace App\Finance\Infrastructure\Repository\Doctrine;

use App\Finance\Domain\Entity\Budget;
use App\Finance\Domain\Repository\BudgetRepositoryInterface;
use App\Shared\Infrastructure\Repository\Doctrine\AbstractRepository;

/**
 * @extends AbstractRepository<Budget>
 */
final class BudgetRepository extends AbstractRepository implements BudgetRepositoryInterface
{
    public function findNegativeBalances(): array
    {
        /** @var Budget[] $results */
        $results = $this->createQueryBuilder('b')
            ->where('b.balance < 0')
            ->getQuery()
            ->getResult();

        return $results;
    }

    protected function getEntityClass(): string
    {
        return Budget::class;
    }
}
