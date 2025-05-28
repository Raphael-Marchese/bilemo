<?php

namespace App\Entity;

use App\Repository\ProductRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;

#[ORM\Entity(repositoryClass: ProductRepository::class)]
class Product
{
    const PRODUCT_LIST = "product-list";
    const PRODUCT_DETAIL = "product-detail";

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups([self::PRODUCT_LIST, self::PRODUCT_DETAIL])]
    public ?int $id = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups([self::PRODUCT_LIST, self::PRODUCT_DETAIL])]
    public ?string $name = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups([self::PRODUCT_LIST, self::PRODUCT_DETAIL])]
    public ?string $brand = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups([self::PRODUCT_LIST, self::PRODUCT_DETAIL])]
    public ?string $model = null;

    #[ORM\Column(nullable: true)]
    #[Groups([self::PRODUCT_DETAIL])]
    public ?\DateTimeImmutable $releasedAt = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    #[Groups([self::PRODUCT_LIST, self::PRODUCT_DETAIL])]
    public ?string $description = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups([self::PRODUCT_DETAIL])]
    public ?string $color = null;

    #[ORM\Column(nullable: true)]
    #[Groups([self::PRODUCT_LIST, self::PRODUCT_DETAIL])]
    public ?int $price = null;

    #[ORM\Column(nullable: true)]
    #[Groups([self::PRODUCT_LIST, self::PRODUCT_DETAIL])]
    public ?bool $isAvailable = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups([self::PRODUCT_DETAIL])]
    public ?string $operatingSystem = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups([self::PRODUCT_DETAIL])]
    public ?string $processor = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups([self::PRODUCT_DETAIL])]
    public ?string $ram = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups([self::PRODUCT_DETAIL])]
    public ?string $storage = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups([self::PRODUCT_DETAIL])]
    public ?string $screenSize = null;

    #[ORM\Column(type: Types::ARRAY, nullable: true)]
    #[Groups([self::PRODUCT_LIST, self::PRODUCT_DETAIL])]
    public ?array $images = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups([self::PRODUCT_DETAIL])]
    public ?string $batteryCapacity = null;

    #[ORM\Column(nullable: true)]
    #[Groups([self::PRODUCT_DETAIL])]
    public ?bool $hasFastCharging = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups([self::PRODUCT_DETAIL])]
    public ?string $wifi = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups([self::PRODUCT_DETAIL])]
    public ?string $bluetooth = null;

    #[ORM\Column(nullable: true)]
    #[Groups([self::PRODUCT_DETAIL])]
    public ?bool $hasNfc = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups([self::PRODUCT_DETAIL])]
    public ?string $usbPort = null;

    #[ORM\Column(nullable: true)]
    #[Groups([self::PRODUCT_DETAIL])]
    public ?bool $hasHeadphoneJack = null;

    #[ORM\Column(nullable: true)]
    #[Groups([self::PRODUCT_DETAIL])]
    public ?bool $hasDualSim = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups([self::PRODUCT_DETAIL])]
    public ?string $height = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups([self::PRODUCT_DETAIL])]
    public ?string $width = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups([self::PRODUCT_DETAIL])]
    public ?string $weight = null;

}
