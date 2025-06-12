<?php

namespace App\Entity;

use App\Repository\UserRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;
use JMS\Serializer\Annotation\Groups;
use JMS\Serializer\Annotation as Serializer;
use Hateoas\Configuration\Annotation as Hateoas;

#[ORM\Entity(repositoryClass: UserRepository::class)]
#[ORM\Table(name: '"user"')]
#[Serializer\XmlRoot('user')]
#[Hateoas\Relation(
    "self",
    href: new Hateoas\Route(
        self::USER_DETAIL,
        parameters: ["id" => "expr(object.getId())"]
    ),
    exclusion: new Hateoas\Exclusion(
        groups: [self::USER_LIST, self::USER_DETAIL],
        sinceVersion: null,
        untilVersion: null
    )
)]
/**
 * Relation "list" => collection de users
 * N’apparaît que dans le groupe USER_LIST
 */
#[Hateoas\Relation(
    "list",
    href: new Hateoas\Route(
        self::USER_LIST
    ),
    exclusion: new Hateoas\Exclusion(
        groups: [self::USER_LIST, self::USER_DETAIL],
        sinceVersion: null,
        untilVersion: null
    )
)]
#[Hateoas\Relation(
    "post",
    href: new Hateoas\Route(
        'createUser',
    ),
    exclusion: new Hateoas\Exclusion(
        groups: [self::USER_LIST, self::USER_DETAIL],
        sinceVersion: null,
        untilVersion: null
    )
)]
#[Hateoas\Relation(
    "delete",
    href: new Hateoas\Route(
        'deleteUser',
        parameters: ["id" => "expr(object.getId())"]
    ),
    exclusion: new Hateoas\Exclusion(
        groups: [self::USER_LIST, self::USER_DETAIL],
        sinceVersion: null,
        untilVersion: null
    )
)]
class User implements PasswordAuthenticatedUserInterface, UserInterface
{
    public const USER_LIST = "users";
    public const USER_DETAIL = "detailUser";

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Serializer\XmlAttribute]
    #[Serializer\Groups([self::USER_LIST, self::USER_DETAIL])]
    public ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Serializer\Groups([self::USER_LIST, self::USER_DETAIL])]
    public ?string $email = null;

    #[ORM\Column(length: 255)]
    public ?string $password = null;

    #[ORM\ManyToOne(inversedBy: 'users')]
    #[Serializer\Groups([self::USER_DETAIL])]
    #[ORM\JoinColumn(nullable: false)]
    public ?Client $client = null;

    public function getPassword(): ?string
    {
        return $this->password;
    }

    #[Groups([self::USER_DETAIL])]
    public function getRoles(): array
    {
        return ['ROLE_USER'];
    }

    public function eraseCredentials(): void
    {
        $this->password = null;
    }

    public function getUserIdentifier(): string
    {
        return (string)$this->email;
    }

    public function getId(): ?int
    {
        return $this->id;
    }
}
