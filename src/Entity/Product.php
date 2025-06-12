<?php

namespace App\Entity;

use App\Repository\ProductRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use JMS\Serializer\Annotation as Serializer;
use Hateoas\Configuration\Annotation as Hateoas;

#[ORM\Entity(repositoryClass: ProductRepository::class)]
#[Serializer\XmlRoot('product')]
#[Hateoas\Relation(
    "self",
    href: new Hateoas\Route(
        Product::PRODUCT_DETAIL,
        parameters: ["id" => "expr(object.getId())"]
    ),
    exclusion: new Hateoas\Exclusion(
        groups: [self::PRODUCT_LIST, self::PRODUCT_DETAIL],
        sinceVersion: null,
        untilVersion: null
    )
)]

/**
 * Relation "list" => collection de produits
 * N’apparaît que dans le groupe PRODUCT_LIST
 */
#[Hateoas\Relation(
    "list",
    href: new Hateoas\Route(
        Product::PRODUCT_LIST
    ),
    exclusion: new Hateoas\Exclusion(
        groups: [self::PRODUCT_LIST, self::PRODUCT_DETAIL],
        sinceVersion: null,
        untilVersion: null
    )
)]
class Product
{
    public const PRODUCT_LIST   = 'product';
    public const PRODUCT_DETAIL = 'detailProduct';

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Serializer\XmlAttribute]
    #[Serializer\Groups([self::PRODUCT_LIST, self::PRODUCT_DETAIL])]
    public ?int $id = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Serializer\Groups([self::PRODUCT_LIST, self::PRODUCT_DETAIL])]
    public ?string $name = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Serializer\Groups([self::PRODUCT_LIST, self::PRODUCT_DETAIL])]
    public ?string $brand = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Serializer\Groups([self::PRODUCT_LIST, self::PRODUCT_DETAIL])]
    public ?string $model = null;

    #[ORM\Column(nullable: true)]
    #[Serializer\Groups([self::PRODUCT_DETAIL])]
    public ?\DateTimeImmutable $releasedAt = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    #[Serializer\Groups([self::PRODUCT_LIST, self::PRODUCT_DETAIL])]
    public ?string $description = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Serializer\Groups([self::PRODUCT_DETAIL])]
    public ?string $color = null;

    #[ORM\Column(nullable: true)]
    #[Serializer\Groups([self::PRODUCT_LIST, self::PRODUCT_DETAIL])]
    public ?int $price = null;

    #[ORM\Column(nullable: true)]
    #[Serializer\Groups([self::PRODUCT_LIST, self::PRODUCT_DETAIL])]
    public ?bool $isAvailable = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Serializer\Groups([self::PRODUCT_DETAIL])]
    public ?string $operatingSystem = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Serializer\Groups([self::PRODUCT_DETAIL])]
    public ?string $processor = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Serializer\Groups([self::PRODUCT_DETAIL])]
    public ?string $ram = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Serializer\Groups([self::PRODUCT_DETAIL])]
    public ?string $storage = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Serializer\Groups([self::PRODUCT_DETAIL])]
    public ?string $screenSize = null;

    #[ORM\Column(type: Types::ARRAY, nullable: true)]
    #[Serializer\Groups([self::PRODUCT_LIST, self::PRODUCT_DETAIL])]
    public ?array $images = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Serializer\Groups([self::PRODUCT_DETAIL])]
    public ?string $batteryCapacity = null;

    #[ORM\Column(nullable: true)]
    #[Serializer\Groups([self::PRODUCT_DETAIL])]
    public ?bool $hasFastCharging = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Serializer\Groups([self::PRODUCT_DETAIL])]
    public ?string $wifi = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Serializer\Groups([self::PRODUCT_DETAIL])]
    public ?string $bluetooth = null;

    #[ORM\Column(nullable: true)]
    #[Serializer\Groups([self::PRODUCT_DETAIL])]
    public ?bool $hasNfc = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Serializer\Groups([self::PRODUCT_DETAIL])]
    public ?string $usbPort = null;

    #[ORM\Column(nullable: true)]
    #[Serializer\Groups([self::PRODUCT_DETAIL])]
    public ?bool $hasHeadphoneJack = null;

    #[ORM\Column(nullable: true)]
    #[Serializer\Groups([self::PRODUCT_DETAIL])]
    public ?bool $hasDualSim = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Serializer\Groups([self::PRODUCT_DETAIL])]
    public ?string $height = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Serializer\Groups([self::PRODUCT_DETAIL])]
    public ?string $width = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Serializer\Groups([self::PRODUCT_DETAIL])]
    public ?string $weight = null;

    public function getId(): ?int
    {
        return $this->id;
    }
}
