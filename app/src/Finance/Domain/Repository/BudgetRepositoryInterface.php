<?php

declare(strict_types=1);

namespace App\Finance\Domain\Repository;

use App\Finance\Domain\Entity\Budget;
use App\Shared\Domain\Repository\WriteRepositoryInterface;

/**
 * @extends WriteRepositoryInterface<Budget>
 */
interface BudgetRepositoryInterface extends WriteRepositoryInterface
{
    /** @return Budget[] */
    public function findNegativeBalances(): array;
}
