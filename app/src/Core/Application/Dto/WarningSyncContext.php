<?php

declare(strict_types=1);

namespace App\Core\Application\Dto;

use App\Core\Domain\Enum\WarningCategory;
use App\Core\Domain\Enum\WarningObjectType;
use App\Finance\Domain\Contract\IdentifiableInterface;

final readonly class WarningSyncContext
{
    public function __construct(
        /** @var IdentifiableInterface[] $objects */
        public array $objects,
        public WarningObjectType $objectType,
        public WarningCategory $category,
    ) {
    }
}
