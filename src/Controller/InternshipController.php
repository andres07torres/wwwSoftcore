<?php

namespace App\Controller;

use App\Repository\InternshipVacancyRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class InternshipController extends AbstractController
{
    public function __construct(
        private readonly InternshipVacancyRepository $vacancyRepository,
    ) {
    }

    #[Route('/pasantias', name: 'app_internships', methods: ['GET'])]
    public function index(): Response
    {
        return $this->render('internships/index.html.twig', [
            'vacancies' => $this->vacancyRepository->findActiveOrdered(),
        ]);
    }
}
