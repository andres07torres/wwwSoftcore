<?php

namespace App\Controller;

use App\Service\BlogArticleCatalog;
use App\Service\CaseStudyCatalog;
use App\Service\ServiceLandingCatalog;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

final class SitemapController extends AbstractController
{
    public function __construct(
        private readonly ServiceLandingCatalog $serviceLandingCatalog,
        private readonly CaseStudyCatalog $caseStudyCatalog,
        private readonly BlogArticleCatalog $blogCatalog,
        private readonly UrlGeneratorInterface $urlGenerator,
    ) {
    }

    #[Route('/sitemap.xml', name: 'app_sitemap', methods: ['GET'])]
    public function index(Request $request): Response
    {
        $host = $request->getHost();
        $baseUrl = in_array($host, ['softcorec.com', 'www.softcorec.com'], true)
            ? 'https://softcorec.com'
            : $request->getSchemeAndHttpHost();

        $today = (new \DateTimeImmutable())->format('Y-m-d');

        /** @var list<array{loc: string, lastmod: string, changefreq: string, priority: string}> $urls */
        $urls = [
            ['loc' => $baseUrl . $this->urlGenerator->generate('app_home'), 'lastmod' => $today, 'changefreq' => 'weekly', 'priority' => '1.0'],
            ['loc' => $baseUrl . $this->urlGenerator->generate('app_about'), 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.8'],
            ['loc' => $baseUrl . $this->urlGenerator->generate('app_services'), 'lastmod' => $today, 'changefreq' => 'weekly', 'priority' => '0.9'],
            ['loc' => $baseUrl . $this->urlGenerator->generate('app_methodology'), 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.8'],
            ['loc' => $baseUrl . $this->urlGenerator->generate('app_technology'), 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.8'],
            ['loc' => $baseUrl . $this->urlGenerator->generate('app_case_studies'), 'lastmod' => $today, 'changefreq' => 'weekly', 'priority' => '0.8'],
            ['loc' => $baseUrl . $this->urlGenerator->generate('app_blog'), 'lastmod' => $today, 'changefreq' => 'weekly', 'priority' => '0.8'],
            ['loc' => $baseUrl . $this->urlGenerator->generate('app_internships'), 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.7'],
        ];

        foreach ($this->serviceLandingCatalog->slugs() as $slug) {
            $urls[] = [
                'loc' => $baseUrl . $this->urlGenerator->generate('app_service_detail', ['slug' => $slug]),
                'lastmod' => $today,
                'changefreq' => 'weekly',
                'priority' => '0.9',
            ];
        }

        foreach ($this->caseStudyCatalog->slugs() as $slug) {
            $urls[] = [
                'loc' => $baseUrl . $this->urlGenerator->generate('app_case_study_detail', ['slug' => $slug]),
                'lastmod' => $today,
                'changefreq' => 'monthly',
                'priority' => '0.8',
            ];
        }

        foreach ($this->blogCatalog->all() as $article) {
            $urls[] = [
                'loc' => $baseUrl . $this->urlGenerator->generate('app_blog_show', ['slug' => $article['slug']]),
                'lastmod' => (string) ($article['updatedAt'] ?? $article['publishedAt'] ?? $today),
                'changefreq' => 'monthly',
                'priority' => '0.7',
            ];
        }

        $xml = $this->renderView('sitemap/index.xml.twig', [
            'urls' => $urls,
        ]);

        $response = new Response($xml, Response::HTTP_OK, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
        $response->setPublic();
        $response->setMaxAge(3600);

        return $response;
    }
}
