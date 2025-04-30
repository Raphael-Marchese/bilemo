<?php

namespace App\Entity;

use App\Repository\ProductRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ProductRepository::class)]
class Product
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    public ?int $id = null;

    #[ORM\Column(length: 255, nullable: true)]
    public ?string $name = null;

    #[ORM\Column(length: 255, nullable: true)]
    public ?string $brand = null;

    #[ORM\Column(length: 255, nullable: true)]
    public ?string $model = null;

    #[ORM\Column(nullable: true)]
    public ?\DateTimeImmutable $releasedAt = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    public ?string $description = null;

    #[ORM\Column(length: 255, nullable: true)]
    public ?string $color = null;

    #[ORM\Column(nullable: true)]
    public ?int $price = null;

    #[ORM\Column(nullable: true)]
    public ?bool $isAvailable = null;

    #[ORM\Column(length: 255, nullable: true)]
    public ?string $operatingSystem = null;

    #[ORM\Column(length: 255, nullable: true)]
    public ?string $processor = null;

    #[ORM\Column(length: 255, nullable: true)]
    public ?string $ram = null;

    #[ORM\Column(length: 255, nullable: true)]
    public ?string $storage = null;

    #[ORM\Column(length: 255, nullable: true)]
    public ?string $screenSize = null;

    #[ORM\Column(type: Types::ARRAY, nullable: true)]
    public ?array $images = null;

    #[ORM\Column(length: 255, nullable: true)]
    public ?string $batteryCapacity = null;

    #[ORM\Column(nullable: true)]
    public ?bool $hasFastCharging = null;

    #[ORM\Column(length: 255, nullable: true)]
    public ?string $wifi = null;

    #[ORM\Column(length: 255, nullable: true)]
    public ?string $bluetooth = null;

    #[ORM\Column(nullable: true)]
    public ?bool $hasNfc = null;

    #[ORM\Column(length: 255, nullable: true)]
    public ?string $usbPort = null;

    #[ORM\Column(nullable: true)]
    public ?bool $hasHeadphoneJack = null;

    #[ORM\Column(nullable: true)]
    public ?bool $hasDualSim = null;

    #[ORM\Column(length: 255, nullable: true)]
    public ?string $height = null;

    #[ORM\Column(length: 255, nullable: true)]
    public ?string $width = null;

    #[ORM\Column(length: 255, nullable: true)]
    public ?string $weight = null;

}
