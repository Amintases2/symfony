<?php

namespace App\DataFixtures;

use App\Entity\Product;
use Doctrine\Persistence\ObjectManager;
use Doctrine\Bundle\FixturesBundle\Fixture;

class ProductFixture extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $product = new Product();
        $product->setName('Product for 10');
        $product->setPrice(10);
        $manager->persist($product);

        $product2 = new Product();
        $product2->setName('Product for 20');
        $product2->setPrice(20);
        $manager->persist($product2);

        $manager->flush();
    }
}
