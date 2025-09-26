<?php

declare(strict_types=1);

namespace App\Core\Application\Service;

use App\Core\Application\Dto\WarningProcessedResult;
use App\Core\Application\Dto\WarningReport;
use App\Core\Application\Dto\WarningSyncContext;
use App\Core\Domain\Entity\Warning;
use App\Core\Domain\Repository\WarningRepositoryInterface;
use App\Finance\Domain\Contract\IdentifiableInterface;

final readonly class WarningSynchronizer
{
    public function __construct(
        private WarningRepositoryInterface $warningRepository
    ) {
    }

    public function synchronize(WarningSyncContext $context): WarningReport
    {
        $existingWarnings = $this->warningRepository->findActiveWarningsByCategory($context->category);

        $processedResult = $this->processAll($context, $existingWarnings);

        return new WarningReport(
            category: $context->category,
            added: $processedResult->added,
            kept: $processedResult->kept,
            closed: $processedResult->closed,
        );
    }

    /**
     * @param Warning[] $existingWarnings
     */
    private function processAll(WarningSyncContext $context, array $existingWarnings): WarningProcessedResult
    {
        $added = 0;
        $kept = 0;

        $existingWarningsMap = [];
        foreach ($existingWarnings as $warning) {
            $existingWarningsMap[$warning->getObjectId()] = $warning;
        }

        foreach ($context->objects as $object) {
            $objectId = $object->getId();
            if (isset($existingWarningsMap[$objectId])) {
                ++$kept;
                continue;
            }

            ++$added;
            $warning = new Warning($context->objectType, $objectId, $context->category);
            $this->warningRepository->save($warning);
        }

        return new WarningProcessedResult(
            $added,
            $kept,
            $this->closeObsoleteWarnings($existingWarnings, $context->objects)
        );
    }

    /**
     * @param Warning[]               $existingWarnings
     * @param IdentifiableInterface[] $objects
     */
    private function closeObsoleteWarnings(array $existingWarnings, array $objects): int
    {
        $closed = 0;
        $currentIdsMap = array_flip(array_map(fn ($object) => $object->getId(), $objects));
        foreach ($existingWarnings as $warning) {
            if (!isset($currentIdsMap[$warning->getObjectId()])) {
                ++$closed;
                $warning->markAsDeleted();
                $this->warningRepository->save($warning);
            }
        }

        return $closed;
    }
}
