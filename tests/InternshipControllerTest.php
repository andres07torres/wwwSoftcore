<?php

namespace App\Tests;

use App\Entity\ServiceInquiry;
use App\Repository\ServiceInquiryRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class InternshipControllerTest extends WebTestCase
{
    public function testInternshipsPageLoadsSuccessfully(): void
    {
        $client = static::createClient();
        $client->request('GET', '/pasantias');

        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('h1#internships-hero-title', 'Pasantías en SoftCorec');
        $this->assertSelectorExists('.navbar-nav a.nav-link.active[href="/pasantias"]');
        $this->assertSelectorExists('.main-footer a[href="/pasantias"]');
    }

    public function testServicesFormIncludesInternshipsOptionAndHandlesSubmission(): void
    {
        $client = static::createClient([], ['REMOTE_ADDR' => '10.0.4.'.random_int(1, 254)]);
        $crawler = $client->request('GET', '/servicios?servicio=pasantias');

        $this->assertResponseIsSuccessful();
        $this->assertSelectorExists('#contact_service option[value="pasantias"]');

        $form = $crawler->filter('#servicesInquiryForm')->form([
            'name' => 'Ana Pérez',
            'email' => 'ana.perez@example.com',
            'company' => 'UTMACH - Ingeniería en Software',
            'service' => 'pasantias',
            'availability' => '20 h/semana · Remota',
            'message' => 'Busco pasantía en desarrollo web con Symfony y React.',
        ]);
        $client->submit($form);

        $this->assertResponseRedirects('/servicios?servicio=pasantias#formulario-contacto');
        $client->followRedirect();
        $this->assertSelectorTextContains('.services-form-card .alert-success', 'solicitud de pasantía');

        $container = static::getContainer();
        /** @var ServiceInquiryRepository $repo */
        $repo = $container->get(ServiceInquiryRepository::class);
        /** @var EntityManagerInterface $em */
        $em = $container->get(EntityManagerInterface::class);
        $saved = $repo->findOneBy(['email' => 'ana.perez@example.com']);
        if (null !== $saved) {
            $em->remove($saved);
            $em->flush();
        }
    }
}
