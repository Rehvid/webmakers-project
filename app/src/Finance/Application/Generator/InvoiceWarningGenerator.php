<?php

declare(strict_types=1);

namespace App\Finance\Application\Generator;

use App\Core\Application\Dto\WarningReport;
use App\Core\Application\Dto\WarningSyncContext;
use App\Core\Application\Service\WarningSynchronizer;
use App\Core\Domain\Contract\WarningGeneratorInterface;
use App\Core\Domain\Enum\WarningCategory;
use App\Core\Domain\Enum\WarningObjectType;
use App\Finance\Domain\Repository\InvoiceRepositoryInterface;

final readonly class InvoiceWarningGenerator implements WarningGeneratorInterface
{
    public function __construct(
        private InvoiceRepositoryInterface $invoiceRepository,
        private WarningSynchronizer $warningSynchronizer,
    ) {
    }

    public function generate(): WarningReport
    {
        return $this->warningSynchronizer->synchronize(new WarningSyncContext(
            $this->invoiceRepository->findUnpaidOverdue(),
            WarningObjectType::Invoice,
            WarningCategory::InvoiceOverdue
        ));
    }
}
