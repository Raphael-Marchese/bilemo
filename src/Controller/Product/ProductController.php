<?php

namespace App\Controller\Product;

use App\Entity\Product;
use App\Repository\ProductRepository;
use JMS\Serializer\SerializationContext;
use JMS\Serializer\SerializerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\Cache;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class ProductController extends AbstractController
{
    #[IsGranted('ROLE_CLIENT', message: 'You are not allowed to access to these information')]
    #[Route('/api/products', name: 'product', methods: ['GET'])]
    #[Cache(maxage: 3600, public: true, mustRevalidate: true)]
    public function getProductList(
        ProductRepository $productRepository,
        SerializerInterface $serializer,
    ): JsonResponse {
        $productList = $productRepository->findAll();

        $context = SerializationContext::create()
            ->setGroups([Product::PRODUCT_LIST])
            ->enableMaxDepthChecks();

        $jsonProductList = $serializer->serialize($productList, 'json', $context);
        return new JsonResponse($jsonProductList, Response::HTTP_OK, [], true);
    }

    #[IsGranted('ROLE_CLIENT', message: 'You are not allowed to access to these information')]
    #[Route('/api/products/{id}', name: 'detailProduct', methods: ['GET'])]
    public function getDetailProduct(Product $product, SerializerInterface $serializer): JsonResponse
    {
        $context = SerializationContext::create()
            ->setGroups([Product::PRODUCT_DETAIL])
            ->enableMaxDepthChecks();

        $jsonProduct = $serializer->serialize($product, 'json', $context);
        return new JsonResponse($jsonProduct, Response::HTTP_OK, [], true);
    }

}
