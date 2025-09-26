<?php

declare(strict_types=1);

namespace App\Finance\Domain\Repository;

use App\Finance\Domain\Entity\Contractor;
use App\Shared\Domain\Repository\WriteRepositoryInterface;

/**
 * @extends WriteRepositoryInterface<Contractor>
 */
interface ContractorRepositoryInterface extends WriteRepositoryInterface
{
    /** @return Contractor[] */
    public function findContractorsWithOverdueInvoicesExceedingAmount(int $amount): array;
}
