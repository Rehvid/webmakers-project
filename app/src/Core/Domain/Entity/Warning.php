<?php

declare(strict_types=1);

namespace App\Core\Domain\Entity;

use App\Core\Domain\Enum\WarningCategory;
use App\Core\Domain\Enum\WarningObjectType;
use App\Core\Infrastructure\Repository\Doctrine\WarningRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: WarningRepository::class)]
#[ORM\HasLifecycleCallbacks]
class Warning
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private int $id;

    #[ORM\Column(type: 'string', enumType: WarningObjectType::class)]
    private WarningObjectType $objectType;

    #[ORM\Column(type: 'integer')]
    private int $objectId;

    #[ORM\Column(type: 'string', enumType: WarningCategory::class)]
    private WarningCategory $category;

    #[ORM\Column(type: 'datetime_immutable')]
    private \DateTimeImmutable $createdAt;

    #[ORM\Column(type: 'datetime_immutable')]
    private \DateTimeImmutable $updatedAt;

    #[ORM\Column(type: 'datetime_immutable', nullable: true)]
    private ?\DateTimeImmutable $deletedAt = null;

    public function __construct(WarningObjectType $objectType, int $objectId, WarningCategory $category)
    {
        $this->objectType = $objectType;
        $this->objectId = $objectId;
        $this->category = $category;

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

    public function getCategory(): WarningCategory
    {
        return $this->category;
    }

    public function getObjectType(): WarningObjectType
    {
        return $this->objectType;
    }

    public function getObjectId(): int
    {
        return $this->objectId;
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

    /* @phpstan-ignore-next-line */
    #[ORM\PreUpdate]
    private function updateUpdatedAt(): void
    {
        $this->updatedAt = new \DateTimeImmutable();
    }
}
