<?php

declare(strict_types=1);

namespace App\Controller\Doc;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class DocController extends AbstractController
{
    #[Route('/docs', name: 'api_docs')]
    public function index(): Response
    {
        $html = file_get_contents(__DIR__ . '/../../../public/docs.html');
        return new Response($html, 200, ['Content-Type' => 'text/html']);
    }
}