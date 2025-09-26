<?php

declare(strict_types=1);

namespace App\Core\Domain\Repository;

use App\Core\Domain\Entity\Warning;
use App\Shared\Domain\Repository\WriteRepositoryInterface;

/**
 * @extends WriteRepositoryInterface<Warning>
 */
interface WarningRepositoryInterface extends WriteRepositoryInterface
{
}
