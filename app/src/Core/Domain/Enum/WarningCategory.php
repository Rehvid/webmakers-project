<?php

declare(strict_types=1);

namespace App\Core\Domain\Enum;

enum WarningCategory: string
{
    case ContractorOverdueLimit = 'Przekroczona suma zaległości kontrahenta';
    case InvoiceOverdue = 'Faktura przeterminowana';
    case BudgetBelowZero = 'Budżet poniżej zera';
}
