<?php

declare(strict_types=1);

namespace App\Core\Application\Service;

use App\Core\Application\Dto\WarningReport;
use App\Core\Domain\Contract\WarningGeneratorInterface;

final readonly class WarningService
{
    /** @var iterable<WarningGeneratorInterface> */
    private iterable $generators;

    /**
     * @param iterable<WarningGeneratorInterface> $generators
     */
    public function __construct(iterable $generators)
    {
        $this->generators = $generators;
    }

    /** @return WarningReport[] */
    public function generateAll(): array
    {
        $reports = [];
        foreach ($this->generators as $generator) {
            $reports[] = $generator->generate();
        }

        return $reports;
    }
}
