<?php

namespace App\Tests;

use App\Entity\ServiceInquiry;
use App\Entity\User;
use App\Repository\ServiceInquiryRepository;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

final class AdminInquiryControllerTest extends WebTestCase
{
    public function testAdminInquiriesRequiresAuthentication(): void
    {
        $client = static::createClient();
        $client->request('GET', '/admin/solicitudes');

        $this->assertResponseRedirects('/login');
    }

    public function testAdminCanViewUpdateAndDeleteInquiry(): void
    {
        $client = static::createClient();
        $container = static::getContainer();

        /** @var EntityManagerInterface $em */
        $em = $container->get(EntityManagerInterface::class);
        /** @var UserRepository $userRepo */
        $userRepo = $container->get(UserRepository::class);
        /** @var ServiceInquiryRepository $inquiryRepo */
        $inquiryRepo = $container->get(ServiceInquiryRepository::class);
        /** @var UserPasswordHasherInterface $hasher */
        $hasher = $container->get(UserPasswordHasherInterface::class);

        $adminEmail = 'test-inquiries-admin@softcorec.com';
        $existingUser = $userRepo->findOneByEmail($adminEmail);
        if (null !== $existingUser) {
            $em->remove($existingUser);
            $em->flush();
        }

        $admin = (new User())
            ->setEmail($adminEmail)
            ->setFullName('Admin Solicitudes')
            ->setRoles(['ROLE_ADMIN'])
            ->setIsActive(true);
        $admin->setPassword($hasher->hashPassword($admin, 'InquiryPass2026!'));
        $em->persist($admin);

        $inquiry = (new ServiceInquiry())
            ->setName('Luis Estudiante')
            ->setEmail('luis-test-inquiry@utmachala.edu.ec')
            ->setCompany('UTMACH')
            ->setService('pasantias')
            ->setPortfolioUrl('https://github.com/luis')
            ->setAvailability('20 h/semana · Remota')
            ->setMessage('Interesado en pasantías backend.');
        $em->persist($inquiry);
        $em->flush();

        $inquiryId = $inquiry->getId();
        $this->assertNotNull($inquiryId);

        $client->loginUser($admin);

        // 1. Listado y filtro de pasantías
        $client->request('GET', '/admin/solicitudes?tipo=pasantias');
        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('body', 'Luis Estudiante');

        // 2. Ver detalle y actualizar estado
        $crawler = $client->request('GET', '/admin/solicitudes/'.$inquiryId);
        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('body', 'https://github.com/luis');

        $statusToken = (string) $crawler->filter('form[action$="/estado"] input[name="_token"]')->attr('value');
        $client->request('POST', '/admin/solicitudes/'.$inquiryId.'/estado', [
            '_token' => $statusToken,
            'status' => 'en_revision',
            'admin_notes' => 'Agendar entrevista técnica.',
        ]);

        $this->assertResponseRedirects('/admin/solicitudes/'.$inquiryId);
        $client->followRedirect();
        $this->assertResponseIsSuccessful();
        $this->assertSelectorExists('.alert-success');

        $em->clear();
        $updated = $inquiryRepo->find($inquiryId);
        $this->assertNotNull($updated);
        $this->assertSame('en_revision', $updated->getStatus());
        $this->assertSame('Agendar entrevista técnica.', $updated->getAdminNotes());

        // 3. Eliminar solicitud
        $crawler = $client->request('GET', '/admin/solicitudes/'.$inquiryId);
        $deleteToken = (string) $crawler->filter('form[action$="/eliminar"] input[name="_token"]')->attr('value');
        $client->request('POST', '/admin/solicitudes/'.$inquiryId.'/eliminar', [
            '_token' => $deleteToken,
        ]);

        $this->assertResponseRedirects('/admin/solicitudes');
        $em->clear();
        $this->assertNull($inquiryRepo->find($inquiryId));

        $managedAdmin = $userRepo->findOneByEmail($adminEmail);
        if (null !== $managedAdmin) {
            $em->remove($managedAdmin);
            $em->flush();
        }
    }
}
