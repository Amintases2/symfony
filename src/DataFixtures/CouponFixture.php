<?php

namespace App\DataFixtures;

use App\Entity\Coupon;
use Doctrine\Persistence\ObjectManager;
use Doctrine\Bundle\FixturesBundle\Fixture;

class CouponFixture extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        for ($i = 1; $i <= 10; $i++) {
            $coupon = new Coupon();
            $coupon->setCode('CODE_' . $i);
            $manager->persist($coupon);
        }

        $manager->flush();
    }
}
