<?php

declare(strict_types=1);

namespace App\DataFixtures\Bootstrap;

use App\Finance\Domain\Entity\Budget;
use App\Finance\Domain\ValueObject\Money;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Bundle\FixturesBundle\FixtureGroupInterface;
use Doctrine\Persistence\ObjectManager;

class BudgetFixture extends Fixture implements FixtureGroupInterface
{
    public static function getGroups(): array
    {
        return ['bootstrap'];
    }

    public function load(ObjectManager $manager): void
    {
        $data = $this->getBudgetData();

        foreach ($data as $budgetData) {
            $budget = new Budget($budgetData['name'], new Money($budgetData['balance']));
            $manager->persist($budget);
        }

        $manager->flush();
    }

    /** @return  array<array<string,string>> */
    private function getBudgetData(): array
    {
        return [
            ['name' => 'Marketing', 'balance' => '12000.00'],
            ['name' => 'R&D (Research & Development)', 'balance' => '25500.50'],
            ['name' => 'IT Infrastructure', 'balance' => '18750.75'],
            ['name' => 'Operations', 'balance' => '10000.00'],
            ['name' => 'Sales', 'balance' => '5500.25'],
            ['name' => 'Customer Support', 'balance' => '2000.00'],
            ['name' => 'Contingency Fund', 'balance' => '0.00'],
            ['name' => 'Special Projects', 'balance' => '-1200.50'],
            ['name' => 'HR & Recruitment', 'balance' => '8300.00'],
            ['name' => 'Executive Budget', 'balance' => '-500.00'],
        ];
    }
}
