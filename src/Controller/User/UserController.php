<?php

declare(strict_types=1);

namespace App\Controller\User;

use App\Dto\UserDto;
use App\Entity\Client;
use App\Entity\User;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use JMS\Serializer\SerializationContext;
use JMS\Serializer\SerializerInterface;
use Psr\Cache\InvalidArgumentException;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\Cache;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Contracts\Cache\ItemInterface;
use Symfony\Contracts\Cache\TagAwareCacheInterface;

class UserController extends AbstractController
{
    public function __construct(private TagAwareCacheInterface $cache)
    {
    }

    #[IsGranted('ROLE_CLIENT', message: 'You are not allowed to access to these information')]
    #[Route('/api/users', name: 'users', methods: ['GET'])]
    #[Cache(maxage: 3600, public: false, mustRevalidate: true)]
    public function getUserList(
        #[CurrentUser] ?Client $client,
        UserRepository $userRepository,
        SerializerInterface $serializer
    ): JsonResponse {
        if (!$client) {
            return $this->json(['error' => 'Unauthorized'], Response::HTTP_UNAUTHORIZED);
        }

        $jsonUserList = $this->cache->get(
            'user_list',
            function (ItemInterface $item) use ($client, $userRepository, $serializer) {
                $item->tag('user_list');
                //I let this dump to ensure that cache is working well
                dump("Cache MISS : génération de la liste utilisateur");

                $userList = $userRepository->findByClient($client);
                $context = SerializationContext::create()
                    ->setGroups([User::USER_LIST])
                    ->enableMaxDepthChecks();


                return $serializer->serialize($userList, 'json', $context);
            }
        );

        return new JsonResponse($jsonUserList, Response::HTTP_OK, [], true);
    }

    #[IsGranted('ROLE_CLIENT', message: 'You are not allowed to access to these information')]
    #[Route('/api/users/{id}', name: 'detailUser', methods: ['GET'])]
    public function getDetailUser(
        #[CurrentUser] ?Client $client,
        User $user,
        SerializerInterface $serializer
    ): JsonResponse {
        if ($user->client !== $client) {
            return $this->json(['error' => 'Access Denied'], Response::HTTP_FORBIDDEN);
        }
        $context = SerializationContext::create()
            ->setGroups([User::USER_DETAIL])
            ->enableMaxDepthChecks();

        $jsonUser = $serializer->serialize($user, 'json', $context);
        return new JsonResponse($jsonUser, Response::HTTP_OK, [], true);
    }

    /**
     * @throws InvalidArgumentException
     */
    #[IsGranted('ROLE_CLIENT', message: 'You are not allowed to access to these information')]
    #[Route('/api/users', name: 'createUser', methods: ['POST'], format: 'json')]
    public function createUser(
        #[CurrentUser] ?Client $client,
        #[MapRequestPayload] UserDto $userDto,
        UserPasswordHasherInterface $passwordHasher,
        EntityManagerInterface $entityManager
    ): JsonResponse {
        if (!$client) {
            return $this->json(['error' => 'Access Denied'], Response::HTTP_FORBIDDEN);
        }

        $user = new User();
        $user->email = $userDto->email;
        $user->password = $passwordHasher->hashPassword($user, $userDto->plainPassword);
        $user->client = $client;

        $this->cache->invalidateTags(['user_list']);

        $entityManager->persist($user);
        $entityManager->flush();

        return new JsonResponse(["id" => $user->id, "email" => $user->email], Response::HTTP_CREATED);
    }

    /**
     * @throws InvalidArgumentException
     */
    #[IsGranted('ROLE_CLIENT', message: 'You are not allowed to access to these information')]
    #[Route('/api/users/{id}', name: 'deleteUser', methods: ['DELETE'])]
    public function deleteUser(
        #[CurrentUser] ?Client $client,
        User $user,
        EntityManagerInterface $entityManager
    ): JsonResponse {
        if ($user->client !== $client) {
            return $this->json(['error' => 'Access Denied'], Response::HTTP_FORBIDDEN);
        }
        $this->cache->invalidateTags(['user_list']);
        $entityManager->remove($user);
        $entityManager->flush();

        return new JsonResponse(null, Response::HTTP_NO_CONTENT);
    }
}