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
    protected function getEntityClass(): string
    {
        return Budget::class;
    }
}
