<?php

declare(strict_types=1);

namespace App\DataFixtures\Bootstrap;

use App\Finance\Domain\Entity\Contractor;
use App\Finance\Domain\Entity\Invoice;
use App\Finance\Domain\ValueObject\Money;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Bundle\FixturesBundle\FixtureGroupInterface;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class InvoiceFixture extends Fixture implements FixtureGroupInterface, DependentFixtureInterface
{
    public static function getGroups(): array
    {
        return ['bootstrap'];
    }

    public function getDependencies(): array
    {
        return [
            ContractorFixture::class,
        ];
    }

    public function load(ObjectManager $manager): void
    {
        $contractorReferences = $this->getContractorReferences();
        $data = $this->getInvoicesData(new \DateTimeImmutable());

        foreach ($data as $row) {
            $invoice = new Invoice(
                $this->pickRandomContractor($contractorReferences),
                new Money($row['amount']),
                $row['isPaid'],
                $row['dueDate']
            );

            $manager->persist($invoice);
        }

        $manager->flush();
    }

    /** @return Contractor[] */
    private function getContractorReferences(): array
    {
        $contractorReferences = [];
        foreach (ContractorFixture::CONTRACTORS as $contractorData) {
            $referenceName = 'contractor_'.str_replace(' ', '_', $contractorData['name']);
            $contractorReferences[] = $this->getReference($referenceName, Contractor::class);
        }

        return $contractorReferences;
    }

    /**
     * @return array<int, array{
     *     amount: string,
     *     isPaid: bool,
     *     dueDate: \DateTimeImmutable
     * }>
     */
    private function getInvoicesData(\DateTimeImmutable $now): array
    {
        return [
            [
                'amount' => '12000.00',
                'isPaid' => false,
                'dueDate' => $now->sub(new \DateInterval('P10D')),
            ],
            [
                'amount' => '5000.00',
                'isPaid' => false,
                'dueDate' => $now->sub(new \DateInterval('P30D')),
            ],
            [
                'amount' => '7800.00',
                'isPaid' => false,
                'dueDate' => $now->add(new \DateInterval('P15D')),
            ],
            [
                'amount' => '11000.00',
                'isPaid' => true,
                'dueDate' => $now->sub(new \DateInterval('P5D')),
            ],
            [
                'amount' => '16000.00',
                'isPaid' => false,
                'dueDate' => $now->sub(new \DateInterval('P1D')),
            ],
            [
                'amount' => '9999.99',
                'isPaid' => false,
                'dueDate' => $now->add(new \DateInterval('P60D')),
            ],
            [
                'amount' => '3000.00',
                'isPaid' => true,
                'dueDate' => $now->add(new \DateInterval('P2D')),
            ],
            [
                'amount' => '7500.00',
                'isPaid' => false,
                'dueDate' => $now->sub(new \DateInterval('P45D')),
            ],
            [
                'amount' => '13250.99',
                'isPaid' => false,
                'dueDate' => $now->add(new \DateInterval('P7D')),
            ],
            [
                'amount' => '5999.99',
                'isPaid' => false,
                'dueDate' => $now->sub(new \DateInterval('P3D')),
            ],
        ];
    }

    /** @param Contractor[] $contractorReferences */
    private function pickRandomContractor(array $contractorReferences): Contractor
    {
        return $contractorReferences[array_rand($contractorReferences)];
    }
}
