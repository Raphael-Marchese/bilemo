<?php

declare(strict_types=1);

namespace App\Controller\User;

use App\Entity\Client;
use App\Entity\User;
use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\Cache;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Serializer\SerializerInterface;

class UserController extends AbstractController
{
    #[IsGranted('ROLE_CLIENT', message: 'You are not allowed to access to these information')]
    #[Route('/api/users', name: 'user', methods: ['GET'])]
    #[Cache(maxage: 3600, public: true, mustRevalidate: true)]
    public function getUserList(#[CurrentUser] ?Client $client, UserRepository $userRepository, SerializerInterface $serializer): JsonResponse
    {
        if (!$client){
            return $this->json(['error' => 'Unauthorized'], Response::HTTP_UNAUTHORIZED);
        }

        $userList = $userRepository->findByClient($client);
        $jsonUserList= $serializer->serialize($userList, 'json', ['groups' => User::USER_LIST]);
        return new JsonResponse($jsonUserList, Response::HTTP_OK, [], true);
    }

    #[IsGranted('ROLE_CLIENT', message: 'You are not allowed to access to these information')]
    #[Route('/api/users/{id}', name: 'detailUser', methods: ['GET'])]
    public function getDetailUser(#[CurrentUser] ?Client $client, User $user,  SerializerInterface $serializer): JsonResponse
    {
        if($user->client !== $client){
            return $this->json(['error' => 'Access Denied'], Response::HTTP_FORBIDDEN);
        }

        $jsonProduct= $serializer->serialize($user, 'json', ['groups' => User::USER_DETAIL]);
        return new JsonResponse($jsonProduct, Response::HTTP_OK, [], true);
    }
}