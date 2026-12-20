<?php

namespace App\Service;

final class BlogArticleCatalog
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
        $supplements = $this->visualSupplements();
        $english = $this->englishTranslations();
        $result = [];

        foreach ($this->indexed() as $slug => $article) {
            $result[$slug] = array_merge($article, $supplements[$slug] ?? [], [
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
            'integrar-facturacion-electronica-sri-ecuador-api' => [
                'slug' => 'integrar-facturacion-electronica-sri-ecuador-api',
                'title' => 'Cómo integrar la facturación electrónica del SRI en Ecuador mediante API sin frenar tu operación',
                'h1Prefix' => 'Cómo integrar la',
                'h1Highlight' => 'facturación electrónica del SRI',
                'h1Suffix' => 'en Ecuador mediante API sin frenar tu operación',
                'seoTitle' => 'Cómo Integrar Facturación Electrónica del SRI por API en Ecuador | SoftCorec',
                'metaDescription' => 'Guía práctica para integrar facturación electrónica del SRI en Ecuador por API: firma XAdES-BES, colas asíncronas, autorización y contingencias sin frenar tu ERP.',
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
                'seoTitle' => 'ERP para Empresas Medianas: ¿A Medida o SaaS en Ecuador? | SoftCorec',
                'metaDescription' => 'Comparativa de ERP para empresas medianas en Ecuador: costos a 3 años, flexibilidad operativa, integraciones con el SRI y propiedad de datos entre ERP a medida y SaaS.',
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
            'seguridad-owasp-apis-empresariales-ecuador' => [
                'slug' => 'seguridad-owasp-apis-empresariales-ecuador',
                'title' => 'Seguridad OWASP para APIs empresariales: cómo blindar tus integraciones B2B y datos críticos',
                'h1Prefix' => 'Seguridad OWASP para',
                'h1Highlight' => 'APIs empresariales',
                'h1Suffix' => 'e integraciones B2B de misión crítica',
                'seoTitle' => 'Seguridad OWASP para APIs Empresariales en Ecuador | SoftCorec',
                'metaDescription' => 'Controles prácticos de seguridad OWASP API Top 10 para proteger portales B2B, webhooks financieros y microservicios: OAuth2, rate limiting, validación estricta y auditoría.',
                'category' => 'Seguridad & Hardening',
                'publishedAt' => '2026-12-06',
                'updatedAt' => '2026-12-08',
                'readingMinutes' => 7,
                'author' => 'Equipo de Seguridad & Arquitectura SoftCorec',
                'excerpt' => 'Guía práctica para mitigar las vulnerabilidades más frecuentes del OWASP API Security Top 10 antes de exponer servicios de tu ERP, banca o portal de clientes a internet.',
                'tags' => ['OWASP', 'Ciberseguridad', 'APIs B2B', 'OAuth2', 'Hardening'],
                'relatedServiceSlug' => 'consultoria-auditoria-ti',
                'sections' => [
                    [
                        'heading' => 'Por qué las APIs son hoy el principal vector de ataque corporativo',
                        'paragraphs' => [
                            'Al conectar aplicaciones móviles, portales de autoservicio y socios comerciales mediante APIs REST, muchas organizaciones confían únicamente en HTTPS y un token estático. Sin controles de autorización a nivel de objeto (BOLA) ni límites de consumo, una sola fuga de credenciales puede exponer registros financieros completos.',
                        ],
                    ],
                    [
                        'heading' => 'Controles esenciales que aplicamos por diseño',
                        'paragraphs' => [
                            'En SoftCorec integramos controles verificables en cada endpoint antes de pasar a producción:',
                        ],
                        'bullets' => [
                            'Autorización granular por recurso (Voters / políticas por tenant) para impedir acceso horizontal entre clientes o sucursales.',
                            'Autenticación robusta con OAuth2 / JWT de vida corta, rotación de tokens y firmas HMAC en webhooks entrantes.',
                            'Rate limiting inteligente en Cloudflare y a nivel de aplicación para frenar ataques de fuerza bruta y scraping.',
                            'Validación estricta de esquemas de entrada, serialización controlada y bitácora inmutable de auditoría.',
                        ],
                    ],
                    [
                        'heading' => 'Auditoría continua sin frenar los despliegues',
                        'paragraphs' => [
                            'Incorporar análisis estático (SAST), revisión automatizada de dependencias y pruebas de seguridad en el pipeline CI/CD permite detectar regresiones en minutos y mantener cumplimiento frente a auditorías bancarias o corporativas.',
                        ],
                    ],
                ],
            ],
            'app-movil-empresarial-offline-first-ventas-campo' => [
                'slug' => 'app-movil-empresarial-offline-first-ventas-campo',
                'title' => 'Apps móviles offline-first para fuerza de ventas y logística en campo sin pérdida de datos',
                'h1Prefix' => 'Apps móviles',
                'h1Highlight' => 'offline-first',
                'h1Suffix' => 'para ventas en campo y operaciones logísticas',
                'seoTitle' => 'Apps Móviles Offline-First para Ventas y Logística | SoftCorec',
                'metaDescription' => 'Cómo diseñar aplicaciones móviles empresariales capaces de tomar pedidos, registrar entregas y sincronizar con tu ERP incluso en zonas sin cobertura de internet.',
                'category' => 'Desarrollo Móvil',
                'publishedAt' => '2026-12-09',
                'updatedAt' => '2026-12-10',
                'readingMinutes' => 6,
                'author' => 'Equipo Mobile & UX SoftCorec',
                'excerpt' => 'Aprende cómo estructurar sincronización local, resolución de conflictos y colas idempotentes para que tus vendedores y transportistas operen sin interrupciones.',
                'tags' => ['Apps Móviles', 'Offline-First', 'Logística', 'Kotlin', 'Sincronización'],
                'relatedServiceSlug' => 'desarrollo-web-y-movil',
                'sections' => [
                    [
                        'heading' => 'El costo oculto de depender de señal 4G constante en ruta',
                        'paragraphs' => [
                            'En sectores de distribución, agroindustria y entregas urbanas en Ecuador, vendedores y choferes pierden conectividad con frecuencia en bodegas, carreteras o zonas rurales. Si la app depende de peticiones síncronas al servidor, se duplican pedidos, se pierden comprobantes de entrega y el equipo termina regresando al papel.',
                        ],
                    ],
                    [
                        'heading' => 'Pilares técnicos de una arquitectura offline-first confiable',
                        'paragraphs' => [
                            'Una aplicación empresarial diseñada para operar sin conexión requiere decisiones claras desde el modelo de datos:',
                        ],
                        'bullets' => [
                            'Base de datos local cifrada en el dispositivo (SQLite / Room) como fuente inmediata de lectura y escritura.',
                            'Identificadores UUID generados en cliente y llaves de idempotencia en la API para evitar pedidos duplicados al reconectar.',
                            'Sincronización incremental en segundo plano con compresión de catálogos, listas de precios y saldos de cartera.',
                            'Estrategia explícita de resolución de conflictos de inventario con alertas claras para despacho y supervisión.',
                        ],
                    ],
                    [
                        'heading' => 'Impacto directo en productividad y trazabilidad',
                        'paragraphs' => [
                            'Con sincronización resiliente y geolocalización controlada, gerencia comercial obtiene visibilidad en tiempo real apenas el dispositivo recupera señal, reduciendo errores de facturación y tiempos de cierre diario.',
                        ],
                    ],
                ],
            ],
            'optimizar-postgresql-alto-volumen-transacciones-erp' => [
                'slug' => 'optimizar-postgresql-alto-volumen-transacciones-erp',
                'title' => 'Cómo optimizar PostgreSQL para alto volumen de transacciones en ERPs y sistemas financieros',
                'h1Prefix' => 'Cómo optimizar',
                'h1Highlight' => 'PostgreSQL',
                'h1Suffix' => 'para alto volumen de transacciones en ERPs',
                'seoTitle' => 'Optimizar PostgreSQL para ERPs y Alto Volumen | SoftCorec',
                'metaDescription' => 'Buenas prácticas reales para acelerar PostgreSQL en sistemas críticos: índices compuestos, particionamiento, connection pooling, caché Redis y observabilidad de consultas.',
                'category' => 'Bases de Datos',
                'publishedAt' => '2026-12-11',
                'updatedAt' => '2026-12-12',
                'readingMinutes' => 8,
                'author' => 'Equipo de Datos & Backend SoftCorec',
                'excerpt' => 'Claves prácticas para eliminar lentitud en cierres contables, reportes gerenciales e inventarios masivos sin sobredimensionar innecesariamente tu servidor cloud.',
                'tags' => ['PostgreSQL', 'Rendimiento', 'Redis', 'ERPs', 'Bases de Datos'],
                'relatedServiceSlug' => 'desarrollo-software-a-medida',
                'sections' => [
                    [
                        'heading' => 'Escalar hardware no resuelve consultas mal diseñadas',
                        'paragraphs' => [
                            'Cuando un ERP o plataforma financiera supera millones de movimientos de kardex y asientos contables, subir el tamaño del servidor en la nube solo compra unas semanas de alivio. El verdadero cuello de botella suele estar en consultas N+1, índices ausentes y bloqueos por transacciones demasiado largas.',
                        ],
                    ],
                    [
                        'heading' => 'Acciones de alto impacto en producción',
                        'paragraphs' => [
                            'Antes de invertir en servidores más costosos, aplicamos un diagnóstico basado en métricas reales de PostgreSQL:',
                        ],
                        'bullets' => [
                            'Auditoría con pg_stat_statements y EXPLAIN (ANALYZE, BUFFERS) para detectar los 10 queries que consumen el 80% de CPU y disco.',
                            'Diseño de índices compuestos y parciales alineados a los filtros reales de fecha, sucursal y estado.',
                            'Particionamiento de tablas históricas de auditoría y movimientos, más réplicas de lectura para reportes pesados.',
                            'Connection pooling (PgBouncer) y capa de caché con Redis para catálogos y paneles ejecutivos frecuentes.',
                        ],
                    ],
                    [
                        'heading' => 'Resultados medibles en velocidad y costos cloud',
                        'paragraphs' => [
                            'En proyectos de modernización hemos reducido tiempos de reportes críticos de decenas de segundos a milisegundos, estabilizando los cierres de mes y recortando el gasto mensual en infraestructura gestionada.',
                        ],
                    ],
                ],
            ],
            'arquitectura-microservicios-vs-monolito-modular' => [
                'slug' => 'arquitectura-microservicios-vs-monolito-modular',
                'title' => 'Monolito modular vs. microservicios: qué arquitectura conviene a tu empresa según su etapa',
                'h1Prefix' => 'Monolito modular vs.',
                'h1Highlight' => 'microservicios',
                'h1Suffix' => 'según la etapa de crecimiento de tu empresa',
                'seoTitle' => 'Monolito Modular vs Microservicios: Guía para CTOs | SoftCorec',
                'metaDescription' => 'Análisis pragmático de costos, velocidad de entrega y complejidad operativa entre un monolito modular y microservicios distribuidos.',
                'category' => 'Arquitectura de Software',
                'publishedAt' => '2026-12-12',
                'updatedAt' => '2026-12-12',
                'readingMinutes' => 7,
                'author' => 'Equipo de Arquitectura SoftCorec',
                'excerpt' => 'Adoptar microservicios antes de tiempo suele multiplicar costos de infraestructura y frenar entregas. Te mostramos cuándo elegir un monolito modular bien diseñado.',
                'tags' => ['Arquitectura', 'Monolito Modular', 'Microservicios', 'DDD', 'Escalabilidad'],
                'relatedServiceSlug' => 'desarrollo-software-a-medida',
                'sections' => [
                    [
                        'heading' => 'El mito de que todo sistema moderno debe nacer con microservicios',
                        'paragraphs' => [
                            'Muchas organizaciones dividen un producto nuevo en 12 microservicios con un equipo de 3 o 4 ingenieros. El resultado casi siempre es el mismo: latencia de red, transacciones distribuidas difíciles de depurar y semanas perdidas configurando infraestructura antes de entregar valor al negocio.',
                        ],
                    ],
                    [
                        'heading' => 'Ventajas de comenzar con un monolito modular',
                        'paragraphs' => [
                            'Un monolito modular bien delimitado por contextos de negocio ofrece orden arquitectónico sin pagar la sobrecarga operativa prematura:',
                        ],
                        'bullets' => [
                            'Despliegues simples, pruebas de integración rápidas y transacciones ACID directas en base de datos.',
                            'Fronteras claras por módulo (Facturación, Inventario, Clientes, Seguridad) listas para extraerse como servicio independiente solo cuando el tráfico lo justifique.',
                            'Menor costo mensual de nube y menor curva de incorporación para nuevos desarrolladores.',
                        ],
                    ],
                    [
                        'heading' => 'Cuándo sí tiene sentido extraer microservicios',
                        'paragraphs' => [
                            'Recomendamos separar un módulo en servicio autónomo cuando tiene requisitos radicalmente distintos de escalado (por ejemplo, procesamiento masivo de comprobantes, analítica en tiempo real o colas de mensajería) o cuando múltiples equipos independientes necesitan desplegar con ciclos propios.',
                        ],
                    ],
                ],
            ],
            'automatizar-despliegues-cicd-sin-caidas-produccion' => [
                'slug' => 'automatizar-despliegues-cicd-sin-caidas-produccion',
                'title' => 'CI/CD sin caídas en producción: cómo automatizar pruebas y despliegues con Blue/Green y Docker',
                'h1Prefix' => 'CI/CD sin caídas en',
                'h1Highlight' => 'producción',
                'h1Suffix' => 'con pruebas automatizadas, Docker y Blue/Green',
                'seoTitle' => 'CI/CD para Empresas: Despliegues Sin Caídas con Docker | SoftCorec',
                'metaDescription' => 'Guía de CI/CD para empresas: pasa de despliegues manuales por FTP/SSH a pipelines automatizados con pruebas, Docker, Blue/Green y rollback inmediato.',
                'category' => 'Cloud & DevOps',
                'publishedAt' => '2026-12-12',
                'updatedAt' => '2026-12-12',
                'readingMinutes' => 6,
                'author' => 'Equipo Cloud & DevOps SoftCorec',
                'excerpt' => 'Elimina los despliegues manuales de madrugada y el miedo a publicar cambios. Conoce cómo estructurar un pipeline CI/CD confiable con rollback en segundos.',
                'tags' => ['CI/CD', 'Docker', 'DevOps', 'Zero-Downtime', 'Automatización'],
                'relatedServiceSlug' => 'arquitectura-cloud-devops',
                'sections' => [
                    [
                        'heading' => 'El riesgo real de desplegar manualmente por SSH o FTP',
                        'paragraphs' => [
                            'Subir archivos a mano al servidor de producción provoca diferencias entre entornos, cachés corruptas y ventanas de mantenimiento innecesarias. Además, cuando algo falla, revertir el cambio suele tomar más tiempo que el despliegue original.',
                        ],
                    ],
                    [
                        'heading' => 'Anatomía de un pipeline CI/CD empresarial',
                        'paragraphs' => [
                            'Un flujo moderno valida cada cambio antes de llegar a los usuarios finales:',
                        ],
                        'bullets' => [
                            'Verificación automática en cada Pull Request: linters, análisis estático y suite de pruebas unitarias y funcionales.',
                            'Construcción de imagen Docker inmutable y versionada (el mismo artefacto se prueba en staging y sube a producción).',
                            'Migraciones de base de datos compatibles hacia atrás (expand-and-contract) para evitar bloqueos durante el cambio.',
                            'Conmutación Blue/Green o Rolling Update con health checks y rollback instantáneo ante cualquier anomalía.',
                        ],
                    ],
                ],
            ],
            'integracion-pasarelas-pago-ecuador-web-movil' => [
                'slug' => 'integracion-pasarelas-pago-ecuador-web-movil',
                'title' => 'Integración de pasarelas de pago y conciliación automática en plataformas web y móviles en Ecuador',
                'h1Prefix' => 'Integración de',
                'h1Highlight' => 'pasarelas de pago',
                'h1Suffix' => 'y conciliación automática en Ecuador',
                'seoTitle' => 'Pasarelas de Pago en Ecuador: Integración Web y Móvil | SoftCorec',
                'metaDescription' => 'Guía técnica sobre pasarelas de pago en Ecuador: cobros con tarjeta, webhooks seguros, idempotencia y conciliación automática para e-commerce, apps y ERPs.',
                'category' => 'Integraciones & Ecuador',
                'publishedAt' => '2026-12-12',
                'updatedAt' => '2026-12-12',
                'readingMinutes' => 7,
                'author' => 'Equipo de Arquitectura SoftCorec',
                'excerpt' => 'Evita cobros duplicados, pedidos pagados sin confirmar y descuadres contables al integrar pagos en línea con tu ERP y facturación electrónica.',
                'tags' => ['Pagos Online', 'Ecuador', 'Webhooks', 'E-commerce', 'Fintech'],
                'relatedServiceSlug' => 'desarrollo-web-y-movil',
                'sections' => [
                    [
                        'heading' => 'Por qué nunca debes confirmar un pago solo desde el navegador del cliente',
                        'paragraphs' => [
                            'Si el usuario cierra la pestaña o pierde señal justo después de autorizar su tarjeta, la redirección de retorno nunca llega a tu servidor. Confiar solo en el frontend genera pagos cobrados en el banco que aparecen como pendientes en tu sistema.',
                        ],
                    ],
                    [
                        'heading' => 'Arquitectura segura para cobros y conciliación',
                        'paragraphs' => [
                            'Implementamos integraciones de pago resilientes basadas en eventos verificados de servidor a servidor:',
                        ],
                        'bullets' => [
                            'Procesamiento vía webhooks firmados criptográficamente con verificación de estado directo contra la API de la pasarela.',
                            'Registro de intentos de pago con llaves de idempotencia y máquina de estados auditable (pendiente, autorizado, reversado, conciliado).',
                            'Disparo automático de factura electrónica SRI y asiento contable en cuanto el cobro queda confirmado.',
                            'Reportes diarios de conciliación automática para detectar diferencias antes del cierre mensual.',
                        ],
                    ],
                ],
            ],
            'auditoria-deuda-tecnica-software-empresarial' => [
                'slug' => 'auditoria-deuda-tecnica-software-empresarial',
                'title' => 'Auditoría de deuda técnica: cómo diagnosticar un sistema lento o inestable antes de reescribirlo',
                'h1Prefix' => 'Auditoría de',
                'h1Highlight' => 'deuda técnica',
                'h1Suffix' => 'antes de decidir una reescritura total',
                'seoTitle' => 'Auditoría de Deuda Técnica en Software Empresarial | SoftCorec',
                'metaDescription' => 'Cómo evaluar código legado, cuellos de botella y riesgos de seguridad para decidir con datos si conviene refactorizar o reconstruir tu plataforma.',
                'category' => 'Consultoría & Auditoría',
                'publishedAt' => '2026-12-12',
                'updatedAt' => '2026-12-12',
                'readingMinutes' => 6,
                'author' => 'Equipo de Consultoría SoftCorec',
                'excerpt' => 'Reescribir un sistema desde cero no siempre es la mejor inversión. Descubre qué evaluamos en una auditoría técnica para recuperar velocidad y estabilidad en semanas.',
                'tags' => ['Auditoría TI', 'Deuda Técnica', 'Refactorización', 'CTO', 'Calidad'],
                'relatedServiceSlug' => 'consultoria-auditoria-ti',
                'sections' => [
                    [
                        'heading' => 'Síntomas de deuda técnica que frenan al negocio',
                        'paragraphs' => [
                            'Cuando cada nueva funcionalidad tarda tres veces más de lo previsto y corregir un error rompe dos módulos distintos, el problema rara vez es falta de esfuerzo del equipo: suele ser deuda arquitectónica acumulada sin pruebas automatizadas.',
                        ],
                    ],
                    [
                        'heading' => 'Qué entrega una auditoría técnica accionable',
                        'paragraphs' => [
                            'En lugar de reportes teóricos extensos, entregamos una hoja de ruta priorizada por impacto en el negocio:',
                        ],
                        'bullets' => [
                            'Mapa de riesgos críticos de seguridad, dependencias obsoletas y puntos únicos de fallo en infraestructura.',
                            'Análisis de rendimiento en backend, base de datos y tiempos de carga frontend (Core Web Vitals).',
                            'Plan de remediación en fases (quick wins de 30 días + evolución estructural a 90 días) sin detener la operación.',
                        ],
                    ],
                ],
            ],
            'observabilidad-monitoreo-24-7-sistemas-criticos' => [
                'slug' => 'observabilidad-monitoreo-24-7-sistemas-criticos',
                'title' => 'Observabilidad 24/7 en sistemas críticos: logs, métricas y alertas antes de que el cliente reporte fallos',
                'h1Prefix' => 'Observabilidad 24/7 en',
                'h1Highlight' => 'sistemas críticos',
                'h1Suffix' => 'para detectar fallos antes que tus clientes',
                'seoTitle' => 'Observabilidad y Monitoreo 24/7 en Sistemas Críticos | SoftCorec',
                'metaDescription' => 'Cómo implementar logs estructurados, métricas de latencia, trazas distribuidas y alertas inteligentes para garantizar SLA superior al 99.9%.',
                'category' => 'Cloud & DevOps',
                'publishedAt' => '2026-12-12',
                'updatedAt' => '2026-12-12',
                'readingMinutes' => 6,
                'author' => 'Equipo Cloud & DevOps SoftCorec',
                'excerpt' => 'Enterarse de una caída cuando llama un cliente es demasiado tarde. Aprende cómo instrumentar tus aplicaciones para diagnosticar incidentes en minutos.',
                'tags' => ['Observabilidad', 'Monitoreo', 'SRE', 'Logs', 'Uptime'],
                'relatedServiceSlug' => 'arquitectura-cloud-devops',
                'sections' => [
                    [
                        'heading' => 'Diferencia entre monitorear servidores y tener observabilidad real',
                        'paragraphs' => [
                            'Un servidor puede mostrar CPU al 20% mientras tus clientes no pueden emitir facturas ni completar pagos por un error silencioso en una cola o en una API externa. La observabilidad conecta métricas de infraestructura con indicadores reales del negocio.',
                        ],
                    ],
                    [
                        'heading' => 'Los 3 pilares que implementamos en producción',
                        'paragraphs' => [
                            'Para sostener niveles de disponibilidad superiores al 99.9%, instrumentamos cada aplicación con:',
                        ],
                        'bullets' => [
                            'Logs estructurados en JSON con identificador de correlación por petición para rastrear cualquier error en segundos.',
                            'Métricas de latencia (p95/p99), tasa de errores HTTP, colas pendientes y salud de base de datos.',
                            'Alertas accionables hacia Slack/correo/WhatsApp configuradas con umbrales inteligentes para evitar fatiga de notificaciones.',
                        ],
                    ],
                ],
            ],
            'portal-clientes-b2b-autoservicio-reducir-carga-operativa' => [
                'slug' => 'portal-clientes-b2b-autoservicio-reducir-carga-operativa',
                'title' => 'Portales B2B de autoservicio: cómo reducir hasta 60% la carga operativa en pedidos, cartera y facturas',
                'h1Prefix' => 'Portales B2B de',
                'h1Highlight' => 'autoservicio',
                'h1Suffix' => 'para automatizar pedidos, cartera y facturación',
                'seoTitle' => 'Portal B2B de Autoservicio y API para Empresas | SoftCorec',
                'metaDescription' => 'Cómo un portal B2B de autoservicio conectado por API a tu ERP reduce llamadas repetitivas, automatiza pedidos y acelera la cobranza empresarial.',
                'category' => 'Transformación Digital',
                'publishedAt' => '2026-12-12',
                'updatedAt' => '2026-12-12',
                'readingMinutes' => 7,
                'author' => 'Equipo de Producto & UX SoftCorec',
                'excerpt' => 'Permite que tus clientes mayoristas consulten stock, realicen pedidos recurrentes, descarguen facturas SRI y revisen su estado de cuenta 24/7 sin depender de atención manual.',
                'tags' => ['Portal B2B', 'Autoservicio', 'ERP', 'Productividad', 'Web'],
                'relatedServiceSlug' => 'desarrollo-web-y-movil',
                'sections' => [
                    [
                        'heading' => 'El cuello de botella de gestionar clientes mayoristas por WhatsApp y hojas de cálculo',
                        'paragraphs' => [
                            'Muchas distribuidoras y fabricantes dedican gran parte del día de su equipo comercial a reenviar facturas en PDF, confirmar precios personalizados y digitar manualmente pedidos recibidos por mensajes o correos. Eso limita el crecimiento y genera errores costosos en despacho.',
                        ],
                    ],
                    [
                        'heading' => 'Funcionalidades clave de un portal B2B de alto retorno',
                        'paragraphs' => [
                            'Un portal conectado vía API a tu ERP transforma la experiencia del cliente corporativo desde el primer mes:',
                        ],
                        'bullets' => [
                            'Catálogo con listas de precios negociadas por cliente, descuentos por volumen y disponibilidad de stock en tiempo real.',
                            'Repetición rápida de pedidos frecuentes con validación automática de cupo de crédito y aprobaciones.',
                            'Descarga inmediata de facturas autorizadas (XML y RIDE PDF), retenciones y estado de cartera vencida.',
                            'Control de roles por empresa cliente (comprador, aprobador y contador) con trazabilidad completa.',
                        ],
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    private function visualSupplements(): array
    {
        return [
            'integrar-facturacion-electronica-sri-ecuador-api' => [
                'keyMetrics' => [
                    ['value' => '0 seg', 'label' => 'Bloqueo en caja o punto de venta'],
                    ['value' => '99.95%', 'label' => 'Autorización automática con reintentos'],
                    ['value' => '< 180 ms', 'label' => 'Respuesta de API interna de emisión'],
                ],
                'diagram' => [
                    'label' => 'architecture: sri-async-pipeline.flow',
                    'badge' => 'SOAP + Queue',
                    'caption' => 'Figura 1. Flujo desacoplado de emisión, firma XAdES-BES y autorización asíncrona con el SRI Ecuador.',
                    'nodes' => [
                        ['step' => '01', 'title' => 'POS / ERP', 'tech' => 'JSON REST API', 'detail' => 'Envía comprobante y recibe ACK inmediato'],
                        ['step' => '02', 'title' => 'XML + Firma', 'tech' => 'XAdES-BES (.p12)', 'detail' => 'Clave 49 dígitos y firma cifrada en bóveda'],
                        ['step' => '03', 'title' => 'Cola & Worker', 'tech' => 'Messenger + Redis', 'detail' => 'Envío a Recepción/Autorización con backoff'],
                        ['step' => '04', 'title' => 'RIDE & Entrega', 'tech' => 'PDF + XML + Mail', 'detail' => 'Almacena autorizado y notifica al cliente'],
                    ],
                ],
                'matrix' => [
                    'caption' => 'Figura 2. Comparativa operativa entre integración síncrona tradicional y arquitectura asíncrona SoftCorec.',
                    'columns' => ['Dimensión', 'Integración Síncrona', 'Arquitectura Asíncrona SoftCorec'],
                    'rows' => [
                        ['Latencia del SRI', 'Congela la caja o falla la venta', 'La venta cierra en < 180 ms y se encola'],
                        ['Manejo de reintentos', 'Manual por contabilidad', 'Automático con backoff exponencial'],
                        ['Trazabilidad', 'Logs dispersos sin estado', 'Máquina de estados auditable por clave de acceso'],
                        ['Certificado .p12', 'Archivo suelto en servidor', 'Cifrado en bóveda con alerta de vencimiento'],
                    ],
                ],
                'architectureNote' => 'Recomendación práctica: valida siempre el RUC/cédula, secuenciales por establecimiento y punto de emisión antes de encolar, y registra cada respuesta XML del SRI para auditorías tributarias.',
            ],
            'cuando-migrar-sistema-legado-docker-cloud' => [
                'keyMetrics' => [
                    ['value' => '0 min', 'label' => 'Caída en migración progresiva'],
                    ['value' => '-45%', 'label' => 'Reducción en tiempos de despliegue'],
                    ['value' => '99.98%', 'label' => 'Disponibilidad en infraestructura Cloud'],
                ],
                'diagram' => [
                    'label' => 'migration: legacy-to-cloud.flow',
                    'badge' => 'Docker + IaC',
                    'caption' => 'Figura 1. Ruta incremental de modernización desde servidor físico o VPS manual hacia contenedores Cloud.',
                    'nodes' => [
                        ['step' => '01', 'title' => 'Auditoría', 'tech' => 'Dependencias + BD', 'detail' => 'Inventario de versiones, cronjobs y archivos'],
                        ['step' => '02', 'title' => 'Contenerización', 'tech' => 'Docker + Compose', 'detail' => 'Imagen reproducible y variables en .env'],
                        ['step' => '03', 'title' => 'Staging Cloud', 'tech' => 'AWS + CI/CD', 'detail' => 'Pruebas de carga, backups y DNS paralelo'],
                        ['step' => '04', 'title' => 'Cutover', 'tech' => 'Cloudflare + SSL', 'detail' => 'Cambio de tráfico sin detener la operación'],
                    ],
                ],
                'matrix' => [
                    'caption' => 'Figura 2. Impacto antes y después de contenerizar un sistema legado.',
                    'columns' => ['Indicador', 'Servidor Tradicional', 'Cloud + Docker'],
                    'rows' => [
                        ['Recuperación ante fallos', 'Horas o días reinstalando', 'Minutos desde imagen inmutable y snapshot'],
                        ['Despliegues', 'Manuales fuera de horario', 'Automatizados con rollback en 1 clic'],
                        ['Escalabilidad', 'Limitada al hardware físico', 'Vertical y horizontal según demanda real'],
                        ['Backups verificados', 'Sin pruebas periódicas', 'Automatizados con pruebas de restauración'],
                    ],
                ],
                'architectureNote' => 'Antes de mover datos a producción, desacopla sesiones y archivos subidos hacia almacenamiento objeto (S3/R2) y Redis para que los contenedores sean completamente sin estado (stateless).',
            ],
            'erp-a-medida-vs-erp-saas-empresas-ecuador' => [
                'keyMetrics' => [
                    ['value' => '24–36 m', 'label' => 'Horizonte clave de retorno (TCO)'],
                    ['value' => '100%', 'label' => 'Propiedad de código y base de datos'],
                    ['value' => '0', 'label' => 'Penalización por sumar usuarios'],
                ],
                'diagram' => [
                    'label' => 'strategy: erp-hybrid-roadmap.flow',
                    'badge' => 'Decisión CTO',
                    'caption' => 'Figura 1. Estrategia híbrida recomendada para migrar del ERP genérico a un núcleo operativo a medida.',
                    'nodes' => [
                        ['step' => '01', 'title' => 'Diagnóstico TCO', 'tech' => 'Costos a 3 años', 'detail' => 'Licencias, usuarios y cuellos de botella'],
                        ['step' => '02', 'title' => 'Núcleo Crítico', 'tech' => 'Módulo a Medida', 'detail' => 'Logística, producción o ventas en campo'],
                        ['step' => '03', 'title' => 'Puente API', 'tech' => 'REST + SRI', 'detail' => 'Sincroniza asientos con contabilidad actual'],
                        ['step' => '04', 'title' => 'Escalado Total', 'tech' => 'ERP Unificado', 'detail' => 'Control integral sin licencias por asiento'],
                    ],
                ],
                'matrix' => [
                    'caption' => 'Figura 2. Matriz de decisión financiera y operativa entre ERP SaaS y ERP a medida.',
                    'columns' => ['Criterio', 'ERP SaaS Estándar', 'ERP a Medida SoftCorec'],
                    'rows' => [
                        ['Costo al crecer en usuarios', 'Escala linealmente cada mes', 'Sin licencias por usuario adicional'],
                        ['Reglas propias de negocio', 'Restringido a plantillas', 'Modelado exacto a tu operación'],
                        ['Integración SRI y bancos', 'Conectores limitados o costosos', 'Nativa por API con trazabilidad completa'],
                        ['Propiedad intelectual', 'Dependencia del proveedor', '100% propiedad de tu empresa'],
                    ],
                ],
                'architectureNote' => 'Evalúa siempre el costo total a 36 meses sumando licencias, horas perdidas en hojas de Excel paralelas y personalizaciones cobradas por terceros.',
            ],
            'seguridad-owasp-apis-empresariales-ecuador' => [
                'keyMetrics' => [
                    ['value' => 'Top 10', 'label' => 'Cobertura OWASP API Security'],
                    ['value' => '100%', 'label' => 'Endpoints con autorización por recurso'],
                    ['value' => '24/7', 'label' => 'Protección perimetral WAF + Rate Limit'],
                ],
                'diagram' => [
                    'label' => 'security: defense-in-depth-api.flow',
                    'badge' => 'OWASP Hardening',
                    'caption' => 'Figura 1. Capas de defensa en profundidad para blindar APIs B2B y endpoints financieros.',
                    'nodes' => [
                        ['step' => '01', 'title' => 'Edge WAF', 'tech' => 'Cloudflare + TLS', 'detail' => 'Rate limit, filtro de bots y mTLS opcional'],
                        ['step' => '02', 'title' => 'Identidad', 'tech' => 'OAuth2 / JWT', 'detail' => 'Tokens cortos, rotación y firmas HMAC'],
                        ['step' => '03', 'title' => 'Autorización', 'tech' => 'Voters / RBAC', 'detail' => 'Validación estricta por tenant y objeto'],
                        ['step' => '04', 'title' => 'Auditoría', 'tech' => 'Logs + SAST', 'detail' => 'Bitácora inmutable y escaneo en CI/CD'],
                    ],
                ],
                'matrix' => [
                    'caption' => 'Figura 2. Controles obligatorios frente a las amenazas más frecuentes en APIs empresariales.',
                    'columns' => ['Riesgo OWASP', 'Impacto Típico', 'Mitigación Aplicada'],
                    'rows' => [
                        ['BOLA (API1)', 'Un cliente lee datos de otro', 'Voters por propietario y aislamiento por tenant'],
                        ['Consumo sin límite (API4)', 'Caída del servicio por abuso', 'Rate limiting por IP, token y endpoint'],
                        ['Asignación masiva (API3)', 'Alteración de roles o precios', 'DTOs tipados y listas blancas de campos'],
                        ['Webhooks sin firma', 'Inyección de pagos falsos', 'Verificación HMAC-SHA256 + idempotencia'],
                    ],
                ],
                'architectureNote' => 'Nunca confíes en los IDs enviados desde el frontend sin comprobar en el backend que el recurso pertenece explícitamente a la organización autenticada.',
            ],
            'app-movil-empresarial-offline-first-ventas-campo' => [
                'keyMetrics' => [
                    ['value' => '100%', 'label' => 'Operación continua sin señal 4G'],
                    ['value' => '0%', 'label' => 'Pedidos duplicados al reconectar'],
                    ['value' => '-70%', 'label' => 'Tiempo de cierre diario en ruta'],
                ],
                'diagram' => [
                    'label' => 'mobile: offline-sync-engine.flow',
                    'badge' => 'Offline-First',
                    'caption' => 'Figura 1. Ciclo de captura local cifrada y sincronización idempotente con el ERP central.',
                    'nodes' => [
                        ['step' => '01', 'title' => 'Captura Local', 'tech' => 'SQLite / Room', 'detail' => 'Pedido y foto de entrega con UUID local'],
                        ['step' => '02', 'title' => 'Cola Outbox', 'tech' => 'WorkManager', 'detail' => 'Detecta red y reintenta en segundo plano'],
                        ['step' => '03', 'title' => 'API Idempotente', 'tech' => 'Idempotency-Key', 'detail' => 'Evita duplicados y valida stock/crédito'],
                        ['step' => '04', 'title' => 'ERP & Delta', 'tech' => 'Sync Incremental', 'detail' => 'Actualiza precios y saldos en el teléfono'],
                    ],
                ],
                'matrix' => [
                    'caption' => 'Figura 2. Comportamiento en campo frente a pérdida de cobertura móvil.',
                    'columns' => ['Escenario en Ruta', 'App Tradicional Online', 'Arquitectura Offline-First'],
                    'rows' => [
                        ['Sin señal en bodega/carretera', 'Pantalla congelada o error de red', 'Opera normal con base local cifrada'],
                        ['Reintento del vendedor', 'Genera 2 o 3 pedidos duplicados', 'Llave UUID garantiza registro único'],
                        ['Actualización de catálogo', 'Descarga todo en cada pantalla', 'Sincronización delta comprimida'],
                        ['Cierre de jornada', 'Digitación manual en oficina', 'Conciliación automática al reconectar'],
                    ],
                ],
                'architectureNote' => 'Diseña siempre una pantalla visible de "Pendientes por sincronizar" para dar tranquilidad al vendedor y permitir diagnósticos rápidos en soporte.',
            ],
            'optimizar-postgresql-alto-volumen-transacciones-erp' => [
                'keyMetrics' => [
                    ['value' => '10x–40x', 'label' => 'Aceleración típica en reportes críticos'],
                    ['value' => '< 50 ms', 'label' => 'Tiempo objetivo en consultas transaccionales'],
                    ['value' => '-35%', 'label' => 'Reducción en costo de instancia RDS/Cloud'],
                ],
                'diagram' => [
                    'label' => 'database: postgres-tuning-stack.flow',
                    'badge' => 'PostgreSQL + Redis',
                    'caption' => 'Figura 1. Arquitectura de lectura/escritura optimizada para ERPs de alto volumen.',
                    'nodes' => [
                        ['step' => '01', 'title' => 'App / API', 'tech' => 'Doctrine / SQL', 'detail' => 'Consultas sin N+1 y paginación por cursor'],
                        ['step' => '02', 'title' => 'Caché & Pool', 'tech' => 'Redis + PgBouncer', 'detail' => 'Absorbe catálogos y multiplexa conexiones'],
                        ['step' => '03', 'title' => 'Primario OLTP', 'tech' => 'Índices + Particiones', 'detail' => 'Escrituras rápidas con índices compuestos'],
                        ['step' => '04', 'title' => 'Réplica BI', 'tech' => 'Read Replica', 'detail' => 'Reportes gerenciales sin bloquear cajas'],
                    ],
                ],
                'matrix' => [
                    'caption' => 'Figura 2. Palancas de optimización ordenadas por relación impacto/esfuerzo.',
                    'columns' => ['Técnica', 'Problema que Resuelve', 'Impacto Esperado'],
                    'rows' => [
                        ['pg_stat_statements', 'Falta de visibilidad de queries lentos', 'Identifica el top 10 de cuellos de botella'],
                        ['Índices compuestos/parciales', 'Seq Scans sobre millones de filas', 'Baja consultas de segundos a milisegundos'],
                        ['PgBouncer', 'Agotamiento de conexiones concurrentes', 'Estabilidad bajo picos de facturación'],
                        ['Particionamiento por fecha', 'Tablas históricas masivas e ingobernables', 'Mantenimiento ágil y vacuum predecible'],
                    ],
                ],
                'architectureNote' => 'Nunca agregues índices a ciegas: cada índice innecesario penaliza los INSERT/UPDATE. Valida siempre con EXPLAIN (ANALYZE, BUFFERS) sobre un volumen representativo.',
            ],
            'arquitectura-microservicios-vs-monolito-modular' => [
                'keyMetrics' => [
                    ['value' => '2x–3x', 'label' => 'Mayor velocidad de entrega inicial'],
                    ['value' => '-50%', 'label' => 'Menor complejidad operativa en Cloud'],
                    ['value' => '100%', 'label' => 'Preparado para extraer servicios luego'],
                ],
                'diagram' => [
                    'label' => 'architecture: modular-monolith-evolution.flow',
                    'badge' => 'DDD + Clean',
                    'caption' => 'Figura 1. Evolución saludable: fronteras modulares claras primero, extracción selectiva después.',
                    'nodes' => [
                        ['step' => '01', 'title' => 'Dominios', 'tech' => 'Bounded Contexts', 'detail' => 'Ventas, Inventario, Facturación desacoplados'],
                        ['step' => '02', 'title' => 'Contratos', 'tech' => 'Interfaces + Eventos', 'detail' => 'Comunicación interna sin acoplar tablas'],
                        ['step' => '03', 'title' => 'Monolito Modular', 'tech' => '1 Deploy / ACID', 'detail' => 'Alta velocidad de entrega y pruebas simples'],
                        ['step' => '04', 'title' => 'Extracción Selectiva', 'tech' => 'Workers / Services', 'detail' => 'Solo los módulos de alta carga se separan'],
                    ],
                ],
                'matrix' => [
                    'caption' => 'Figura 2. Comparativa práctica según tamaño de equipo y madurez del producto.',
                    'columns' => ['Dimensión', 'Monolito Modular', 'Microservicios'],
                    'rows' => [
                        ['Equipo de 2 a 12 ingenieros', 'Óptimo: máxima productividad', 'Sobrecarga alta en DevOps y coordinación'],
                        ['Transacciones ACID', 'Nativas en una sola BD', 'Requiere Sagas y consistencia eventual'],
                        ['Costos de infraestructura', 'Bajos y predecibles', 'Mayores (múltiples nodos, mesh, trazas)'],
                        ['Escalado independiente', 'Escala el bloque o workers', 'Granular por servicio crítico'],
                    ],
                ],
                'architectureNote' => 'Si no puedes mantener límites claros entre módulos dentro de un solo repositorio, dividirlo en microservicios solo convertirá un monolito desordenado en un monolito distribuido mucho más caro.',
            ],
            'automatizar-despliegues-cicd-sin-caidas-produccion' => [
                'keyMetrics' => [
                    ['value' => '0 seg', 'label' => 'Ventana de mantenimiento al publicar'],
                    ['value' => '< 60 seg', 'label' => 'Tiempo de rollback verificado'],
                    ['value' => '100%', 'label' => 'Despliegues validados con tests automáticos'],
                ],
                'diagram' => [
                    'label' => 'devops: zero-downtime-cicd.flow',
                    'badge' => 'Blue/Green',
                    'caption' => 'Figura 1. Pipeline CI/CD automatizado con validación previa, imagen inmutable y conmutación sin caídas.',
                    'nodes' => [
                        ['step' => '01', 'title' => 'Pull Request', 'tech' => 'Lint + PHPUnit', 'detail' => 'Pruebas automáticas y revisión de código'],
                        ['step' => '02', 'title' => 'Build Inmutable', 'tech' => 'Docker + Vite', 'detail' => 'Artefacto versionado y firmado en registry'],
                        ['step' => '03', 'title' => 'Migración Segura', 'tech' => 'Expand & Contract', 'detail' => 'Esquema compatible con versión anterior'],
                        ['step' => '04', 'title' => 'Switch Tráfico', 'tech' => 'Health Check', 'detail' => 'Tráfico pasa al nuevo contenedor sin corte'],
                    ],
                ],
                'matrix' => [
                    'caption' => 'Figura 2. Diferencia entre despliegues manuales y pipelines CI/CD profesionales.',
                    'columns' => ['Etapa', 'Despliegue Manual (SSH/FTP)', 'Pipeline CI/CD SoftCorec'],
                    'rows' => [
                        ['Frecuencia de publicación', 'Quincenal o mensual con temor', 'Diaria o por sprint sin fricción'],
                        ['Errores humanos', 'Frecuentes (archivos olvidados)', 'Eliminados mediante build reproducible'],
                        ['Rollback ante fallo', 'Lento e improvisado', 'Automático a la imagen anterior'],
                        ['Auditoría de cambios', 'Sin trazabilidad clara', 'Cada release ligado a commit y PR'],
                    ],
                ],
                'architectureNote' => 'Aplica siempre migraciones de base de datos compatibles hacia atrás antes de conmutar el tráfico, evitando renombrar o borrar columnas en el mismo despliegue.',
            ],
            'integracion-pasarelas-pago-ecuador-web-movil' => [
                'keyMetrics' => [
                    ['value' => '0%', 'label' => 'Cobros perdidos por cierre de navegador'],
                    ['value' => '100%', 'label' => 'Trazabilidad orden ↔ pago ↔ factura SRI'],
                    ['value' => '< 2 seg', 'label' => 'Conciliación automática vía webhook'],
                ],
                'diagram' => [
                    'label' => 'fintech: payment-webhook-flow.diagram',
                    'badge' => 'Webhooks + HMAC',
                    'caption' => 'Figura 1. Flujo seguro servidor-a-servidor para confirmación de cobros y emisión automática de factura.',
                    'nodes' => [
                        ['step' => '01', 'title' => 'Checkout', 'tech' => 'Orden Pendiente', 'detail' => 'Genera intención de pago con ID único'],
                        ['step' => '02', 'title' => 'Pasarela', 'tech' => '3DS + Token', 'detail' => 'Autoriza tarjeta sin tocar datos sensibles'],
                        ['step' => '03', 'title' => 'Webhook API', 'tech' => 'Firma HMAC', 'detail' => 'Valida estado real y marca orden pagada'],
                        ['step' => '04', 'title' => 'ERP + SRI', 'tech' => 'Factura + Asiento', 'detail' => 'Emite comprobante y concilia tesorería'],
                    ],
                ],
                'matrix' => [
                    'caption' => 'Figura 2. Controles financieros clave en integraciones de pago en línea.',
                    'columns' => ['Control', 'Sin Implementarlo', 'Con Arquitectura SoftCorec'],
                    'rows' => [
                        ['Confirmación por Webhook', 'Pagos cobrados sin pedido activo', 'Confirmación garantizada servidor a servidor'],
                        ['Idempotencia', 'Doble cobro o doble factura', 'Transacción única por llave de intento'],
                        ['Verificación de firma', 'Riesgo de suplantación de estado', 'Validación criptográfica + consulta API'],
                        ['Conciliación diaria', 'Cruce manual en Excel', 'Reporte automático contra liquidación bancaria'],
                    ],
                ],
                'architectureNote' => 'Mantén tu servidor fuera del alcance PCI-DSS usando campos tokenizados/hosted de la pasarela y almacena únicamente el token de referencia y últimos 4 dígitos.',
            ],
            'auditoria-deuda-tecnica-software-empresarial' => [
                'keyMetrics' => [
                    ['value' => '2 sem', 'label' => 'Duración típica del diagnóstico técnico'],
                    ['value' => '30 / 90 d', 'label' => 'Plan priorizado de quick wins y evolución'],
                    ['value' => '-60%', 'label' => 'Incidentes recurrentes tras remediación'],
                ],
                'diagram' => [
                    'label' => 'consulting: technical-audit-process.flow',
                    'badge' => 'Auditoría TI',
                    'caption' => 'Figura 1. Metodología de auditoría técnica para decidir con datos entre refactorizar o reconstruir.',
                    'nodes' => [
                        ['step' => '01', 'title' => 'Inspección', 'tech' => 'Código + BD + Cloud', 'detail' => 'Análisis estático, queries y seguridad'],
                        ['step' => '02', 'title' => 'Matriz Riesgo', 'tech' => 'Impacto × Esfuerzo', 'detail' => 'Clasifica bloqueadores críticos vs cosméticos'],
                        ['step' => '03', 'title' => 'Quick Wins', 'tech' => 'Primeros 30 días', 'detail' => 'Índices, caché, backups y parches críticos'],
                        ['step' => '04', 'title' => 'Hoja de Ruta', 'tech' => 'Plan 90 días', 'detail' => 'Refactor modular sin detener ventas'],
                    ],
                ],
                'matrix' => [
                    'caption' => 'Figura 2. Matriz de decisión: cuándo refactorizar vs. cuándo reconstruir.',
                    'columns' => ['Escenario Detectado', 'Decisión Recomendada', 'Justificación Técnica'],
                    'rows' => [
                        ['BD sana pero código lento', 'Refactorización incremental', 'Menor riesgo y retorno rápido en semanas'],
                        ['Framework obsoleto sin parches', 'Modernización por módulos', 'Patrón Strangler Fig sin congelar negocio'],
                        ['Modelo de datos inviable', 'Reconstrucción controlada', 'Evita invertir sobre bases rotas'],
                        ['Falta de pruebas y CI/CD', 'Blindaje inmediato', 'Detiene regresiones antes de tocar el core'],
                    ],
                ],
                'architectureNote' => 'Una auditoría útil traduce cada hallazgo técnico a impacto en negocio (riesgo legal, caídas, costo mensual y tiempo perdido del equipo) para facilitar la decisión ejecutiva.',
            ],
            'observabilidad-monitoreo-24-7-sistemas-criticos' => [
                'keyMetrics' => [
                    ['value' => '< 5 min', 'label' => 'Detección temprana de anomalías (MTTD)'],
                    ['value' => '99.95%', 'label' => 'Objetivo de disponibilidad operativa'],
                    ['value' => '3 pilares', 'label' => 'Logs, métricas y trazas correlacionadas'],
                ],
                'diagram' => [
                    'label' => 'sre: observability-pipeline.flow',
                    'badge' => 'SRE 24/7',
                    'caption' => 'Figura 1. Flujo de telemetría unificada desde la aplicación hasta alertas accionables.',
                    'nodes' => [
                        ['step' => '01', 'title' => 'Instrumentación', 'tech' => 'JSON Logs + TraceID', 'detail' => 'Cada petición lleva identificador único'],
                        ['step' => '02', 'title' => 'Recolección', 'tech' => 'Métricas + Health', 'detail' => 'Latencia p95, errores 5xx, colas y BD'],
                        ['step' => '03', 'title' => 'Dashboards', 'tech' => 'SLA & Negocio', 'detail' => 'Visibilidad en tiempo real por módulo'],
                        ['step' => '04', 'title' => 'Alertas SRE', 'tech' => 'Umbrales Inteligentes', 'detail' => 'Notifica al equipo antes del impacto masivo'],
                    ],
                ],
                'matrix' => [
                    'caption' => 'Figura 2. Indicadores mínimos que monitoreamos en toda aplicación productiva.',
                    'columns' => ['Señal (Golden Signal)', 'Qué Mide', 'Umbral de Alerta Típico'],
                    'rows' => [
                        ['Latencia (p95)', 'Tiempo real que espera el usuario', 'Aumento > 2x sobre línea base'],
                        ['Tasa de errores', 'Respuestas 5xx y fallos en colas', '> 1% sostenido durante 5 minutos'],
                        ['Tráfico', 'Peticiones por minuto y caídas bruscas', 'Caída inesperada a cero en horario hábil'],
                        ['Saturación', 'CPU, RAM, disco y conexiones BD', '> 80% sostenido o disco < 15% libre'],
                    ],
                ],
                'architectureNote' => 'Configura alertas sobre síntomas que afectan al usuario (errores, latencia, colas detenidas) y no solo sobre métricas de CPU, así evitas ruido y reaccionas a tiempo.',
            ],
            'portal-clientes-b2b-autoservicio-reducir-carga-operativa' => [
                'keyMetrics' => [
                    ['value' => '-60%', 'label' => 'Consultas manuales por WhatsApp y correo'],
                    ['value' => '24/7', 'label' => 'Toma de pedidos y descarga de facturas SRI'],
                    ['value' => '-85%', 'label' => 'Errores de digitación en pedidos mayoristas'],
                ],
                'diagram' => [
                    'label' => 'b2b: self-service-portal.flow',
                    'badge' => 'Portal B2B + ERP',
                    'caption' => 'Figura 1. Integración en tiempo real entre el portal de clientes mayoristas y el ERP corporativo.',
                    'nodes' => [
                        ['step' => '01', 'title' => 'Acceso B2B', 'tech' => 'Roles por Cliente', 'detail' => 'Comprador, aprobador y contador con permisos'],
                        ['step' => '02', 'title' => 'Catálogo Vivo', 'tech' => 'Precios + Stock', 'detail' => 'Tarifas negociadas y cupo de crédito real'],
                        ['step' => '03', 'title' => 'Pedido Directo', 'tech' => 'API → ERP', 'detail' => 'Ingresa sin redigitación a despacho'],
                        ['step' => '04', 'title' => 'Cartera & SRI', 'tech' => 'XML + RIDE PDF', 'detail' => 'Descarga facturas y estados de cuenta 24/7'],
                    ],
                ],
                'matrix' => [
                    'caption' => 'Figura 2. Transformación del flujo comercial mayorista al habilitar autoservicio B2B.',
                    'columns' => ['Proceso Comercial', 'Gestión Manual Actual', 'Portal B2B SoftCorec'],
                    'rows' => [
                        ['Toma de pedidos', 'Mensajes por chat y redigitación', 'Pedido en línea validado contra stock'],
                        ['Envío de facturas y retenciones', 'Solicitud constante a cartera', 'Descarga inmediata XML/PDF 24/7'],
                        ['Consulta de cupo y saldos', 'Llamadas al asesor comercial', 'Estado de cuenta actualizado en tiempo real'],
                        ['Recompra recurrente', 'Armar lista desde cero cada semana', 'Reordenar último pedido en 2 clics'],
                    ],
                ],
                'architectureNote' => 'Empieza habilitando el portal con tus 20 clientes mayoristas más recurrentes: validarás adopción real en las primeras 2 semanas y liberarás horas clave de tu equipo comercial.',
            ],
        ];
    }

    /**
     * @return array<string, array<string, string>>
     */
    private function englishTranslations(): array
    {
        return [
            'integrar-facturacion-electronica-sri-ecuador-api' => [
                'category' => 'Integrations & Ecuador',
                'title' => 'How to integrate Ecuador SRI e-invoicing via API without slowing down operations',
                'h1Prefix' => 'How to integrate',
                'h1Highlight' => 'Ecuador SRI e-invoicing',
                'h1Suffix' => 'via API without slowing down operations',
                'excerpt' => 'Learn how to design a resilient integration with SRI SOAP services (Reception & Authorization), preventing POS or ERP freezes when SRI latency spikes.',
                'author' => 'SoftCorec Architecture Team',
            ],
            'cuando-migrar-sistema-legado-docker-cloud' => [
                'category' => 'Cloud & DevOps',
                'title' => 'When to migrate a legacy system to Docker and Cloud (without halting your business)',
                'h1Prefix' => 'When to migrate a legacy system to',
                'h1Highlight' => 'Docker and Cloud',
                'h1Suffix' => '(without halting your business)',
                'excerpt' => 'Discover the 5 technical and financial signs that it is time to modernize your infrastructure and how to execute a progressive, zero-risk migration.',
                'author' => 'SoftCorec Cloud & DevOps Team',
            ],
            'erp-a-medida-vs-erp-saas-empresas-ecuador' => [
                'category' => 'IT Strategy',
                'title' => 'Custom ERP vs. SaaS ERP: how to choose the best option for your growing company',
                'h1Prefix' => 'Custom ERP vs. SaaS ERP:',
                'h1Highlight' => 'how to choose the best option',
                'h1Suffix' => 'for your growing company',
                'excerpt' => 'We analyze with financial and technical rigor when to adopt a standard SaaS ERP and at what point a custom ERP delivers higher ROI.',
                'author' => 'SoftCorec Consulting Team',
            ],
            'seguridad-owasp-apis-empresariales-ecuador' => [
                'category' => 'Security & Hardening',
                'title' => 'OWASP security for enterprise APIs: how to harden B2B integrations and critical data',
                'h1Prefix' => 'OWASP security for',
                'h1Highlight' => 'enterprise APIs',
                'h1Suffix' => 'and mission-critical B2B integrations',
                'excerpt' => 'Practical guide to mitigating the most common OWASP API Security Top 10 vulnerabilities before exposing your ERP, banking, or client portal endpoints.',
                'author' => 'SoftCorec Security & Architecture Team',
            ],
            'app-movil-empresarial-offline-first-ventas-campo' => [
                'category' => 'Mobile Development',
                'title' => 'Offline-first mobile apps for field sales and logistics without data loss',
                'h1Prefix' => 'Offline-first',
                'h1Highlight' => 'mobile apps',
                'h1Suffix' => 'for field sales and logistics operations',
                'excerpt' => 'Learn how to structure local sync, conflict resolution, and idempotent queues so sales reps and drivers operate uninterrupted without signal.',
                'author' => 'SoftCorec Mobile & UX Team',
            ],
            'optimizar-postgresql-alto-volumen-transacciones-erp' => [
                'category' => 'Databases',
                'title' => 'How to optimize PostgreSQL for high-volume transactions in ERPs and financial systems',
                'h1Prefix' => 'How to optimize',
                'h1Highlight' => 'PostgreSQL',
                'h1Suffix' => 'for high-volume transactions in ERPs',
                'excerpt' => 'Practical keys to eliminating slow month-end closings, executive reports, and heavy inventory queries without oversizing your cloud database.',
                'author' => 'SoftCorec Data & Backend Team',
            ],
            'arquitectura-microservicios-vs-monolito-modular' => [
                'category' => 'Software Architecture',
                'title' => 'Modular monolith vs. microservices: which architecture fits your company stage',
                'h1Prefix' => 'Modular monolith vs.',
                'h1Highlight' => 'microservices',
                'h1Suffix' => 'based on your company growth stage',
                'excerpt' => 'Adopting microservices too early multiplies cloud costs and slows delivery. Learn when a well-structured modular monolith is the smarter choice.',
                'author' => 'SoftCorec Architecture Team',
            ],
            'automatizar-despliegues-cicd-sin-caidas-produccion' => [
                'category' => 'Cloud & DevOps',
                'title' => 'Zero-downtime CI/CD in production: automating tests and releases with Blue/Green & Docker',
                'h1Prefix' => 'Zero-downtime CI/CD in',
                'h1Highlight' => 'production',
                'h1Suffix' => 'with automated tests, Docker, and Blue/Green',
                'excerpt' => 'Eliminate late-night manual deploys and release anxiety. Learn how to build a reliable CI/CD pipeline with instant rollbacks.',
                'author' => 'SoftCorec Cloud & DevOps Team',
            ],
            'integracion-pasarelas-pago-ecuador-web-movil' => [
                'category' => 'Integrations & Ecuador',
                'title' => 'Payment gateway integration and automated reconciliation for web & mobile platforms in Ecuador',
                'h1Prefix' => 'Integration of',
                'h1Highlight' => 'payment gateways',
                'h1Suffix' => 'and automated reconciliation in Ecuador',
                'excerpt' => 'Avoid duplicate charges, unconfirmed paid orders, and accounting mismatches when connecting online payments with your ERP and e-invoicing.',
                'author' => 'SoftCorec Architecture Team',
            ],
            'auditoria-deuda-tecnica-software-empresarial' => [
                'category' => 'Consulting & Audit',
                'title' => 'Technical debt audit: how to diagnose a slow or unstable system before rewriting it',
                'h1Prefix' => 'Technical debt',
                'h1Highlight' => 'audit',
                'h1Suffix' => 'before committing to a full rewrite',
                'excerpt' => 'Rewriting from scratch is not always the best investment. Discover what we evaluate in a technical audit to restore speed and stability in weeks.',
                'author' => 'SoftCorec Consulting Team',
            ],
            'observabilidad-monitoreo-24-7-sistemas-criticos' => [
                'category' => 'Cloud & DevOps',
                'title' => '24/7 observability for critical systems: logs, metrics, and alerts before clients notice issues',
                'h1Prefix' => '24/7 observability for',
                'h1Highlight' => 'critical systems',
                'h1Suffix' => 'to catch failures before your customers do',
                'excerpt' => 'Finding out about an outage from a customer call is too late. Learn how to instrument your apps to diagnose incidents in minutes.',
                'author' => 'SoftCorec Cloud & DevOps Team',
            ],
            'portal-clientes-b2b-autoservicio-reducir-carga-operativa' => [
                'category' => 'Digital Transformation',
                'title' => 'B2B self-service portals: how to cut operational workload by up to 60% in orders and billing',
                'h1Prefix' => 'B2B self-service',
                'h1Highlight' => 'portals',
                'h1Suffix' => 'to automate orders, receivables, and invoicing',
                'excerpt' => 'Let wholesale clients check stock, place recurring orders, download SRI invoices, and review account balances 24/7 without manual intervention.',
                'author' => 'SoftCorec Product & UX Team',
            ],
        ];
    }
}
