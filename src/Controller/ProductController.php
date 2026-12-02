<?php

namespace App\Controller;

use App\Entity\Category;
use App\Entity\Product;
use App\Repository\ProductRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\Normalizer\AbstractNormalizer;
use Symfony\Component\Serializer\SerializerInterface;

#[Route('/api/products', name: 'api_product_', format: 'json')]
final class ProductController extends AbstractController
{
    public function __construct(
        private readonly ProductRepository $repository,
        private readonly EntityManagerInterface $em,
        private readonly SerializerInterface $serializer,
    ) {
    }

    #[Route('', name: 'product_list', methods: ['GET'])]
    public function list(ProductRepository $repository): JsonResponse
    {
        return $this->json($repository->findAll(), 200, [], ['groups' => 'product:list']);
    }

    // TP : écrire ici show(), create(), puis (facultatif) update() et delete().

    #[Route('/{id<\d+>}', name: 'show', methods: ['GET'])]
    public function show(Product $product): JsonResponse
    {
        return $this->json($product, 200, [], ['groups' => ['product:item', 'category:list']]);
    }

    #[Route('/{reference<P-\d{3}>}', name: 'product_show_reference', methods: ['GET'])]
    public function showByReference(
        #[MapEntity(mapping: ['reference' => 'reference'])] Product $product,
    ): JsonResponse {
        return $this->json($this->summarize($product));
    }

    #[Route('/categories/{id<\d+>}/products', name: 'category_products', methods: ['GET'])]
    public function byCategory(Category $category, ProductRepository $repository): JsonResponse
    {
        $products = $repository->findBy(['category' => $category], ['name' => 'ASC']);
        return $this->json(array_map($this->summarize(...), $products));
    }

    private function summarize(Product $product): array
    {
        return [
            'id' => $product->getId(),
            'name' => $product->getName(),
            'unitPrice' => $product->getUnitPrice(),
            'url' => $this->generateUrl('api_product_show', ['id' => $product->getId()]),
        ];
    }
}
