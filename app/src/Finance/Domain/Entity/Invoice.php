<?php

declare(strict_types=1);

namespace App\Finance\Domain\Entity;

use App\Finance\Domain\Contract\IdentifiableInterface;
use App\Finance\Domain\ValueObject\Money;
use App\Finance\Infrastructure\Repository\Doctrine\InvoiceRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Uid\Uuid;

#[ORM\Entity(repositoryClass: InvoiceRepository::class)]
#[ORM\HasLifecycleCallbacks]
class Invoice implements IdentifiableInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private int $id;

    #[ORM\Column(type: 'uuid', unique: true)]
    private string $uuid;

    #[ORM\ManyToOne(targetEntity: Contractor::class, inversedBy: 'invoices')]
    #[ORM\JoinColumn(nullable: false)]
    private Contractor $contractor;

    #[ORM\Column(type: 'decimal', precision: 20, scale: 8)]
    private string $amount;

    #[ORM\Column(type: 'boolean')]
    private bool $isPaid;

    #[ORM\Column(type: 'datetime_immutable')]
    private \DateTimeImmutable $dueDate;

    #[ORM\Column(type: 'datetime_immutable')]
    private \DateTimeImmutable $createdAt;

    #[ORM\Column(type: 'datetime_immutable')]
    private \DateTimeImmutable $updatedAt;

    #[ORM\Column(type: 'datetime_immutable', nullable: true)]
    private ?\DateTimeImmutable $deletedAt = null;

    public function __construct(Contractor $contractor, Money $amount, bool $isPaid, \DateTimeImmutable $dueDate)
    {
        $this->uuid = Uuid::v4()->toRfc4122();
        $this->contractor = $contractor;
        $this->amount = $amount->getAmount();
        $this->isPaid = $isPaid;
        $this->dueDate = $dueDate;

        $now = new \DateTimeImmutable();
        $this->createdAt = $now;
        $this->updatedAt = $now;
    }

    public function markAsDeleted(): void
    {
        $this->deletedAt = new \DateTimeImmutable();
        $this->updatedAt = new \DateTimeImmutable();
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getUpdatedAt(): \DateTimeImmutable
    {
        return $this->updatedAt;
    }

    public function isDeleted(): bool
    {
        return null !== $this->deletedAt;
    }

    public function getDeletedAt(): ?\DateTimeImmutable
    {
        return $this->deletedAt;
    }

    public function getContractor(): Contractor
    {
        return $this->contractor;
    }

    public function getAmount(): Money
    {
        return new Money($this->amount);
    }

    public function isPaid(): bool
    {
        return $this->isPaid;
    }

    public function getDueDate(): \DateTimeImmutable
    {
        return $this->dueDate;
    }

    public function getUuid(): string
    {
        return $this->uuid;
    }

    /* @phpstan-ignore-next-line */
    #[ORM\PreUpdate]
    private function updateUpdatedAt(): void
    {
        $this->updatedAt = new \DateTimeImmutable();
    }
}
