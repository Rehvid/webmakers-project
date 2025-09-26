<?php

declare(strict_types=1);

namespace App\Finance\Domain\Contract;

interface IdentifiableInterface
{
    public function getId(): int;
}
