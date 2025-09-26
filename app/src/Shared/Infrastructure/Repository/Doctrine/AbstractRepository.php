<?php

declare(strict_types=1);

namespace App\Shared\Infrastructure\Repository\Doctrine;

use App\Shared\Domain\Repository\WriteRepositoryInterface;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @template T of object
 *
 * @extends ServiceEntityRepository<T>
 *
 * @implements WriteRepositoryInterface<T>
 */
abstract class AbstractRepository extends ServiceEntityRepository implements WriteRepositoryInterface
{
    /**
     * @return class-string<T>
     */
    abstract protected function getEntityClass(): string;

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, $this->getEntityClass());
    }

    public function save(object $entity): void
    {
        $this->getEntityManager()->persist($entity);
        $this->getEntityManager()->flush();
    }
}
