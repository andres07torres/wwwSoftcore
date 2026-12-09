<?php

namespace App\Service;

final class BlogArticleCatalog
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
            'integrar-facturacion-electronica-sri-ecuador-api' => [
                'slug' => 'integrar-facturacion-electronica-sri-ecuador-api',
                'title' => 'Cómo integrar la facturación electrónica del SRI en Ecuador mediante API sin frenar tu operación',
                'h1Prefix' => 'Cómo integrar la',
                'h1Highlight' => 'facturación electrónica del SRI',
                'h1Suffix' => 'en Ecuador mediante API sin frenar tu operación',
                'seoTitle' => 'Integrar Facturación Electrónica del SRI en Ecuador por API | SoftCorec',
                'metaDescription' => 'Guía técnica y comercial para gerentes y CTOs en Ecuador: arquitectura recomendada, firma XAdES-BES, colas asíncronas y manejo de contingencias con los web services del SRI.',
                'category' => 'Integraciones & Ecuador',
                'publishedAt' => '2026-11-18',
                'updatedAt' => '2026-12-01',
                'readingMinutes' => 7,
                'author' => 'Equipo de Arquitectura SoftCorec',
                'excerpt' => 'Aprende cómo diseñar una integración resiliente con los servicios SOAP del SRI (Recepción y Autorización), evitando bloqueos en caja o en tu ERP cuando el SRI presenta latencia.',
                'tags' => ['SRI Ecuador', 'Facturación Electrónica', 'APIs', 'Symfony', 'Arquitectura'],
                'relatedServiceSlug' => 'desarrollo-software-a-medida',
                'sections' => [
                    [
                        'heading' => 'El error más común: acoplar el punto de venta al tiempo de respuesta del SRI',
                        'paragraphs' => [
                            'En muchas empresas de Ecuador, el sistema de facturación espera de forma síncrona a que el servicio web del SRI valide y autorice el comprobante antes de permitir continuar al cajero o cerrar un pedido. Cuando hay alta demanda tributaria o microcortes de red, toda la operación comercial se detiene.',
                            'Una arquitectura profesional desacopla la generación del XML y la firma digital XAdES-BES del proceso de envío y consulta de autorización, utilizando colas de mensajes y reintentos controlados.',
                        ],
                    ],
                    [
                        'heading' => 'Flujo arquitectónico recomendado paso a paso',
                        'paragraphs' => [
                            'Para garantizar cumplimiento normativo y continuidad operativa, recomendamos implementar una tubería de estados claramente auditables:',
                        ],
                        'bullets' => [
                            'Generación del XML conforme al esquema vigente del SRI (Factura, Retención, Nota de Crédito, Guía de Remisión) con cálculo validado de la clave de acceso de 49 dígitos.',
                            'Firma electrónica XAdES-BES utilizando el certificado .p12 almacenado de forma cifrada (nunca en texto plano en el repositorio).',
                            'Encolamiento asíncrono (por ejemplo, con Symfony Messenger y PostgreSQL/Redis) hacia el servicio de Recepción del SRI.',
                            'Consulta automática al servicio de Autorización con backoff exponencial, almacenamiento del XML autorizado, generación del RIDE en PDF y envío automático por correo al cliente.',
                        ],
                    ],
                    [
                        'heading' => 'Seguridad, auditoría y escalabilidad',
                        'paragraphs' => [
                            'Al centralizar la emisión en una API interna desacoplada, tu e-commerce, tu ERP y tus puntos de venta en Machala, Guayaquil o Quito pueden emitir comprobantes bajo las mismas reglas tributarias, con trazabilidad completa y alertas automáticas ante certificados próximos a vencer.',
                        ],
                    ],
                ],
            ],
            'cuando-migrar-sistema-legado-docker-cloud' => [
                'slug' => 'cuando-migrar-sistema-legado-docker-cloud',
                'title' => 'Cuándo migrar un sistema legado a Docker y Cloud (y cómo hacerlo sin detener tu negocio)',
                'h1Prefix' => 'Cuándo migrar un sistema legado a',
                'h1Highlight' => 'Docker y Cloud',
                'h1Suffix' => '(y cómo hacerlo sin detener tu negocio)',
                'seoTitle' => 'Cuándo Migrar un Sistema Legado a Docker y Cloud | Guía CTO | SoftCorec',
                'metaDescription' => 'Señales claras de que tu sistema legado limita el crecimiento de tu empresa y la estrategia paso a paso para contenerizar con Docker y migrar a la nube sin caídas.',
                'category' => 'Cloud & DevOps',
                'publishedAt' => '2026-11-25',
                'updatedAt' => '2026-12-03',
                'readingMinutes' => 6,
                'author' => 'Equipo Cloud & DevOps SoftCorec',
                'excerpt' => 'Descubre las 5 señales técnicas y financieras que indican que es momento de modernizar tu infraestructura y cómo aplicar una migración progresiva sin riesgo operativo.',
                'tags' => ['Docker', 'Cloud', 'DevOps', 'Sistemas Legados', 'AWS'],
                'relatedServiceSlug' => 'arquitectura-cloud-devops',
                'sections' => [
                    [
                        'heading' => '5 señales de que tu infraestructura actual está costando más de lo que ahorra',
                        'paragraphs' => [
                            'Mantener un servidor físico en oficina o un VPS configurado manualmente parece económico al principio, hasta que el crecimiento del negocio expone sus límites reales:',
                        ],
                        'bullets' => [
                            'Cada actualización requiere detener el sistema fuera de horario laboral y genera temor a romper producción.',
                            'Solo una persona conoce cómo está configurado el servidor y qué librerías tiene instaladas.',
                            'Los backups existen en papel, pero nunca se ha probado una restauración completa.',
                            'En cierres de mes o campañas comerciales, la aplicación se vuelve lenta o se cae.',
                            'Los incidentes de conectividad eléctrica o de internet local interrumpen el trabajo de sucursales remotas.',
                        ],
                    ],
                    [
                        'heading' => 'Migración progresiva: contenerizar primero, optimizar después',
                        'paragraphs' => [
                            'Migrar a la nube no significa reescribir todo desde cero el día uno. En SoftCorec aplicamos una estrategia incremental que reduce el riesgo al mínimo: primero encapsulamos la aplicación y sus dependencias en imágenes Docker reproducibles, separamos almacenamiento persistente y sesiones, y automatizamos despliegues con CI/CD.',
                            'Una vez estabilizada en Cloud (AWS o infraestructura gestionada con Cloudflare), se optimizan consultas de base de datos, autoescalado y costos mensuales mediante métricas reales de consumo.',
                        ],
                    ],
                ],
            ],
            'erp-a-medida-vs-erp-saas-empresas-ecuador' => [
                'slug' => 'erp-a-medida-vs-erp-saas-empresas-ecuador',
                'title' => 'ERP a medida vs. ERP SaaS: cómo elegir la mejor opción para tu empresa en crecimiento',
                'h1Prefix' => 'ERP a medida vs. ERP SaaS:',
                'h1Highlight' => 'cómo elegir la mejor opción',
                'h1Suffix' => 'para tu empresa en crecimiento',
                'seoTitle' => 'ERP a Medida vs ERP SaaS en Ecuador: Comparativa para Gerentes | SoftCorec',
                'metaDescription' => 'Comparativa objetiva de costos a 3 años, flexibilidad operativa, integraciones con el SRI y propiedad de datos entre un ERP a medida y un ERP SaaS.',
                'category' => 'Estrategia TI',
                'publishedAt' => '2026-12-02',
                'updatedAt' => '2026-12-05',
                'readingMinutes' => 8,
                'author' => 'Equipo de Consultoría SoftCorec',
                'excerpt' => 'Analizamos con criterio financiero y técnico cuándo conviene adoptar un ERP SaaS estándar y en qué punto un ERP a medida ofrece mayor retorno de inversión.',
                'tags' => ['ERP a Medida', 'SaaS', 'Transformación Digital', 'Ecuador', 'ROI'],
                'relatedServiceSlug' => 'consultoria-auditoria-ti',
                'sections' => [
                    [
                        'heading' => 'Cuándo un ERP SaaS es la decisión correcta',
                        'paragraphs' => [
                            'Si tu empresa tiene procesos administrativos estándar (contabilidad básica, compras simples y pocos usuarios) y busca salir a producción en pocas semanas con inversión inicial baja, un ERP SaaS bien elegido suele ser el punto de partida más pragmático.',
                        ],
                    ],
                    [
                        'heading' => 'El punto de inflexión hacia un ERP a medida',
                        'paragraphs' => [
                            'A medida que la empresa escala en volumen de transacciones, sucursales o reglas propias de logística, producción o comisiones, las licencias por usuario y los módulos adicionales del SaaS disparan el costo total de propiedad (TCO) a 24-36 meses.',
                        ],
                        'bullets' => [
                            'Ventaja competitiva en el proceso: tu operación tiene reglas que ningún software enlatado cubre sin workarounds.',
                            'Integración profunda: necesitas conectar básculas, apps de repartidores, portales B2B, bancos y facturación SRI en un solo flujo.',
                            'Escalabilidad de usuarios sin penalización: sumar 40 operadores o sucursales no multiplica una renta mensual perpetua.',
                            'Control total de datos y seguridad: tu base de datos y tus reglas de negocio te pertenecen al 100%.',
                        ],
                    ],
                    [
                        'heading' => 'La alternativa híbrida: empezar por el módulo de mayor impacto',
                        'paragraphs' => [
                            'No siempre es necesario reemplazar toda la contabilidad el primer día. Muchas empresas medianas en Ecuador comienzan desarrollando a medida su núcleo operativo (logística, producción, portal de clientes o ventas en campo) integrado vía API con su sistema contable actual, logrando retorno medible en los primeros meses.',
                        ],
                    ],
                ],
            ],
        ];
    }
}
