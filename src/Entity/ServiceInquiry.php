<?php

namespace App\Entity;

use App\Repository\ServiceInquiryRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: ServiceInquiryRepository::class)]
#[ORM\Table(name: 'service_inquiry')]
#[ORM\Index(name: 'idx_service_inquiry_service', columns: ['service'])]
#[ORM\Index(name: 'idx_service_inquiry_status', columns: ['status'])]
class ServiceInquiry
{
    public const SERVICES = [
        'software' => 'Software a Medida & APIs',
        'cloud' => 'Cloud Architecture & DevOps',
        'web-mobile' => 'Aplicaciones Web & Móviles',
        'consultoria-it' => 'Consultoría & Auditoría IT',
        'databases' => 'Bases de Datos & Rendimiento',
        'seguridad' => 'Ciberseguridad & Hardening',
        'pasantias' => 'Pasantías',
        'otro' => 'Otro requerimiento',
    ];

    public const STATUSES = [
        'nuevo' => 'Nuevo',
        'en_revision' => 'En revisión',
        'contactado' => 'Contactado',
        'archivado' => 'Archivado',
    ];

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 150)]
    #[Assert\NotBlank(message: 'Por favor ingresa tu nombre completo.')]
    #[Assert\Length(max: 150, maxMessage: 'El nombre no puede superar los {{ limit }} caracteres.')]
    private string $name = '';

    #[ORM\Column(length: 180)]
    #[Assert\NotBlank(message: 'Por favor ingresa tu correo electrónico.')]
    #[Assert\Email(message: 'Por favor ingresa un correo electrónico válido.')]
    #[Assert\Length(max: 180, maxMessage: 'El correo no puede superar los {{ limit }} caracteres.')]
    private string $email = '';

    #[ORM\Column(length: 180, nullable: true)]
    #[Assert\Length(max: 180, maxMessage: 'Este campo no puede superar los {{ limit }} caracteres.')]
    private ?string $company = null;

    #[ORM\Column(length: 50)]
    #[Assert\NotBlank(message: 'Por favor selecciona un servicio de interés.')]
    #[Assert\Choice(
        choices: ['software', 'cloud', 'web-mobile', 'consultoria-it', 'databases', 'seguridad', 'pasantias', 'otro'],
        message: 'El servicio seleccionado no es válido.'
    )]
    private string $service = '';

    #[ORM\Column(length: 255, nullable: true)]
    #[Assert\Url(message: 'Ingresa una URL válida para tu GitHub, portafolio o CV (incluye https://).', requireTld: true)]
    #[Assert\Length(max: 255, maxMessage: 'La URL no puede superar los {{ limit }} caracteres.')]
    private ?string $portfolioUrl = null;

    #[ORM\Column(length: 150, nullable: true)]
    #[Assert\When(
        expression: 'this.isInternship()',
        constraints: [
            new Assert\NotBlank(message: 'Por favor indica tu disponibilidad y modalidad para la pasantía.'),
        ]
    )]
    #[Assert\Length(max: 150, maxMessage: 'La disponibilidad no puede superar los {{ limit }} caracteres.')]
    private ?string $availability = null;

    #[ORM\Column(type: Types::TEXT)]
    #[Assert\NotBlank(message: 'Por favor cuéntanos sobre tu perfil o proyecto.')]
    #[Assert\Length(max: 5000, maxMessage: 'El mensaje no puede superar los {{ limit }} caracteres.')]
    private string $message = '';

    #[ORM\Column(length: 30)]
    #[Assert\Choice(
        choices: ['nuevo', 'en_revision', 'contactado', 'archivado'],
        message: 'El estado seleccionado no es válido.'
    )]
    private string $status = 'nuevo';

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    #[Assert\Length(max: 2000)]
    private ?string $adminNotes = null;

    #[ORM\Column]
    private \DateTimeImmutable $createdAt;

    #[ORM\Column]
    private \DateTimeImmutable $updatedAt;

    public function __construct()
    {
        $now = new \DateTimeImmutable();
        $this->createdAt = $now;
        $this->updatedAt = $now;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;

        return $this;
    }

    public function getCompany(): ?string
    {
        return $this->company;
    }

    public function setCompany(?string $company): static
    {
        $this->company = $company;

        return $this;
    }

    public function getService(): string
    {
        return $this->service;
    }

    public function setService(string $service): static
    {
        $this->service = $service;

        return $this;
    }

    public function getServiceLabel(): string
    {
        return self::SERVICES[$this->service] ?? $this->service;
    }

    public function isInternship(): bool
    {
        return 'pasantias' === $this->service;
    }

    public function getPortfolioUrl(): ?string
    {
        return $this->portfolioUrl;
    }

    public function setPortfolioUrl(?string $portfolioUrl): static
    {
        $this->portfolioUrl = $portfolioUrl;

        return $this;
    }

    public function getAvailability(): ?string
    {
        return $this->availability;
    }

    public function setAvailability(?string $availability): static
    {
        $this->availability = $availability;

        return $this;
    }

    public function getMessage(): string
    {
        return $this->message;
    }

    public function setMessage(string $message): static
    {
        $this->message = $message;

        return $this;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function setStatus(string $status): static
    {
        $this->status = $status;

        return $this;
    }

    public function getStatusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function getAdminNotes(): ?string
    {
        return $this->adminNotes;
    }

    public function setAdminNotes(?string $adminNotes): static
    {
        $this->adminNotes = $adminNotes;

        return $this;
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getUpdatedAt(): \DateTimeImmutable
    {
        return $this->updatedAt;
    }

    public function touch(): static
    {
        $this->updatedAt = new \DateTimeImmutable();

        return $this;
    }
}
