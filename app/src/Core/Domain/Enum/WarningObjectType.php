<?php

declare(strict_types=1);

namespace App\Core\Domain\Enum;

enum WarningObjectType: string
{
    case Budget = 'Budget';
    case Invoice = 'Invoice';
    case Contractor = 'Contractor';
}
