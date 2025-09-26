<?php

declare(strict_types=1);

namespace App\Core\Domain\Repository;

use App\Core\Domain\Entity\Warning;
use App\Core\Domain\Enum\WarningCategory;
use App\Shared\Domain\Repository\WriteRepositoryInterface;

/**
 * @extends WriteRepositoryInterface<Warning>
 */
interface WarningRepositoryInterface extends WriteRepositoryInterface
{
    /** @return Warning[] */
    public function findActiveWarningsByCategory(WarningCategory $category): array;
}
