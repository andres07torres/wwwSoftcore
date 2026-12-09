<?php

namespace App\Controller;

use App\Service\CaseStudyCatalog;
use App\Service\ServiceLandingCatalog;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class CaseStudyController extends AbstractController
{
    public function __construct(
        private readonly CaseStudyCatalog $caseStudyCatalog,
        private readonly ServiceLandingCatalog $serviceLandingCatalog,
    ) {
    }

    #[Route('/casos-de-exito', name: 'app_case_studies', methods: ['GET'])]
    public function index(): Response
    {
        return $this->render('case_studies/index.html.twig', [
            'case_studies' => $this->caseStudyCatalog->all(),
        ]);
    }

    #[Route('/casos-de-exito/{slug}', name: 'app_case_study_detail', methods: ['GET'])]
    public function show(string $slug): Response
    {
        $caseStudy = $this->caseStudyCatalog->findBySlug($slug);
        if (null === $caseStudy) {
            throw $this->createNotFoundException('Caso de éxito no encontrado.');
        }

        $relatedService = null;
        if (!empty($caseStudy['relatedServiceSlug'])) {
            $relatedService = $this->serviceLandingCatalog->findBySlug((string) $caseStudy['relatedServiceSlug']);
        }

        $otherCases = array_values(array_filter(
            $this->caseStudyCatalog->all(),
            static fn (array $item): bool => $item['slug'] !== $slug
        ));

        return $this->render('case_studies/show.html.twig', [
            'case_study' => $caseStudy,
            'related_service' => $relatedService,
            'other_cases' => $otherCases,
        ]);
    }
}
