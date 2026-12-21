<?php

namespace App\Controller;

use App\Entity\ServiceProject;
use App\Repository\ServiceCatalogItemRepository;
use App\Repository\ServiceProjectRepository;
use App\Repository\ServicesPageConfigRepository;
use App\Repository\ServiceWorkflowStepRepository;
use App\Service\CaseStudyCatalog;
use App\Service\ServiceLandingCatalog;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ServicesController extends AbstractController
{
    public function __construct(
        private readonly ServicesPageConfigRepository $pageConfigRepository,
        private readonly ServiceCatalogItemRepository $catalogRepository,
        private readonly ServiceProjectRepository $projectRepository,
        private readonly ServiceWorkflowStepRepository $workflowRepository,
        private readonly ServiceLandingCatalog $serviceLandingCatalog,
        private readonly CaseStudyCatalog $caseStudyCatalog,
    ) {
    }

    #[Route('/servicios', name: 'app_services', methods: ['GET', 'POST'])]
    public function index(Request $request): Response
    {
        if ($request->isMethod('POST')) {
            $name = trim((string) $request->request->get('name'));
            $email = trim((string) $request->request->get('email'));
            $service = trim((string) $request->request->get('service'));
            $isInternship = 'pasantias' === $service;

            if (!empty($name) && !empty($email) && filter_var($email, \FILTER_VALIDATE_EMAIL)) {
                $this->addFlash(
                    'success',
                    $isInternship
                        ? '¡Gracias por postular! Hemos recibido tu solicitud de pasantía y revisaremos tu perfil pronto.'
                        : '¡Gracias por escribirnos! Tu solicitud ha sido recibida correctamente. Un arquitecto de soluciones de SoftCorec te responderá en menos de 24 horas.'
                );
            } else {
                $this->addFlash(
                    'error',
                    $isInternship
                        ? 'Por favor completa tu nombre y un correo electrónico válido.'
                        : 'Por favor completa tu nombre y un correo electrónico corporativo válido.'
                );
            }

            $routeParams = ['_fragment' => 'formulario-contacto'];
            if ($isInternship) {
                $routeParams['servicio'] = 'pasantias';
            }

            return $this->redirectToRoute('app_services', $routeParams);
        }

        $activeProjects = $this->projectRepository->findActiveOrdered();
        $params = [
            'services_config' => $this->pageConfigRepository->findCurrent(),
            'catalog_items' => $this->catalogRepository->findActiveOrdered(),
            'workflow_steps' => $this->workflowRepository->findActiveOrdered(),
            'service_landings' => $this->serviceLandingCatalog->all(),
            'case_studies' => $this->caseStudyCatalog->all(),
        ];

        if ([] !== $activeProjects) {
            $params['projects'] = array_map(
                static fn (ServiceProject $p): array => $p->toTemplateArray(),
                $activeProjects
            );
        }

        return $this->render('services/index.html.twig', $params);
    }

    #[Route('/servicios/{slug}', name: 'app_service_detail', methods: ['GET'])]
    public function detail(string $slug): Response
    {
        $service = $this->serviceLandingCatalog->findBySlug($slug);
        if (null === $service) {
            throw $this->createNotFoundException('Servicio no encontrado.');
        }

        $relatedCase = null;
        if (!empty($service['relatedCaseSlug'])) {
            $relatedCase = $this->caseStudyCatalog->findBySlug((string) $service['relatedCaseSlug']);
        }

        $otherServices = array_values(array_filter(
            $this->serviceLandingCatalog->all(),
            static fn (array $item): bool => $item['slug'] !== $slug
        ));

        return $this->render('services/detail.html.twig', [
            'service' => $service,
            'related_case' => $relatedCase,
            'other_services' => $otherServices,
        ]);
    }

    #[Route('/services', name: 'app_services_legacy', methods: ['GET'])]
    public function legacyRedirect(): Response
    {
        return $this->redirectToRoute('app_services', [], Response::HTTP_MOVED_PERMANENTLY);
    }
}
