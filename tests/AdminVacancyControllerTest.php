<?php

namespace App\Tests;

use App\Entity\InternshipVacancy;
use App\Entity\User;
use App\Repository\InternshipVacancyRepository;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

final class AdminVacancyControllerTest extends WebTestCase
{
    public function testAdminVacanciesRequiresAuthentication(): void
    {
        $client = static::createClient();
        $client->request('GET', '/admin/vacantes');

        $this->assertResponseRedirects('/login');
    }

    public function testAdminCanCreateToggleAndDeleteVacancyReflectingOnPublicPage(): void
    {
        $client = static::createClient();
        $container = static::getContainer();

        /** @var EntityManagerInterface $em */
        $em = $container->get(EntityManagerInterface::class);
        /** @var UserRepository $userRepo */
        $userRepo = $container->get(UserRepository::class);
        /** @var InternshipVacancyRepository $vacancyRepo */
        $vacancyRepo = $container->get(InternshipVacancyRepository::class);
        /** @var UserPasswordHasherInterface $hasher */
        $hasher = $container->get(UserPasswordHasherInterface::class);

        $email = 'test-vacancies-admin@softcorec.com';
        $existingUser = $userRepo->findOneByEmail($email);
        if (null !== $existingUser) {
            $em->remove($existingUser);
            $em->flush();
        }

        $admin = new User();
        $admin->setEmail($email);
        $admin->setFullName('Admin Vacantes');
        $admin->setRoles(['ROLE_ADMIN']);
        $admin->setIsActive(true);
        $admin->setPassword($hasher->hashPassword($admin, 'VacancyPass2026!'));
        $em->persist($admin);
        $em->flush();

        $createdVacancyId = null;

        try {
            $client->loginUser($admin);

            // 1. Crear nueva vacante en el panel admin
            $crawler = $client->request('GET', '/admin/vacantes/nueva');
            $this->assertResponseIsSuccessful();

            $form = $crawler->filter('form[name="internship_vacancy"]')->form([
                'internship_vacancy[title]' => 'Pasante Desarrollador de Software (Test)',
                'internship_vacancy[area]' => 'Desarrollo de Software',
                'internship_vacancy[modality]' => 'Remota / Híbrida',
                'internship_vacancy[schedule]' => '20 h/semana · Horario flexible',
                'internship_vacancy[duration]' => '3 a 6 meses',
                'internship_vacancy[description]' => 'Apoyo en desarrollo web con Symfony y React.',
                'internship_vacancy[requirements]' => "Estudiante de Software o Sistemas\nConocimientos básicos de Git y SQL",
                'internship_vacancy[isActive]' => true,
            ]);
            $client->submit($form);
            $this->assertResponseRedirects('/admin/vacantes');

            // Verificar que aparece en /admin/vacantes
            $crawler = $client->request('GET', '/admin/vacantes');
            $this->assertResponseIsSuccessful();
            $this->assertSelectorTextContains('table', 'Pasante Desarrollador de Software (Test)');

            $vacancy = $vacancyRepo->findOneBy(['title' => 'Pasante Desarrollador de Software (Test)']);
            $this->assertInstanceOf(InternshipVacancy::class, $vacancy);
            $createdVacancyId = $vacancy->getId();

            // 2. Verificar que la vacante abierta aparece en /pasantias
            $client->request('GET', '/pasantias');
            $this->assertResponseIsSuccessful();
            $this->assertSelectorTextContains('#vacantes-disponibles', 'Pasante Desarrollador de Software (Test)');
            $this->assertSelectorTextContains('#vacantes-disponibles', 'No remunerada');
            $this->assertSelectorTextContains('#vacantes-disponibles', 'Sin convenio IES vigente');

            // 3. Cerrar la vacante desde /admin/vacantes
            $crawler = $client->request('GET', '/admin/vacantes');
            $toggleForm = $crawler->filter(sprintf('form[action="/admin/vacantes/%d/estado"]', $createdVacancyId))->form();
            $client->submit($toggleForm);
            $this->assertResponseRedirects('/admin/vacantes');

            // Verificar que ya no se muestra en /pasantias
            $client->request('GET', '/pasantias');
            $this->assertResponseIsSuccessful();
            $this->assertSelectorTextNotContains('#vacantes-disponibles', 'Pasante Desarrollador de Software (Test)');

            // 4. Eliminar la vacante
            $crawler = $client->request('GET', '/admin/vacantes');
            $deleteForm = $crawler->filter(sprintf('form[action="/admin/vacantes/%d/eliminar"]', $createdVacancyId))->form();
            $client->submit($deleteForm);
            $this->assertResponseRedirects('/admin/vacantes');

            $em->clear();
            $this->assertNull($vacancyRepo->find($createdVacancyId));
            $createdVacancyId = null;
        } finally {
            if (null !== $createdVacancyId) {
                $v = $vacancyRepo->find($createdVacancyId);
                if (null !== $v) {
                    $em->remove($v);
                }
            }
            $u = $userRepo->findOneByEmail($email);
            if (null !== $u) {
                $em->remove($u);
            }
            $em->flush();
        }
    }
}
