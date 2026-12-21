<?php

namespace App\Controller;

use App\Entity\InternshipVacancy;
use App\Form\InternshipVacancyType;
use App\Repository\InternshipVacancyRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_ADMIN')]
#[Route('/admin/vacantes')]
final class AdminVacancyController extends AbstractController
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly InternshipVacancyRepository $vacancyRepository,
    ) {
    }

    #[Route('', name: 'app_admin_vacancies', methods: ['GET'])]
    public function index(): Response
    {
        $vacancies = $this->vacancyRepository->findAllOrdered();
        $openCount = count(array_filter($vacancies, static fn (InternshipVacancy $v): bool => $v->isActive()));

        return $this->render('admin/vacancies/index.html.twig', [
            'vacancies' => $vacancies,
            'open_count' => $openCount,
        ]);
    }

    #[Route('/nueva', name: 'app_admin_vacancies_new', methods: ['GET', 'POST'])]
    public function new(Request $request): Response
    {
        $vacancy = (new InternshipVacancy())
            ->setSortOrder(count($this->vacancyRepository->findAll()) + 1);

        $form = $this->createForm(InternshipVacancyType::class, $vacancy);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $vacancy->touch();
            $this->entityManager->persist($vacancy);
            $this->entityManager->flush();

            $this->addFlash('success', 'Vacante de pasantía creada correctamente.');

            return $this->redirectToRoute('app_admin_vacancies');
        }

        return $this->render('admin/vacancies/form.html.twig', [
            'form' => $form,
            'vacancy' => $vacancy,
            'is_edit' => false,
        ]);
    }

    #[Route('/{id}/editar', name: 'app_admin_vacancies_edit', methods: ['GET', 'POST'])]
    public function edit(InternshipVacancy $vacancy, Request $request): Response
    {
        $form = $this->createForm(InternshipVacancyType::class, $vacancy);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $vacancy->touch();
            $this->entityManager->flush();

            $this->addFlash('success', 'Vacante de pasantía actualizada correctamente.');

            return $this->redirectToRoute('app_admin_vacancies');
        }

        return $this->render('admin/vacancies/form.html.twig', [
            'form' => $form,
            'vacancy' => $vacancy,
            'is_edit' => true,
        ]);
    }

    #[Route('/{id}/estado', name: 'app_admin_vacancies_toggle', methods: ['POST'])]
    public function toggle(InternshipVacancy $vacancy, Request $request): Response
    {
        $token = (string) $request->request->get('_token', '');
        if (!$this->isCsrfTokenValid('toggle_vacancy_'.$vacancy->getId(), $token)) {
            $this->addFlash('error', 'Token de seguridad inválido.');

            return $this->redirectToRoute('app_admin_vacancies');
        }

        $vacancy->setIsActive(!$vacancy->isActive())->touch();
        $this->entityManager->flush();

        $this->addFlash(
            'success',
            $vacancy->isActive() ? 'Vacante abierta y visible en /pasantias.' : 'Vacante cerrada y oculta de /pasantias.'
        );

        return $this->redirectToRoute('app_admin_vacancies');
    }

    #[Route('/{id}/eliminar', name: 'app_admin_vacancies_delete', methods: ['POST'])]
    public function delete(InternshipVacancy $vacancy, Request $request): Response
    {
        $token = (string) $request->request->get('_token', '');
        if (!$this->isCsrfTokenValid('delete_vacancy_'.$vacancy->getId(), $token)) {
            $this->addFlash('error', 'Token de seguridad inválido.');

            return $this->redirectToRoute('app_admin_vacancies');
        }

        $this->entityManager->remove($vacancy);
        $this->entityManager->flush();

        $this->addFlash('success', 'Vacante eliminada correctamente.');

        return $this->redirectToRoute('app_admin_vacancies');
    }
}
