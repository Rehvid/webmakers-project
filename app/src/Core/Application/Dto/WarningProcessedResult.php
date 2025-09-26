<?php

declare(strict_types=1);

namespace App\Core\Application\Dto;

final readonly class WarningProcessedResult
{
    public function __construct(
        public int $added,
        public int $kept,
        public int $closed,
    ) {
    }
}
