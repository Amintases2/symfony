<?php

namespace App\DataFixtures;

use App\Entity\CountryTaxRate;
use Doctrine\Persistence\ObjectManager;
use Doctrine\Bundle\FixturesBundle\Fixture;

class CountryTaxRateFixture extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $countryTaxRate = new CountryTaxRate();
        $countryTaxRate->setCode('DE');
        $countryTaxRate->setRate(19);

        $countryTaxRate2 = new CountryTaxRate();
        $countryTaxRate2->setCode('IT');
        $countryTaxRate2->setRate(22);

        $countryTaxRate3 = new CountryTaxRate();
        $countryTaxRate3->setCode('GR');
        $countryTaxRate3->setRate(24);

        $countryTaxRate4 = new CountryTaxRate();
        $countryTaxRate4->setCode('FR');
        $countryTaxRate4->setRate(20);

        $manager->persist($countryTaxRate);
        $manager->persist($countryTaxRate2);
        $manager->persist($countryTaxRate3);
        $manager->persist($countryTaxRate4);

        $manager->flush();
    }
}
