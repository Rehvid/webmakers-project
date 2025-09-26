<?php

declare(strict_types=1);

namespace App\Core\Infrastructure\Repository\Doctrine;

use App\Core\Domain\Entity\Warning;
use App\Core\Domain\Repository\WarningRepositoryInterface;
use App\Shared\Infrastructure\Repository\Doctrine\AbstractRepository;

/**
 * @extends AbstractRepository<Warning>
 */
final class WarningRepository extends AbstractRepository implements WarningRepositoryInterface
{
    protected function getEntityClass(): string
    {
        return Warning::class;
    }
}
