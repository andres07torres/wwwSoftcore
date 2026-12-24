<?php

namespace App\Tests;

use App\Entity\ServiceInquiry;
use App\Service\InquiryMailer;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\RawMessage;

final class InquiryMailerTest extends TestCase
{
    public function testServiceInquiryRoutesToDefaultContactEmail(): void
    {
        $sentMessages = [];
        $mailer = $this->createRecordingMailer($sentMessages);

        $inquiryMailer = new InquiryMailer(
            $mailer,
            new NullLogger(),
            'softcore.ec@gmail.com',
            'rrhh@softcorec.com',
            dirname(__DIR__),
        );

        $inquiry = (new ServiceInquiry())
            ->setName('Cliente Empresa')
            ->setEmail('cliente@empresa.com')
            ->setService('software')
            ->setMessage('Necesitamos desarrollo a medida.');

        $inquiryMailer->sendNotification($inquiry);

        $this->assertCount(2, $sentMessages);

        [$notification, $confirmation] = $sentMessages;
        $this->assertInstanceOf(TemplatedEmail::class, $notification);
        $this->assertInstanceOf(TemplatedEmail::class, $confirmation);

        $this->assertSame('softcore.ec@gmail.com', $notification->getFrom()[0]->getAddress());
        $this->assertSame('softcore.ec@gmail.com', $notification->getTo()[0]->getAddress());
        $this->assertSame('cliente@empresa.com', $notification->getReplyTo()[0]->getAddress());

        $this->assertSame('softcore.ec@gmail.com', $confirmation->getFrom()[0]->getAddress());
        $this->assertSame('cliente@empresa.com', $confirmation->getTo()[0]->getAddress());
        $this->assertSame('softcore.ec@gmail.com', $confirmation->getReplyTo()[0]->getAddress());
    }

    public function testInternshipInquiryRoutesToRrhhEmail(): void
    {
        $sentMessages = [];
        $mailer = $this->createRecordingMailer($sentMessages);

        $inquiryMailer = new InquiryMailer(
            $mailer,
            new NullLogger(),
            'softcore.ec@gmail.com',
            'rrhh@softcorec.com',
            dirname(__DIR__),
        );

        $inquiry = (new ServiceInquiry())
            ->setName('Postulante Pasantía')
            ->setEmail('postulante@utmachala.edu.ec')
            ->setService('pasantias')
            ->setAvailability('20 h/semana · Remota')
            ->setMessage('Quiero postular a pasantías.');

        $inquiryMailer->sendNotification($inquiry);

        $this->assertCount(2, $sentMessages);

        [$notification, $confirmation] = $sentMessages;
        $this->assertInstanceOf(TemplatedEmail::class, $notification);
        $this->assertInstanceOf(TemplatedEmail::class, $confirmation);

        $this->assertSame('softcore.ec@gmail.com', $notification->getFrom()[0]->getAddress());
        $this->assertSame('rrhh@softcorec.com', $notification->getTo()[0]->getAddress());
        $this->assertSame('postulante@utmachala.edu.ec', $notification->getReplyTo()[0]->getAddress());

        $this->assertSame('softcore.ec@gmail.com', $confirmation->getFrom()[0]->getAddress());
        $this->assertSame('postulante@utmachala.edu.ec', $confirmation->getTo()[0]->getAddress());
        $this->assertSame('rrhh@softcorec.com', $confirmation->getReplyTo()[0]->getAddress());
    }

    /**
     * @param list<RawMessage> $sentMessages
     */
    private function createRecordingMailer(array &$sentMessages): MailerInterface
    {
        return new class ($sentMessages) implements MailerInterface {
            /** @param list<RawMessage> $sentMessages */
            public function __construct(private array &$sentMessages)
            {
            }

            public function send(RawMessage $message, ?\Symfony\Component\Mailer\Envelope $envelope = null): void
            {
                $this->sentMessages[] = $message;
            }
        };
    }
}
