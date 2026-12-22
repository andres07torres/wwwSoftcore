<?php

namespace App\Controller;

use App\Entity\ServiceInquiry;
use App\Repository\ServiceInquiryRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_ADMIN')]
#[Route('/admin/solicitudes')]
final class AdminInquiryController extends AbstractController
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly ServiceInquiryRepository $inquiryRepository,
    ) {
    }

    #[Route('', name: 'app_admin_inquiries', methods: ['GET'])]
    public function index(Request $request): Response
    {
        $type = $request->query->getString('tipo', 'todos');
        $status = $request->query->getString('estado', '');

        $inquiries = $this->inquiryRepository->findFiltered(
            'todos' === $type ? null : $type,
            '' === $status ? null : $status
        );

        $totalCount = $this->inquiryRepository->count([]);
        $newCount = $this->inquiryRepository->countByStatus('nuevo');
        $internshipCount = $this->inquiryRepository->countInternships();

        return $this->render('admin/inquiries/index.html.twig', [
            'inquiries' => $inquiries,
            'total_count' => $totalCount,
            'new_count' => $newCount,
            'internship_count' => $internshipCount,
            'service_count' => $totalCount - $internshipCount,
            'current_type' => $type,
            'current_status' => $status,
            'statuses' => ServiceInquiry::STATUSES,
        ]);
    }

    #[Route('/{id}', name: 'app_admin_inquiries_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(ServiceInquiry $inquiry): Response
    {
        return $this->render('admin/inquiries/show.html.twig', [
            'inquiry' => $inquiry,
            'statuses' => ServiceInquiry::STATUSES,
        ]);
    }

    #[Route('/{id}/estado', name: 'app_admin_inquiries_status', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function updateStatus(ServiceInquiry $inquiry, Request $request): Response
    {
        if (!$this->isCsrfTokenValid('inquiry_status_'.$inquiry->getId(), (string) $request->request->get('_token'))) {
            $this->addFlash('error', 'Token de seguridad inválido.');

            return $this->redirectToRoute('app_admin_inquiries_show', ['id' => $inquiry->getId()]);
        }

        $status = trim((string) $request->request->get('status'));
        if (!array_key_exists($status, ServiceInquiry::STATUSES)) {
            $this->addFlash('error', 'El estado seleccionado no es válido.');

            return $this->redirectToRoute('app_admin_inquiries_show', ['id' => $inquiry->getId()]);
        }

        $notes = trim((string) $request->request->get('admin_notes'));
        $inquiry
            ->setStatus($status)
            ->setAdminNotes('' !== $notes ? $notes : null)
            ->touch();

        $this->entityManager->flush();
        $this->addFlash('success', 'Estado y notas actualizados correctamente.');

        return $this->redirectToRoute('app_admin_inquiries_show', ['id' => $inquiry->getId()]);
    }

    #[Route('/{id}/eliminar', name: 'app_admin_inquiries_delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function delete(ServiceInquiry $inquiry, Request $request): Response
    {
        if (!$this->isCsrfTokenValid('inquiry_delete_'.$inquiry->getId(), (string) $request->request->get('_token'))) {
            $this->addFlash('error', 'Token de seguridad inválido.');

            return $this->redirectToRoute('app_admin_inquiries');
        }

        $this->entityManager->remove($inquiry);
        $this->entityManager->flush();
        $this->addFlash('success', 'Solicitud eliminada correctamente.');

        return $this->redirectToRoute('app_admin_inquiries');
    }
}
