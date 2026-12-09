<?php

namespace App\Service;

final class ServiceLandingCatalog
{
    /**
     * @return list<array<string, mixed>>
     */
    public function all(): array
    {
        return array_values($this->indexed());
    }

    /**
     * @return array<string, mixed>|null
     */
    public function findBySlug(string $slug): ?array
    {
        return $this->indexed()[$slug] ?? null;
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
    private function indexed(): array
    {
        return [
            'desarrollo-software-a-medida' => [
                'slug' => 'desarrollo-software-a-medida',
                'shortTitle' => 'Desarrollo de Software a Medida',
                'eyebrow' => 'Ingeniería Core · Ecuador & Latinoamérica',
                'seoTitle' => 'Desarrollo de Software a Medida en Ecuador | SoftCorec',
                'metaDescription' => 'Desarrollo de software a medida en Ecuador (Machala, Guayaquil, Quito) y Latam. Sistemas ERP, APIs RESTful, facturación SRI y arquitecturas escalables en Symfony y PostgreSQL.',
                'h1' => 'Desarrollo de software a medida en Ecuador y Latinoamérica',
                'h1Prefix' => 'Desarrollo de software a medida en',
                'h1Highlight' => 'Ecuador y Latinoamérica',
                'h1Suffix' => '',
                'lead' => 'Diseñamos y construimos sistemas críticos, ERPs modulares y APIs B2B adaptados exactamente a las reglas operativas de tu empresa, eliminando cuellos de botella y dependencias de licencias rígidas.',
                'problemTitle' => '¿Cuándo tu empresa necesita software a medida?',
                'problemDescription' => 'Muchas organizaciones en Machala, Guayaquil, Quito y toda Latinoamérica frenan su crecimiento al depender de hojas de cálculo desconectadas o plataformas SaaS que no soportan sus flujos fiscales, logísticos o de aprobación interna.',
                'painPoints' => [
                    'Procesos manuales duplicados entre inventario, ventas, despacho y contabilidad.',
                    'Software genérico con licencias crecientes que no se integra con el SRI ni con tus bancos.',
                    'Sistemas legados lentos o difíciles de mantener que detienen a tu equipo comercial.',
                    'Falta de trazabilidad y reportes gerenciales confiables en tiempo real.',
                ],
                'solutionHighlights' => [
                    [
                        'title' => 'Arquitectura limpia y modular',
                        'description' => 'Aplicamos DDD, arquitectura hexagonal y pruebas automatizadas para que tu sistema evolucione durante años sin deuda técnica.',
                    ],
                    [
                        'title' => 'Integraciones B2B y cumplimiento local',
                        'description' => 'Conectamos tu operación con facturación electrónica del SRI, pasarelas de pago, ERPs existentes y webhooks en tiempo real.',
                    ],
                    [
                        'title' => 'Propiedad total del código',
                        'description' => 'Sin ataduras de licencias por usuario. Recibes código fuente documentado, pipelines CI/CD y transferencia de conocimiento.',
                    ],
                ],
                'deliverables' => [
                    'Documento de arquitectura técnica y modelado de dominio',
                    'Backend robusto y APIs RESTful / GraphQL documentadas (OpenAPI)',
                    'Suite de pruebas funcionales y de integración automatizadas',
                    'Despliegue reproducible con Docker y documentación operativa',
                ],
                'stack' => ['PHP 8.4', 'Symfony', 'Node.js', 'PostgreSQL', 'Redis', 'Docker', 'OpenAPI'],
                'ctaTitle' => 'Cotiza tu proyecto de software a medida',
                'ctaDescription' => 'Agenda una sesión técnica sin costo con un arquitecto de SoftCorec para evaluar alcance, tiempos y presupuesto.',
                'ctaButton' => 'Solicitar diagnóstico de software',
                'ctaServiceValue' => 'software',
                'relatedCaseSlug' => 'erp-web-gestion-operativa-logistica',
                'serviceType' => 'Desarrollo de Software a Medida',
                'iconKey' => 'code',
            ],
            'desarrollo-web-y-movil' => [
                'slug' => 'desarrollo-web-y-movil',
                'shortTitle' => 'Desarrollo Web y Móvil',
                'eyebrow' => 'Producto Digital & UX · Ecuador & Latam',
                'seoTitle' => 'Desarrollo Web y Móvil en Ecuador | Aplicaciones Escalables | SoftCorec',
                'metaDescription' => 'Empresa de desarrollo web y móvil en Ecuador y Latinoamérica. Portales corporativos, aplicaciones React/TypeScript, apps móviles y plataformas rápidas optimizadas para conversión.',
                'h1' => 'Desarrollo web y aplicaciones móviles de alto rendimiento',
                'h1Prefix' => 'Desarrollo web y aplicaciones móviles de',
                'h1Highlight' => 'alto rendimiento',
                'h1Suffix' => '',
                'lead' => 'Creamos aplicaciones web progresivas, portales de autoservicio y apps móviles rápidas, seguras y pensadas para la conversión de clientes y la productividad de tus equipos en campo.',
                'problemTitle' => 'El costo oculto de una interfaz lenta o fragmentada',
                'problemDescription' => 'Una plataforma web difícil de usar en móvil o con tiempos de carga altos provoca abandono de clientes, errores de digitación en campo y sobrecarga en soporte técnico.',
                'painPoints' => [
                    'Portales lentos que penalizan tu posicionamiento en Google y ahuyentan clientes móviles.',
                    'Equipos comerciales o técnicos sin acceso ágil desde smartphones en ruta.',
                    'Interfaces desactualizadas que generan fricción y altos costos de capacitación.',
                    'Experiencias web y móvil desconectadas que duplican mantenimiento.',
                ],
                'solutionHighlights' => [
                    [
                        'title' => 'Enfoque Mobile-First y Core Web Vitals',
                        'description' => 'Diseñamos interfaces ligeras con tiempos de carga óptimos, accesibilidad WCAG y navegación clara en cualquier pantalla.',
                    ],
                    [
                        'title' => 'Frontend moderno conectado a APIs seguras',
                        'description' => 'Construimos SPAs con React y TypeScript o aplicaciones SSR rápidas con Symfony, Turbo y Stimulus según la necesidad del negocio.',
                    ],
                    [
                        'title' => 'Apps móviles nativas y multiplataforma',
                        'description' => 'Desarrollo orientado a rendimiento real con sincronización offline, notificaciones push y control granular de sesiones.',
                    ],
                ],
                'deliverables' => [
                    'Prototipo interactivo y sistema de componentes UI reutilizable',
                    'Aplicación web responsive y/o app móvil lista para producción',
                    'Optimización de rendimiento (Core Web Vitals) y SEO técnico integrado',
                    'Monitoreo de errores, analítica de conversión y soporte post-lanzamiento',
                ],
                'stack' => ['React', 'TypeScript', 'Vite', 'Symfony UX', 'Kotlin', 'Bootstrap 5', 'REST / GraphQL'],
                'ctaTitle' => 'Lanza tu plataforma web o app móvil',
                'ctaDescription' => 'Cuéntanos qué proceso o producto digital deseas construir y diseñaremos una hoja de ruta clara por sprints.',
                'ctaButton' => 'Planificar mi app web o móvil',
                'ctaServiceValue' => 'web-mobile',
                'relatedCaseSlug' => 'aplicacion-web-analitica-sector-salud',
                'serviceType' => 'Desarrollo Web y Móvil',
                'iconKey' => 'mobile',
            ],
            'arquitectura-cloud-devops' => [
                'slug' => 'arquitectura-cloud-devops',
                'shortTitle' => 'Arquitectura Cloud & DevOps',
                'eyebrow' => 'Infraestructura & Resiliencia · Latam',
                'seoTitle' => 'Arquitectura Cloud y Consultoría DevOps en Ecuador y Latam | SoftCorec',
                'metaDescription' => 'Consultoría Cloud y DevOps en Ecuador y Latinoamérica. Migración a AWS, Docker, Kubernetes, CI/CD, alta disponibilidad y reducción de costos de infraestructura.',
                'h1' => 'Arquitectura Cloud y consultoría DevOps en Latinoamérica',
                'h1Prefix' => 'Arquitectura Cloud y consultoría DevOps en',
                'h1Highlight' => 'Latinoamérica',
                'h1Suffix' => '',
                'lead' => 'Modernizamos tu infraestructura con contenedores, automatización CI/CD e infraestructura como código para lograr despliegues sin caídas, alta disponibilidad y control real de costos cloud.',
                'problemTitle' => 'Infraestructura frágil que frena tus lanzamientos',
                'problemDescription' => 'Despliegues manuales los viernes por la noche, servidores sin respaldo automatizado y facturas cloud impredecibles exponen a tu empresa a caídas costosas y brechas de seguridad.',
                'painPoints' => [
                    'Caídas del sistema durante picos de tráfico o actualizaciones manuales.',
                    'Dependencia de un único servidor on-premise sin alta disponibilidad ni backups probados.',
                    'Costos mensuales en la nube elevados por recursos mal dimensionados.',
                    'Ausencia de observabilidad, alertas tempranas y trazabilidad de incidentes.',
                ],
                'solutionHighlights' => [
                    [
                        'title' => 'Contenerización y orquestación',
                        'description' => 'Empaquetamos tus aplicaciones en Docker y Kubernetes para entornos idénticos entre desarrollo, QA y producción.',
                    ],
                    [
                        'title' => 'Pipelines CI/CD sin tiempo de inactividad',
                        'description' => 'Automatizamos pruebas, análisis de seguridad y despliegues Blue/Green o Rolling con rollback inmediato.',
                    ],
                    [
                        'title' => 'Seguridad perimetral y FinOps',
                        'description' => 'Implementamos WAF, SSL/TLS, políticas Zero Trust con Cloudflare y optimización continua del gasto en AWS.',
                    ],
                ],
                'deliverables' => [
                    'Arquitectura Cloud documentada con diagrama de red y alta disponibilidad',
                    'Repositorios de Infraestructura como Código (Terraform / Docker Compose / K8s)',
                    'Pipelines CI/CD automatizados con controles de calidad y seguridad',
                    'Paneles de observabilidad, alertas 24/7 y plan probado de recuperación ante desastres',
                ],
                'stack' => ['AWS', 'Docker', 'Kubernetes', 'Terraform', 'Cloudflare', 'GitHub Actions', 'PostgreSQL'],
                'ctaTitle' => 'Escala tu operación en la nube con seguridad',
                'ctaDescription' => 'Evaluamos tu arquitectura actual y trazamos un plan de migración o optimización Cloud sin detener tu negocio.',
                'ctaButton' => 'Solicitar evaluación Cloud & DevOps',
                'ctaServiceValue' => 'cloud',
                'relatedCaseSlug' => 'migracion-cloud-pipeline-cicd-retail',
                'serviceType' => 'Arquitectura Cloud y DevOps',
                'iconKey' => 'cloud',
            ],
            'consultoria-auditoria-ti' => [
                'slug' => 'consultoria-auditoria-ti',
                'shortTitle' => 'Consultoría y Auditoría TI',
                'eyebrow' => 'Estrategia & Seguridad · Ecuador & Latam',
                'seoTitle' => 'Consultoría y Auditoría TI en Ecuador | Seguridad y Arquitectura | SoftCorec',
                'metaDescription' => 'Consultoría y auditoría TI para empresas en Ecuador (Machala, Guayaquil, Quito) y Latam. Revisión de código, rendimiento SQL, mitigación OWASP y modernización de legado.',
                'h1' => 'Consultoría estratégica y auditoría TI para empresas',
                'h1Prefix' => 'Consultoría estratégica y auditoría TI para',
                'h1Highlight' => 'empresas',
                'h1Suffix' => '',
                'lead' => 'Diagnosticamos tu plataforma actual, identificamos cuellos de botella de rendimiento, vulnerabilidades de seguridad y deuda técnica, y te entregamos un plan priorizado por impacto de negocio.',
                'problemTitle' => 'Decisiones tecnológicas a ciegas cuestan tiempo y capital',
                'problemDescription' => 'Antes de reescribir un sistema completo o invertir en nueva infraestructura, necesitas visibilidad objetiva sobre el estado real de tu código, tus bases de datos y tu postura de ciberseguridad.',
                'painPoints' => [
                    'Sistemas lentos cuyo origen nadie logra aislar entre código, red o base de datos.',
                    'Incertidumbre sobre vulnerabilidades OWASP, permisos excesivos o fuga de datos.',
                    'Proyectos de software retrasados por falta de gobierno técnico o arquitectura clara.',
                    'Dudas estratégicas sobre modernizar un sistema legado vs. construir uno nuevo.',
                ],
                'solutionHighlights' => [
                    [
                        'title' => 'Auditoría de código, arquitectura y SQL',
                        'description' => 'Ejecutamos profiling profundo, revisión de consultas críticas, indexación y evaluación de mantenibilidad.',
                    ],
                    [
                        'title' => 'Hardening y ciberseguridad OWASP',
                        'description' => 'Revisamos autenticación, manejo de sesiones, cifrado, cabeceras de seguridad y superficie de ataque.',
                    ],
                    [
                        'title' => 'Hoja de ruta ejecutiva y acompañamiento CTO',
                        'description' => 'Entregamos hallazgos claros para gerencia y equipo técnico, priorizados por riesgo, esfuerzo y retorno.',
                    ],
                ],
                'deliverables' => [
                    'Informe ejecutivo y técnico de auditoría con matriz de riesgos',
                    'Diagnóstico de rendimiento de aplicación y base de datos (SQL Tuning)',
                    'Checklist de remediación de seguridad basado en OWASP Top 10',
                    'Plan de modernización por fases con estimación de esfuerzo e impacto',
                ],
                'stack' => ['OWASP Top 10', 'SQL Tuning', 'Profiling', 'Code Review', 'OAuth2 / JWT', 'Zero Trust'],
                'ctaTitle' => 'Obtén claridad técnica antes de tu próxima inversión',
                'ctaDescription' => 'Conversemos sobre los retos actuales de tu plataforma y definamos una auditoría enfocada en resultados medibles.',
                'ctaButton' => 'Agendar auditoría TI',
                'ctaServiceValue' => 'consultoria',
                'relatedCaseSlug' => 'portal-autoservicio-api-b2b-financiero',
                'serviceType' => 'Consultoría y Auditoría TI',
                'iconKey' => 'document',
            ],
        ];
    }
}
