<?php

namespace App\Tests;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class SeoRoutesControllerTest extends WebTestCase
{
    public function testDedicatedServiceLandingPagesLoadWithSeoMetadata(): void
    {
        $client = static::createClient();

        $routes = [
            '/servicios/desarrollo-software-a-medida' => 'Desarrollo de software a medida en Ecuador',
            '/servicios/desarrollo-web-y-movil' => 'Desarrollo web y aplicaciones móviles',
            '/servicios/arquitectura-cloud-devops' => 'Arquitectura Cloud y consultoría DevOps',
            '/servicios/consultoria-auditoria-ti' => 'Consultoría estratégica y auditoría TI',
        ];

        foreach ($routes as $path => $expectedH1) {
            $crawler = $client->request('GET', $path);

            $this->assertResponseIsSuccessful();
            $this->assertSelectorTextContains('h1', $expectedH1);
            $this->assertSelectorExists('link[rel="canonical"]');
            $this->assertSelectorExists('meta[property="og:title"]');
            $this->assertSelectorExists('meta[property="og:description"]');
            $this->assertSelectorExists('meta[property="og:image"]');
            $this->assertStringContainsString('ProfessionalService', $client->getResponse()->getContent());
            $this->assertStringContainsString('SOFTCOREC S.A.S.', $client->getResponse()->getContent());
        }
    }

    public function testUnknownServiceSlugReturns404(): void
    {
        $client = static::createClient();
        $client->request('GET', '/servicios/servicio-inexistente');

        $this->assertResponseStatusCodeSame(404);
    }

    public function testCaseStudiesIndexAndDetailsLoadSuccessfully(): void
    {
        $client = static::createClient();

        $client->request('GET', '/casos-de-exito');
        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('h1', 'Casos de éxito');

        $slugs = [
            'erp-web-gestion-operativa-logistica',
            'portal-autoservicio-api-b2b-financiero',
            'migracion-cloud-pipeline-cicd-retail',
            'aplicacion-web-analitica-sector-salud',
        ];

        foreach ($slugs as $slug) {
            $client->request('GET', '/casos-de-exito/' . $slug);
            $this->assertResponseIsSuccessful();
            $this->assertSelectorExists('h1#case-detail-title');
            $this->assertSelectorExists('link[rel="canonical"]');
        }
    }

    public function testBlogIndexAndArticlesLoadSuccessfully(): void
    {
        $client = static::createClient();

        $client->request('GET', '/blog');
        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('h1', 'Guías de arquitectura');

        $slugs = [
            'integrar-facturacion-electronica-sri-ecuador-api',
            'cuando-migrar-sistema-legado-docker-cloud',
            'erp-a-medida-vs-erp-saas-empresas-ecuador',
            'seguridad-owasp-apis-empresariales-ecuador',
            'app-movil-empresarial-offline-first-ventas-campo',
            'optimizar-postgresql-alto-volumen-transacciones-erp',
            'arquitectura-microservicios-vs-monolito-modular',
            'automatizar-despliegues-cicd-sin-caidas-produccion',
            'integracion-pasarelas-pago-ecuador-web-movil',
            'auditoria-deuda-tecnica-software-empresarial',
            'observabilidad-monitoreo-24-7-sistemas-criticos',
            'portal-clientes-b2b-autoservicio-reducir-carga-operativa',
        ];

        foreach ($slugs as $slug) {
            $client->request('GET', '/blog/' . $slug);
            $this->assertResponseIsSuccessful();
            $this->assertSelectorExists('h1#blog-article-title');
            $this->assertSelectorCount(3, '.blog-kpi-card');
            $this->assertSelectorExists('.blog-diagram-figure');
            $this->assertSelectorCount(4, '.blog-diagram-node');
            $this->assertSelectorExists('.blog-matrix-figure');
            $this->assertSelectorExists('.blog-arch-note');
            $this->assertStringContainsString('BlogPosting', $client->getResponse()->getContent());
        }
    }

    public function testDynamicSitemapIncludesAllSeoUrls(): void
    {
        $client = static::createClient();
        $client->request('GET', '/sitemap.xml');

        $this->assertResponseIsSuccessful();
        $this->assertStringContainsString('application/xml', (string) $client->getResponse()->headers->get('Content-Type'));

        $xml = (string) $client->getResponse()->getContent();
        $this->assertStringContainsString('/servicios/desarrollo-software-a-medida</loc>', $xml);
        $this->assertStringContainsString('/servicios/desarrollo-web-y-movil</loc>', $xml);
        $this->assertStringContainsString('/servicios/arquitectura-cloud-devops</loc>', $xml);
        $this->assertStringContainsString('/servicios/consultoria-auditoria-ti</loc>', $xml);
        $this->assertStringContainsString('/casos-de-exito/erp-web-gestion-operativa-logistica</loc>', $xml);
        $this->assertStringContainsString('/blog/integrar-facturacion-electronica-sri-ecuador-api</loc>', $xml);
    }
}
