<?php

declare(strict_types=1);

namespace App\Finance\Domain\ValueObject;

final readonly class Money
{
    /** @var numeric-string */
    private string $amount;

    public function __construct(string $amount)
    {
        if (!is_numeric($amount)) {
            throw new \InvalidArgumentException('Amount must be numeric');
        }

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
