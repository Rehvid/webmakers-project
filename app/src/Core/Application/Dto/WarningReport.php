<?php

declare(strict_types=1);

namespace App\Core\Application\Dto;

use App\Core\Domain\Enum\WarningCategory;

final readonly class WarningReport
{
    public function __construct(
        public WarningCategory $category,
        public int $added,
        public int $kept,
        public int $closed,
    ) {
    }
}
