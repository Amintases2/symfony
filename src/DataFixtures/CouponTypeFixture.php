<?php

namespace App\DataFixtures;

use App\Entity\CouponType;
use Doctrine\Persistence\ObjectManager;
use Doctrine\Bundle\FixturesBundle\Fixture;

class CouponTypeFixture extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $couponType = new CouponType();
        $couponType->setName('FIX_AMOUNT');

        $couponType2 = new CouponType();
        $couponType2->setName('PERCENTAGE');

        $manager->persist($couponType);
        $manager->persist($couponType2);

        $manager->flush();
    }
}
