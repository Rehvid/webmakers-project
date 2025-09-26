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
}
