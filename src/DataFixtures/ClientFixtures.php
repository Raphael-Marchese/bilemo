<?php

declare(strict_types=1);

namespace App\DataFixtures;

use App\Entity\Client;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class ClientFixtures extends Fixture
{

    public function __construct(private readonly UserPasswordHasherInterface $passwordHasher)
    {
    }

    public const CLIENT_BACK_MARKET = 'client_back_market';
    public const CLIENT_RAKUTEN = 'client_rakuten';
    public const CLIENT_AMAZON = 'client_amazon';

    public function load(ObjectManager $manager): void
    {
        $client1 = new Client();
        $client1->name = 'Back market';
        $client1->email = 'client@backmarket.com';
        $client1->password = $this->passwordHasher->hashPassword(
            $client1,
            'password123'
        );
        $this->addReference(self::CLIENT_BACK_MARKET, $client1);
        $manager->persist($client1);


        $client2 = new Client();
        $client2->name = 'Rakuten';
        $client2->email = 'client@rakuten.com';
        $client2->password = $this->passwordHasher->hashPassword(
            $client2,
            'password123'
        );
        $this->addReference(self::CLIENT_RAKUTEN, $client2);
        $manager->persist($client2);

        $client3 = new Client();
        $client3->name = 'Amazon';
        $client3->email = 'client@amazon.com';
        $client3->password = $this->passwordHasher->hashPassword(
            $client3,
            'password123'
        );
        $this->addReference(self::CLIENT_AMAZON, $client3);
        $manager->persist($client3);

        $manager->flush();
    }
}