<?php

namespace App\Service;

use App\Entity\ServiceInquiry;
use Psr\Log\LoggerInterface;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Address;

final readonly class InquiryMailer
{
    public function __construct(
        private MailerInterface $mailer,
        private LoggerInterface $logger,
        #[Autowire('%app.contact_notification_email%')]
        private string $notificationEmail,
        #[Autowire('%app.rrhh_notification_email%')]
        private string $rrhhEmail,
        #[Autowire('%kernel.project_dir%')]
        private string $projectDir,
    ) {
    }

    public function sendNotification(ServiceInquiry $inquiry): void
    {
        $isInternship = $inquiry->isInternship();
        $targetEmail = $isInternship ? $this->rrhhEmail : $this->notificationEmail;
        $subject = $isInternship
            ? sprintf('[SoftCorec] Nueva postulación a pasantías: %s', $inquiry->getName())
            : sprintf('[SoftCorec] Nueva solicitud (%s): %s', $inquiry->getServiceLabel(), $inquiry->getName());

        $logoPath = $this->projectDir.'/public/images/softcore-logo-1024.png';

        $email = (new TemplatedEmail())
            ->from(new Address($targetEmail, $isInternship ? 'SoftCorec RRHH' : 'SoftCorec Web'))
            ->to($targetEmail)
            ->replyTo(new Address($inquiry->getEmail(), $inquiry->getName()))
            ->subject($subject)
            ->htmlTemplate('emails/inquiry_notification.html.twig')
            ->context([
                'inquiry' => $inquiry,
            ]);

        if (is_file($logoPath)) {
            $email->embedFromPath($logoPath, 'softcore_logo');
        }

        try {
            $this->mailer->send($email);

            $confirmation = (new TemplatedEmail())
                ->from(new Address($targetEmail, $isInternship ? 'SoftCorec RRHH' : 'SoftCorec'))
                ->to(new Address($inquiry->getEmail(), $inquiry->getName()))
                ->replyTo($targetEmail)
                ->subject($isInternship
                    ? 'Recibimos tu postulación a pasantías | SoftCorec'
                    : 'Recibimos tu solicitud de asesoría | SoftCorec')
                ->htmlTemplate('emails/inquiry_confirmation.html.twig')
                ->context([
                    'inquiry' => $inquiry,
                ]);

            if (is_file($logoPath)) {
                $confirmation->embedFromPath($logoPath, 'softcore_logo');
            }

            $this->mailer->send($confirmation);
        } catch (TransportExceptionInterface $exception) {
            $this->logger->error('Error al enviar notificación de solicitud #{id}: {message}', [
                'id' => $inquiry->getId(),
                'message' => $exception->getMessage(),
            ]);
        }
    }
}
