<?php

namespace App\Controller;

use App\Entity\ServiceInquiry;
use App\Entity\ServiceProject;
use App\Repository\ServiceCatalogItemRepository;
use App\Repository\ServiceInquiryRepository;
use App\Repository\ServiceProjectRepository;
use App\Repository\ServicesPageConfigRepository;
use App\Repository\ServiceWorkflowStepRepository;
use App\Service\CaseStudyCatalog;
use App\Service\InquiryMailer;
use App\Service\InquirySpamGuard;
use App\Service\ServiceLandingCatalog;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Attribute\Target;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\RateLimiter\RateLimiterFactoryInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;

final class ServicesController extends AbstractController
{
    public function __construct(
        private readonly ServicesPageConfigRepository $pageConfigRepository,
        private readonly ServiceCatalogItemRepository $catalogRepository,
        private readonly ServiceProjectRepository $projectRepository,
        private readonly ServiceWorkflowStepRepository $workflowRepository,
        private readonly ServiceLandingCatalog $serviceLandingCatalog,
        private readonly CaseStudyCatalog $caseStudyCatalog,
        private readonly EntityManagerInterface $entityManager,
        private readonly ServiceInquiryRepository $inquiryRepository,
        private readonly ValidatorInterface $validator,
        private readonly InquiryMailer $inquiryMailer,
        private readonly InquirySpamGuard $spamGuard,
        #[Target('services_inquiry.limiter')]
        private readonly RateLimiterFactoryInterface $servicesInquiryLimiter,
    ) {
    }

    #[Route('/servicios', name: 'app_services', methods: ['GET', 'POST'])]
    public function index(Request $request): Response
    {
        if ($request->isMethod('POST')) {
            $service = trim((string) $request->request->get('service'));
            $isInternship = 'pasantias' === $service;

            $routeParams = ['_fragment' => 'formulario-contacto'];
            if ($isInternship) {
                $routeParams['servicio'] = 'pasantias';
            }

            if ($this->spamGuard->isHoneypotTriggered($request) || $this->spamGuard->isChallengeFailed($request)) {
                return $this->redirectToRoute('app_services', $routeParams);
            }

            $limiter = $this->servicesInquiryLimiter->create($request->getClientIp() ?? 'anonymous');
            if (!$limiter->consume(1)->isAccepted()) {
                $this->addFlash('error', 'Has enviado demasiadas solicitudes en poco tiempo. Por favor espera unos minutos e inténtalo nuevamente.');

                return $this->redirectToRoute('app_services', $routeParams);
            }

            if (!$this->isCsrfTokenValid('services_inquiry', (string) $request->request->get('_token'))) {
                $this->addFlash('error', 'La sesión del formulario expiró. Por favor recarga la página e inténtalo de nuevo.');

                return $this->redirectToRoute('app_services', $routeParams);
            }

            $company = trim((string) $request->request->get('company'));
            $portfolioUrl = trim((string) $request->request->get('portfolio_url'));
            $availability = trim((string) $request->request->get('availability'));

            $inquiry = (new ServiceInquiry())
                ->setName(trim((string) $request->request->get('name')))
                ->setEmail(trim((string) $request->request->get('email')))
                ->setCompany('' !== $company ? $company : null)
                ->setService($service)
                ->setPortfolioUrl($isInternship && '' !== $portfolioUrl ? $portfolioUrl : null)
                ->setAvailability($isInternship && '' !== $availability ? $availability : null)
                ->setMessage(trim((string) $request->request->get('message')));

            $violations = $this->validator->validate($inquiry);

            if (count($violations) > 0) {
                $this->addFlash('error', (string) $violations->get(0)->getMessage());

                return $this->redirectToRoute('app_services', $routeParams);
            }

            if ($this->spamGuard->isSpamContent($inquiry)) {
                return $this->redirectToRoute('app_services', $routeParams);
            }

            $successMessage = $isInternship
                ? '¡Gracias por postular! Hemos recibido tu solicitud de pasantía y revisaremos tu perfil pronto.'
                : '¡Gracias por escribirnos! Tu solicitud ha sido recibida correctamente. Un arquitecto de soluciones de SoftCorec te responderá en menos de 24 horas.';

            if ($this->inquiryRepository->hasRecentDuplicate($inquiry->getEmail(), $inquiry->getService(), $inquiry->getMessage())) {
                $this->addFlash('success', $successMessage);

                return $this->redirectToRoute('app_services', $routeParams);
            }

            $this->entityManager->persist($inquiry);
            $this->entityManager->flush();
            $this->inquiryMailer->sendNotification($inquiry);

            $this->addFlash('success', $successMessage);

            return $this->redirectToRoute('app_services', $routeParams);
        }

        $activeProjects = $this->projectRepository->findActiveOrdered();
        $formTs = time();
        $params = [
            'services_config' => $this->pageConfigRepository->findCurrent(),
            'catalog_items' => $this->catalogRepository->findActiveOrdered(),
            'workflow_steps' => $this->workflowRepository->findActiveOrdered(),
            'service_landings' => $this->serviceLandingCatalog->all(),
            'case_studies' => $this->caseStudyCatalog->all(),
            'form_ts' => $formTs,
            'form_sig' => $this->spamGuard->signTimestamp($formTs),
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
