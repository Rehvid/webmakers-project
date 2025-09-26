<?php

declare(strict_types=1);

namespace App\Core\Domain\Contract;

use App\Core\Application\Dto\WarningReport;

interface WarningGeneratorInterface
{
    public function generate(): WarningReport;
}
