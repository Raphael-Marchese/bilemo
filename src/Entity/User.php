<?php

namespace App\Entity;

use App\Repository\UserRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Serializer\Attribute\Groups;

#[ORM\Entity(repositoryClass: UserRepository::class)]
#[ORM\Table(name: '`user`')]
class User implements PasswordAuthenticatedUserInterface, UserInterface
{
    const USER_LIST = "user-list";
    const USER_DETAIL = "user-detail";

    const USER_WRITE = "user-write";

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups([self::USER_LIST, self::USER_DETAIL])]
    public ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Groups([self::USER_LIST, self::USER_DETAIL])]
    public ?string $email = null;

    #[ORM\Column(length: 255)]
    public ?string $password = null;

    #[ORM\ManyToOne(inversedBy: 'users')]
    #[Groups([self::USER_DETAIL, self::USER_WRITE])]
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
}
