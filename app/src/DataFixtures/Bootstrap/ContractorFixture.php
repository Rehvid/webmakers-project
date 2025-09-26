<?php

declare(strict_types=1);

namespace App\DataFixtures\Bootstrap;

use App\Finance\Domain\Entity\Contractor;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Bundle\FixturesBundle\FixtureGroupInterface;
use Doctrine\Persistence\ObjectManager;

class ContractorFixture extends Fixture implements FixtureGroupInterface
{
    /** @var array<array<string,mixed>> */
    public const array CONTRACTORS = [
        ['name' => 'Acme Corp.'],
        ['name' => 'Beta Solutions'],
        ['name' => 'Gamma Industries'],
        ['name' => 'Delta LLC'],
        ['name' => 'Epsilon Ltd.'],
        ['name' => 'Zeta Technologies'],
        ['name' => 'Eta Services'],
        ['name' => 'Theta Enterprises'],
        ['name' => 'Iota Group'],
        ['name' => 'Kappa Consulting'],
    ];

    public static function getGroups(): array
    {
        return ['bootstrap'];
    }

    public function load(ObjectManager $manager): void
    {
        foreach (self::CONTRACTORS as $contractorData) {
            $contractor = new Contractor($contractorData['name']);
            $manager->persist($contractor);

            $this->addReference('contractor_'.str_replace(' ', '_', $contractorData['name']), $contractor);
        }

        $manager->flush();
    }
}
