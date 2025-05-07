<?php

declare(strict_types=1);

namespace App\DataFixtures;

use App\Entity\Client;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class ClientFixtures extends Fixture
{

    public const CLIENT_BACK_MARKET = 'client_back_market';
    public const CLIENT_RAKUTEN = 'client_rakuten';
    public const CLIENT_AMAZON = 'client_amazon';

    public function load(ObjectManager $manager): void
    {
        $client1 = new Client();
        $client1->name = 'Back market';
        $this->addReference(self::CLIENT_BACK_MARKET, $client1);
        $manager->persist($client1);


        $client2 = new Client();
        $client2->name = 'Rakuten';
        $this->addReference(self::CLIENT_RAKUTEN, $client2);
        $manager->persist($client2);

        $client3 = new Client();
        $client3->name = 'Amazon';
        $this->addReference(self::CLIENT_AMAZON, $client3);
        $manager->persist($client3);

        $manager->flush();
    }
}