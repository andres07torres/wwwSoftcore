<?php

namespace App\Service;

final class CaseStudyCatalog
{
    /**
     * @return list<array<string, mixed>>
     */
    public function all(): array
    {
        return array_values($this->enriched());
    }

    /**
     * @return array<string, mixed>|null
     */
    public function findBySlug(string $slug): ?array
    {
        return $this->enriched()[$slug] ?? null;
    }

    /**
     * @return list<string>
     */
    public function slugs(): array
    {
        return array_keys($this->indexed());
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    private function enriched(): array
    {
        $english = $this->englishTranslations();
        $result = [];

        foreach ($this->indexed() as $slug => $item) {
            $result[$slug] = array_merge($item, [
                'en' => $english[$slug] ?? [],
            ]);
        }

        return $result;
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    private function indexed(): array
    {
        return [
            'erp-web-gestion-operativa-logistica' => [
                'slug' => 'erp-web-gestion-operativa-logistica',
                'title' => 'Plataforma de Gestión Operativa (ERP Web)',
                'h1Prefix' => 'Plataforma de',
                'h1Highlight' => 'Gestión Operativa',
                'h1Suffix' => '(ERP Web)',
                'seoTitle' => 'Caso de Éxito: ERP Web de Logística a Medida | SoftCorec Ecuador',
                'metaDescription' => 'Cómo SoftCorec redujo en 45% los tiempos de despacho mediante un ERP web modular con Symfony, PostgreSQL y Docker para el sector logística.',
                'category' => 'Software a Medida',
                'client' => 'Sector Logística · Ecuador',
                'year' => '2025',
                'metric' => '-45% en tiempos de despacho',
                'summary' => 'Sistema web modular para control de inventarios, trazabilidad de pedidos en tiempo real y facturación automatizada con paneles gerenciales.',
                'image' => 'assets/images/hero/hero-1.webp',
                'imageAlt' => 'Vista previa de la Plataforma de Gestión Operativa ERP Web',
                'challenge' => 'La operación logística gestionaba inventarios, guías de remisión y facturación en tres sistemas desconectados y hojas de cálculo. Esto provocaba quiebres de stock no detectados, demoras en el cierre de rutas y reprocesos administrativos diarios.',
                'architecture' => 'Diseñamos un ERP web modular sobre Symfony y PostgreSQL con arquitectura orientada a dominio, separación de módulos (Bodega, Despachos, Facturación Electrónica y Reportería) y despliegue contenerizado en Docker. Se integraron colas asíncronas para la generación de documentos y paneles ejecutivos en tiempo real.',
                'solutionSteps' => [
                    'Modelado unificado de inventario multi-bodega con trazabilidad por lote y movimiento.',
                    'Motor de reglas de despacho y asignación automática de rutas por zona geográfica.',
                    'Integración directa con emisión de comprobantes electrónicos y conciliación automática.',
                    'Paneles gerenciales con KPIs de cumplimiento, rotación y tiempos de entrega.',
                ],
                'impactMetrics' => [
                    ['value' => '-45%', 'label' => 'Reducción en tiempos de despacho'],
                    ['value' => '100%', 'label' => 'Trazabilidad de pedidos en tiempo real'],
                    ['value' => '0', 'label' => 'Reprocesos manuales en facturación diaria'],
                ],
                'technologies' => ['Symfony', 'PostgreSQL', 'Docker', 'Bootstrap 5', 'Redis'],
                'relatedServiceSlug' => 'desarrollo-software-a-medida',
            ],
            'portal-autoservicio-api-b2b-financiero' => [
                'slug' => 'portal-autoservicio-api-b2b-financiero',
                'title' => 'Portal de Autoservicio & API B2B',
                'h1Prefix' => 'Portal de Autoservicio &',
                'h1Highlight' => 'API B2B',
                'h1Suffix' => '',
                'seoTitle' => 'Portal de Autoservicio de API y B2B Financiero | Caso de Éxito | SoftCorec',
                'metaDescription' => 'Caso de éxito: portal de autoservicio de API B2B con OAuth2, Redis y AWS que alcanzó 99.98% de disponibilidad mensual para el sector financiero en Latinoamérica.',
                'category' => 'APIs & Microservicios',
                'client' => 'Sector Financiero · Latam',
                'year' => '2025',
                'metric' => '99.98% uptime mensual',
                'summary' => 'Arquitectura RESTful de alta concurrencia con autenticación OAuth2, integración de pasarelas de pago y sincronización asíncrona con caché Redis.',
                'image' => 'assets/images/hero/hero-3.webp',
                'imageAlt' => 'Vista previa del Portal de Autoservicio y API B2B',
                'challenge' => 'El cliente necesitaba habilitar integraciones seguras con aliados comerciales y ofrecer un portal de autoservicio para consultas y pagos, pero su backend anterior colapsaba en cierres de mes y carecía de control de tasa y auditoría por cliente API.',
                'architecture' => 'Construimos una API B2B sobre PHP 8.4 y Symfony con autenticación OAuth2, rate limiting distribuido con Redis, colas de mensajería para conciliación bancaria y despliegue en AWS con balanceo de carga y observabilidad completa.',
                'solutionSteps' => [
                    'Autenticación OAuth2 con rotación de credenciales y permisos granulares por aliado.',
                    'Capa de caché distribuido en Redis y optimización de consultas críticas en PostgreSQL.',
                    'Procesamiento asíncrono con reintentos idempotentes para webhooks de pasarelas de pago.',
                    'Auditoría inmutable de transacciones y alertas automáticas de latencia.',
                ],
                'impactMetrics' => [
                    ['value' => '99.98%', 'label' => 'Disponibilidad mensual sostenida'],
                    ['value' => '<120ms', 'label' => 'Latencia promedio en endpoints críticos'],
                    ['value' => '3x', 'label' => 'Capacidad de aliados B2B integrados'],
                ],
                'technologies' => ['PHP 8.4', 'Symfony', 'Redis', 'AWS', 'OAuth2'],
                'relatedServiceSlug' => 'consultoria-auditoria-ti',
            ],
            'migracion-cloud-pipeline-cicd-retail' => [
                'slug' => 'migracion-cloud-pipeline-cicd-retail',
                'title' => 'Migración Cloud & Pipeline CI/CD',
                'h1Prefix' => 'Migración Cloud &',
                'h1Highlight' => 'Pipeline CI/CD',
                'h1Suffix' => '',
                'seoTitle' => 'Caso de Éxito: Migración Cloud y CI/CD en Retail | SoftCorec',
                'metaDescription' => 'Contenerización con Docker y Kubernetes, automatización CI/CD y despliegues 5x más rápidos sin tiempo de inactividad para el sector retail.',
                'category' => 'Cloud & DevOps',
                'client' => 'Sector Retail · Ecuador',
                'year' => '2024',
                'metric' => 'Despliegues 5x más rápidos',
                'summary' => 'Contenerización de aplicaciones legadas, infraestructura como código y despliegues automatizados sin tiempo de inactividad con monitoreo 24/7.',
                'image' => 'assets/images/hero/hero-2.webp',
                'imageAlt' => 'Infraestructura Cloud y automatización CI/CD',
                'challenge' => 'La cadena retail sufría ventanas de mantenimiento obligatorias cada vez que actualizaba su plataforma comercial y experimentaba saturación en temporadas de alta demanda por depender de servidores configurados manualmente.',
                'architecture' => 'Contenerizamos los servicios principales en Docker, orquestamos cargas con Kubernetes, implementamos protección perimetral y CDN con Cloudflare, y automatizamos el ciclo completo de integración y despliegue continuo con rollback instantáneo.',
                'solutionSteps' => [
                    'Contenerización reproducible de aplicaciones legadas y desacople de sesiones.',
                    'Definición de infraestructura como código y entornos replicables de QA y Producción.',
                    'Pipelines CI/CD con pruebas automáticas y despliegues zero-downtime.',
                    'Monitoreo centralizado de métricas, logs y protección WAF perimetral.',
                ],
                'impactMetrics' => [
                    ['value' => '5x', 'label' => 'Mayor velocidad en frecuencia de despliegues'],
                    ['value' => '0 min', 'label' => 'Inactividad durante actualizaciones'],
                    ['value' => '-30%', 'label' => 'Reducción en costos operativos de infraestructura'],
                ],
                'technologies' => ['Kubernetes', 'Docker', 'Cloudflare', 'CI/CD', 'Terraform'],
                'relatedServiceSlug' => 'arquitectura-cloud-devops',
            ],
            'aplicacion-web-analitica-sector-salud' => [
                'slug' => 'aplicacion-web-analitica-sector-salud',
                'title' => 'Aplicación Web Interactiva de Analítica',
                'h1Prefix' => 'Aplicación Web Interactiva de',
                'h1Highlight' => 'Analítica',
                'h1Suffix' => '',
                'seoTitle' => 'Caso de Éxito: Plataforma Web de Analítica Clínica | SoftCorec',
                'metaDescription' => 'Aplicación web reactiva en React, TypeScript y PostgreSQL con +98 en Core Web Vitals y control granular de permisos para el sector salud.',
                'category' => 'Frontend & UX',
                'client' => 'Sector Salud · Ecuador',
                'year' => '2024',
                'metric' => '+98 puntaje Core Web Vitals',
                'summary' => 'Interfaz reactiva mobile-first para visualización de indicadores clínicos, generación de reportes exportables y control granular de permisos.',
                'image' => 'assets/images/hero/hero-4.webp',
                'imageAlt' => 'Dashboard interactivo de analítica web',
                'challenge' => 'Directores médicos y personal administrativo necesitaban consultar indicadores operativos desde escritorio y tablet, pero los reportes tardaban minutos en generarse y no contaban con control de acceso diferenciado por sede.',
                'architecture' => 'Desarrollamos una SPA moderna con React, TypeScript y Vite conectada a vistas materializadas optimizadas en PostgreSQL, con autorización basada en roles (RBAC) y exportación asíncrona de reportes.',
                'solutionSteps' => [
                    'Diseño UX orientado a lectura rápida de indicadores críticos y filtros dinámicos.',
                    'Optimización de consultas analíticas y paginación eficiente en PostgreSQL.',
                    'Control granular de permisos por rol, sede y trazabilidad de exportaciones.',
                    'Optimización de carga inicial alcanzando puntajes sobresalientes en Core Web Vitals.',
                ],
                'impactMetrics' => [
                    ['value' => '+98', 'label' => 'Puntaje en Core Web Vitals'],
                    ['value' => '<2 seg', 'label' => 'Tiempo de carga de tableros consolidados'],
                    ['value' => '100%', 'label' => 'Adopción por dirección médica y sedes'],
                ],
                'technologies' => ['React', 'TypeScript', 'Vite', 'PostgreSQL'],
                'relatedServiceSlug' => 'desarrollo-web-y-movil',
            ],
        ];
    }

    /**
     * @return array<string, array<string, string>>
     */
    private function englishTranslations(): array
    {
        return [
            'erp-web-gestion-operativa-logistica' => [
                'category' => 'Custom Software',
                'client' => 'Logistics & Distribution Sector',
                'title' => 'Operations Management Platform (Web ERP)',
                'summary' => 'Modular web system for inventory control, real-time order traceability, and automated billing with executive dashboards.',
                'metric' => '-42% operational processing time',
            ],
            'portal-autoservicio-api-b2b-financiero' => [
                'category' => 'Web & APIs',
                'client' => 'Financial Services',
                'title' => 'Self-Service Portal & B2B API',
                'summary' => 'High-concurrency RESTful architecture with OAuth2 authentication, payment gateway integration, and async Redis caching.',
                'metric' => '99.98% availability under load',
            ],
            'migracion-cloud-pipeline-cicd-retail' => [
                'category' => 'Cloud & DevOps',
                'client' => 'Regional Retail',
                'title' => 'Cloud Migration & CI/CD Pipeline',
                'summary' => 'Containerization of legacy applications, Infrastructure as Code, and zero-downtime automated deployments with 24/7 monitoring.',
                'metric' => '5x faster deployments',
            ],
            'aplicacion-web-analitica-sector-salud' => [
                'category' => 'Frontend & UX',
                'client' => 'Healthcare Sector',
                'title' => 'Interactive Clinical Analytics Web App',
                'summary' => 'Mobile-first reactive interface for clinical KPI visualization, exportable reporting, and granular role permissions.',
                'metric' => 'Core Web Vitals 98/100',
            ],
        ];
    }
}
