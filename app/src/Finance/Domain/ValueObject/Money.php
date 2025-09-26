<?php

declare(strict_types=1);

namespace App\Finance\Domain\ValueObject;

final readonly class Money
{
    private string $amount;

    public function __construct(string $amount)
    {
        $this->amount = $amount;
    }

    public function getAmount(): string
    {
        return $this->amount;
    }

    public function isNegative(): bool
    {
        return bccomp($this->amount, '0', 8) < 0;
    }
}
