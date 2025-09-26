<?php

declare(strict_types=1);

namespace App\Finance\Domain\Repository;

use App\Finance\Domain\Entity\Invoice;
use App\Shared\Domain\Repository\WriteRepositoryInterface;

/**
 * @extends WriteRepositoryInterface<Invoice>
 */
interface InvoiceRepositoryInterface extends WriteRepositoryInterface
{
    /** @return Invoice[] */
    public function findUnpaidOverdue(): array;
}
