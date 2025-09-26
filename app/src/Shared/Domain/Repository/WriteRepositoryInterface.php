<?php

declare(strict_types=1);

namespace App\Shared\Domain\Repository;

/**
 * @template T of object
 */
interface WriteRepositoryInterface
{
    /** @param T $entity */
    public function save(object $entity): void;
}
