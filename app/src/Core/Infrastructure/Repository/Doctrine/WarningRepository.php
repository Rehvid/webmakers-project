<?php

declare(strict_types=1);

namespace App\Core\Infrastructure\Repository\Doctrine;

use App\Core\Domain\Entity\Warning;
use App\Core\Domain\Enum\WarningCategory;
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

    /** @return Warning[] */
    public function findActiveWarningsByCategory(WarningCategory $category): array
    {
        /** @var Warning[] $results */
        $results = $this->createQueryBuilder('w')
            ->where('w.category = :category')
            ->andWhere('w.deletedAt IS NULL')
            ->setParameter('category', $category->value)
            ->getQuery()
            ->getResult();

        return $results;
    }
}
