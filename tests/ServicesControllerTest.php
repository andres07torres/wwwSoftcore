<?php

namespace App\Tests;

use App\Entity\ServiceInquiry;
use App\Repository\ServiceInquiryRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class ServicesControllerTest extends WebTestCase
{
    public function testServicesPageLoadsSuccessfully(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/servicios');

        $this->assertResponseIsSuccessful();

        // 1. Navbar y elementos globales
        $this->assertSelectorExists('.main-header.fixed-top');
        $this->assertSelectorExists('.navbar-brand');
        $this->assertSelectorExists('.btn-lang[data-controller="language-switcher"]');
        $this->assertSelectorExists('.nav-link.active');
        $this->assertSelectorTextContains('.nav-link.active', 'Servicios');

        // 2. Hero de Servicios
        $this->assertSelectorExists('.services-hero-section');
        $this->assertSelectorExists('#services-hero-title');
        $this->assertSelectorTextContains('#services-hero-title', 'Servicios de ingeniería diseñados');
        $this->assertSelectorExists('.services-hero-section img.internal-hero-bg-img');

        // 3. Catálogo de Servicios (6 tarjetas)
        $this->assertSelectorExists('#catalogo');
        $this->assertSelectorCount(6, '.service-detail-card');
        $this->assertSelectorTextContains('#software', 'Software a Medida & APIs');
        $this->assertSelectorTextContains('#cloud', 'Cloud Architecture & DevOps');
        $this->assertSelectorTextContains('#web-mobile', 'Aplicaciones Web & Móviles');
        $this->assertSelectorTextContains('#consultoria-it', 'Consultoría & Auditoría IT');
        $this->assertSelectorTextContains('#databases', 'Bases de Datos & Rendimiento');
        $this->assertSelectorTextContains('#seguridad', 'Ciberseguridad & Hardening');

        // 3.5. Vitrina de Proyectos Realizados sin duplicación en el DOM (SEO)
        $this->assertSelectorExists('#proyectos');
        $this->assertSelectorExists('.projects-grid');
        $this->assertSelectorNotExists('.projects-marquee-group');
        $this->assertSelectorCount(4, '.project-slide');

        // 4. Proceso de Trabajo (4 pasos)
        $this->assertSelectorExists('#metodologia-servicio');
        $this->assertSelectorCount(4, '.workflow-card');
        $this->assertSelectorTextContains('#metodologia-servicio', 'Diagnóstico & Estrategia');
        $this->assertSelectorTextContains('#metodologia-servicio', 'Desarrollo Iterativo');
        $this->assertSelectorTextContains('#metodologia-servicio', 'QA & Seguridad CI/CD');
        $this->assertSelectorTextContains('#metodologia-servicio', 'Despliegue & Soporte');

        // 5. Formulario de Consultoría & Contacto
        $this->assertSelectorExists('#formulario-contacto');
        $this->assertSelectorExists('.services-form-card');
        $this->assertSelectorExists('#servicesInquiryForm');
        $this->assertSelectorExists('input#contact_name');
        $this->assertSelectorExists('input#contact_email');
        $this->assertSelectorExists('input#contact_company');
        $this->assertSelectorExists('select#contact_service');
        $this->assertSelectorExists('textarea#contact_message');
        $this->assertSelectorExists('button.btn-submit-service');

        // 6. Footer heredado
        $this->assertSelectorExists('.main-footer#consultoria');
        $this->assertSelectorExists('.footer-logo');
        $this->assertSelectorTextContains('.footer-bottom', 'SoftCorec');
    }

    public function testServicesContactFormSubmission(): void
    {
        $client = static::createClient([], ['REMOTE_ADDR' => '10.0.1.'.random_int(1, 254)]);
        $crawler = $client->request('GET', '/servicios');
        $this->assertResponseIsSuccessful();

        $token = (string) $crawler->filter('#servicesInquiryForm input[name="_token"]')->attr('value');

        $client->request('POST', '/servicios', [
            '_token' => $token,
            'name' => 'Carlos Torres',
            'email' => 'carlos-service-test@empresa.com',
            'company' => 'Tech Corp',
            'service' => 'cloud',
            'message' => 'Necesitamos migrar nuestra arquitectura a Kubernetes y optimizar pipelines CI/CD.',
        ]);

        $this->assertResponseRedirects('/servicios#formulario-contacto');
        $client->followRedirect();
        $this->assertResponseIsSuccessful();
        $this->assertSelectorExists('.alert-success');
        $this->assertSelectorTextContains('.alert-success', '¡Gracias por escribirnos!');

        $container = static::getContainer();
        /** @var ServiceInquiryRepository $repo */
        $repo = $container->get(ServiceInquiryRepository::class);
        /** @var EntityManagerInterface $em */
        $em = $container->get(EntityManagerInterface::class);

        $saved = $repo->findOneBy(['email' => 'carlos-service-test@empresa.com']);
        $this->assertInstanceOf(ServiceInquiry::class, $saved);
        $this->assertSame('cloud', $saved->getService());
        $this->assertFalse($saved->isInternship());

        $em->remove($saved);
        $em->flush();
    }

    public function testHoneypotBlocksBotSubmission(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/servicios');
        $token = (string) $crawler->filter('#servicesInquiryForm input[name="_token"]')->attr('value');

        $client->request('POST', '/servicios', [
            '_token' => $token,
            'website_url' => 'https://spam-bot.example.com',
            'name' => 'Bot Spam',
            'email' => 'bot-honeypot-test@spam.com',
            'service' => 'cloud',
            'message' => 'Buy cheap SEO!',
        ]);

        $this->assertResponseRedirects('/servicios#formulario-contacto');

        /** @var ServiceInquiryRepository $repo */
        $repo = static::getContainer()->get(ServiceInquiryRepository::class);
        $this->assertNull($repo->findOneBy(['email' => 'bot-honeypot-test@spam.com']));
    }

    public function testRateLimiterBlocksExcessiveSubmissions(): void
    {
        $client = static::createClient([], ['REMOTE_ADDR' => '10.0.2.'.random_int(1, 254)]);
        $crawler = $client->request('GET', '/servicios');
        $token = (string) $crawler->filter('#servicesInquiryForm input[name="_token"]')->attr('value');

        // 5 intentos permitidos (enviamos con error de validación para no persistir, igual consumen límite)
        for ($i = 0; $i < 5; ++$i) {
            $client->request('POST', '/servicios', [
                '_token' => $token,
                'name' => '',
                'email' => 'invalid',
                'service' => 'cloud',
                'message' => 'Test rate limit',
            ]);
            $this->assertResponseRedirects('/servicios#formulario-contacto');
            $client->followRedirect();
        }

        // 6to intento desde la misma IP debe ser bloqueado por rate limiter
        $client->request('POST', '/servicios', [
            '_token' => $token,
            'name' => 'Usuario Bloqueado',
            'email' => 'ratelimit-test@empresa.com',
            'service' => 'cloud',
            'message' => 'Sexto intento en menos de 15 minutos.',
        ]);

        $this->assertResponseRedirects('/servicios#formulario-contacto');
        $client->followRedirect();
        $this->assertSelectorExists('.alert-danger');
        $this->assertSelectorTextContains('.alert-danger', 'demasiadas solicitudes');

        /** @var ServiceInquiryRepository $repo */
        $repo = static::getContainer()->get(ServiceInquiryRepository::class);
        $this->assertNull($repo->findOneBy(['email' => 'ratelimit-test@empresa.com']));
    }

    public function testInternshipApplicationSubmissionSavesAndValidates(): void
    {
        $client = static::createClient([], ['REMOTE_ADDR' => '10.0.3.'.random_int(1, 254)]);
        $crawler = $client->request('GET', '/servicios?servicio=pasantias');
        $this->assertResponseIsSuccessful();

        $token = (string) $crawler->filter('#servicesInquiryForm input[name="_token"]')->attr('value');

        // 1. Sin disponibilidad debe fallar validación
        $client->request('POST', '/servicios', [
            '_token' => $token,
            'name' => 'Ana Postulante',
            'email' => 'ana-pasantia-test@utmachala.edu.ec',
            'company' => 'UTMACH - Ingeniería en Software',
            'service' => 'pasantias',
            'portfolio_url' => 'https://github.com/anapostulante',
            'availability' => '',
            'message' => 'Conocimientos en PHP, Symfony, Git y SQL.',
        ]);

        $this->assertResponseRedirects('/servicios?servicio=pasantias#formulario-contacto');
        $client->followRedirect();
        $this->assertSelectorExists('.alert-danger');

        // 2. Envío completo válido debe persistir
        $crawler = $client->request('GET', '/servicios?servicio=pasantias');
        $token = (string) $crawler->filter('#servicesInquiryForm input[name="_token"]')->attr('value');

        $client->request('POST', '/servicios', [
            '_token' => $token,
            'name' => 'Ana Postulante',
            'email' => 'ana-pasantia-test@utmachala.edu.ec',
            'company' => 'UTMACH - Ingeniería en Software',
            'service' => 'pasantias',
            'portfolio_url' => 'https://github.com/anapostulante',
            'availability' => '20 h/semana · Remota',
            'message' => 'Conocimientos en PHP, Symfony, Git y SQL.',
        ]);

        $this->assertResponseRedirects('/servicios?servicio=pasantias#formulario-contacto');
        $client->followRedirect();
        $this->assertResponseIsSuccessful();
        $this->assertSelectorExists('.alert-success');
        $this->assertSelectorTextContains('.alert-success', '¡Gracias por postular!');

        $container = static::getContainer();
        /** @var ServiceInquiryRepository $repo */
        $repo = $container->get(ServiceInquiryRepository::class);
        /** @var EntityManagerInterface $em */
        $em = $container->get(EntityManagerInterface::class);

        $saved = $repo->findOneBy(['email' => 'ana-pasantia-test@utmachala.edu.ec']);
        $this->assertInstanceOf(ServiceInquiry::class, $saved);
        $this->assertTrue($saved->isInternship());
        $this->assertSame('https://github.com/anapostulante', $saved->getPortfolioUrl());
        $this->assertSame('20 h/semana · Remota', $saved->getAvailability());

        $em->remove($saved);
        $em->flush();
    }

    public function testDuplicateSubmissionDoesNotPersistOrResend(): void
    {
        $client = static::createClient([], ['REMOTE_ADDR' => '10.0.4.'.random_int(1, 254)]);
        $crawler = $client->request('GET', '/servicios?servicio=pasantias');
        $this->assertResponseIsSuccessful();

        $token = (string) $crawler->filter('#servicesInquiryForm input[name="_token"]')->attr('value');
        $email = 'duplicado-pasantia-test@utmachala.edu.ec';
        $payload = [
            '_token' => $token,
            'name' => 'Evelyn Test',
            'email' => $email,
            'company' => 'UTMACH',
            'service' => 'pasantias',
            'portfolio_url' => 'https://github.com/evelyntest',
            'availability' => '20 h/semana · Remota',
            'message' => 'Postulación de prueba para verificar deduplicación.',
        ];

        $client->request('POST', '/servicios', $payload);
        $this->assertResponseRedirects('/servicios?servicio=pasantias#formulario-contacto');
        $client->followRedirect();
        $this->assertSelectorExists('.alert-success');

        // Segundo envío idéntico inmediato (simula doble/triple clic)
        $client->request('POST', '/servicios', $payload);
        $this->assertResponseRedirects('/servicios?servicio=pasantias#formulario-contacto');
        $client->followRedirect();
        $this->assertSelectorExists('.alert-success');

        $container = static::getContainer();
        /** @var ServiceInquiryRepository $repo */
        $repo = $container->get(ServiceInquiryRepository::class);
        /** @var EntityManagerInterface $em */
        $em = $container->get(EntityManagerInterface::class);

        $savedList = $repo->findBy(['email' => $email]);
        $this->assertCount(1, $savedList);

        foreach ($savedList as $saved) {
            $em->remove($saved);
        }
        $em->flush();
    }

    public function testSpamContentAndSecondHoneypotBlockSubmission(): void
    {
        $client = static::createClient([], ['REMOTE_ADDR' => '10.0.5.'.random_int(1, 254)]);
        $crawler = $client->request('GET', '/servicios');
        $token = (string) $crawler->filter('#servicesInquiryForm input[name="_token"]')->attr('value');

        // 1. Segundo honeypot (fax_number)
        $client->request('POST', '/servicios', [
            '_token' => $token,
            'fax_number' => '555-0199',
            'name' => 'Bot Fax',
            'email' => 'bot-fax-test@spam.com',
            'service' => 'software',
            'message' => 'Mensaje automatizado.',
        ]);
        $this->assertResponseRedirects('/servicios#formulario-contacto');

        // 2. Contenido spam con enlace de Telegram en el mensaje
        $client->request('POST', '/servicios', [
            '_token' => $token,
            'name' => 'Telegram Darymarket',
            'email' => 'bot-tg-test@spam.com',
            'service' => 'software',
            'message' => 'Contactanos en t.me/darymarket para ofertas.',
        ]);
        $this->assertResponseRedirects('/servicios#formulario-contacto');

        /** @var ServiceInquiryRepository $repo */
        $repo = static::getContainer()->get(ServiceInquiryRepository::class);
        $this->assertNull($repo->findOneBy(['email' => 'bot-fax-test@spam.com']));
        $this->assertNull($repo->findOneBy(['email' => 'bot-tg-test@spam.com']));
    }

    public function testServicesSpanishAliasRouteWorks(): void
    {
        $client = static::createClient();
        $client->request('GET', '/servicios');

        $this->assertResponseIsSuccessful();
        $this->assertSelectorExists('.services-hero-section');
        $this->assertSelectorExists('#services-hero-title');
    }
}
