<?php

namespace App\Controller;

use App\Service\BlogArticleCatalog;
use App\Service\ServiceLandingCatalog;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class BlogController extends AbstractController
{
    public function __construct(
        private readonly BlogArticleCatalog $blogCatalog,
        private readonly ServiceLandingCatalog $serviceLandingCatalog,
    ) {
    }

    #[Route('/blog', name: 'app_blog', methods: ['GET'])]
    public function index(): Response
    {
        return $this->render('blog/index.html.twig', [
            'articles' => $this->blogCatalog->all(),
        ]);
    }

    #[Route('/blog/{slug}', name: 'app_blog_show', methods: ['GET'])]
    public function show(string $slug): Response
    {
        $article = $this->blogCatalog->findBySlug($slug);
        if (null === $article) {
            throw $this->createNotFoundException('Artículo no encontrado.');
        }

        $relatedService = null;
        if (!empty($article['relatedServiceSlug'])) {
            $relatedService = $this->serviceLandingCatalog->findBySlug((string) $article['relatedServiceSlug']);
        }

        $otherArticles = array_values(array_filter(
            $this->blogCatalog->all(),
            static fn (array $item): bool => $item['slug'] !== $slug
        ));

        return $this->render('blog/show.html.twig', [
            'article' => $article,
            'related_service' => $relatedService,
            'other_articles' => $otherArticles,
        ]);
    }
}
