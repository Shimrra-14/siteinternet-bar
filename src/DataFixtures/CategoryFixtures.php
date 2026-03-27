<?php

namespace App\DataFixtures;

use App\Entity\Category;
use Doctrine\Persistence\ObjectManager;
use Doctrine\Bundle\FixturesBundle\Fixture;

class CategoryFixtures extends Fixture
{

public function load(ObjectManager $manager): void
    {
        $categories = ['musique', 'theatre'];

        foreach ($categories as $name) {
            $category = new Category();
            $category->setName($name);
            $manager->persist($category);

             $category->setInterface($name);

            $manager->persist($category);
        }


        $manager->flush();
    }
}


