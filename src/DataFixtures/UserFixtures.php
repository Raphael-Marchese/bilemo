<?php

declare(strict_types=1);

namespace App\DataFixtures;

use App\Entity\Client;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;


class UserFixtures extends Fixture
{
    public function __construct(private readonly UserPasswordHasherInterface $passwordHasher)
    {
    }

    public function load(ObjectManager $manager): void
    {
        $user1 = new User();
        $user1->email = 'user1@backmarket.com';
        $user1->password = $this->passwordHasher->hashPassword(
            $user1,
            'password123'
        );
        $user1->client = $this->getReference(ClientFixtures::CLIENT_BACK_MARKET, Client::class);
        $manager->persist($user1);

        $user2 = new User();
        $user2->email = 'user2@backmarket.com';
        $user2->password = $this->passwordHasher->hashPassword(
            $user2,
            'password123'
        );
        $user2->client = $this->getReference(ClientFixtures::CLIENT_BACK_MARKET, Client::class);
        $manager->persist($user2);

        $user3 = new User();
        $user3->email = 'user1@rakuten.com';
        $user3->password = $this->passwordHasher->hashPassword(
            $user3,
            'password123'
        );
        $user3->client = $this->getReference(ClientFixtures::CLIENT_RAKUTEN, Client::class);
        $manager->persist($user3);

        $user4 = new User();
        $user4->email = 'user2@rakuten.com';
        $user4->password = $this->passwordHasher->hashPassword(
            $user4,
            'password123'
        );
        $user4->client = $this->getReference(ClientFixtures::CLIENT_RAKUTEN, Client::class);
        $manager->persist($user4);

        $user5 = new User();
        $user5->email = 'user1@amazon.com';
        $user5->password = $this->passwordHasher->hashPassword(
            $user5,
            'password123'
        );
        $user5->client = $this->getReference(ClientFixtures::CLIENT_AMAZON, Client::class);
        $manager->persist($user5);

        $user6 = new User();
        $user6->email = 'user2@amazon.com';
        $user6->password = $this->passwordHasher->hashPassword(
            $user6,
            'password123'
        );
        $user6->client = $this->getReference(ClientFixtures::CLIENT_AMAZON, Client::class);
        $manager->persist($user6);

        $manager->flush();
    }
}