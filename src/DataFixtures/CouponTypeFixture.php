<?php

namespace App\DataFixtures;

use App\Entity\CouponType;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class CouponTypeFixture extends Fixture
{
    public const COUPON_TYPE_FIXED_REF = 'coupon-type-fixed';
    public const COUPON_TYPE_PERCENT_REF = 'coupon-type-percent';

    public function load(ObjectManager $manager): void
    {
        $fixedType = new CouponType();
        $fixedType->setName(CouponType::FIXED);
        $manager->persist($fixedType);
        $this->addReference(self::COUPON_TYPE_FIXED_REF, $fixedType);

        $percentType = new CouponType();
        $percentType->setName(CouponType::PERCENT);
        $manager->persist($percentType);
        $this->addReference(self::COUPON_TYPE_PERCENT_REF, $percentType);

        $manager->flush();
    }
}
