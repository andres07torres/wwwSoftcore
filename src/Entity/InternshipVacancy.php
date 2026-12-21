<?php

namespace App\Entity;

use App\Repository\InternshipVacancyRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: InternshipVacancyRepository::class)]
#[ORM\Table(name: 'internship_vacancy')]
class InternshipVacancy
{
    public const MODALITIES = [
        'Remota / Híbrida' => 'Remota / Híbrida',
        'Remota' => 'Remota',
        'Híbrida' => 'Híbrida',
        'Presencial' => 'Presencial',
    ];

    public const DEFAULT_IES_NOTE = 'Actualmente SoftCorec aún no cuenta con convenio o afiliación formal vigente con Instituciones de Educación Superior (IES). Si necesitas validar horas académicas, consulta previamente con tu institución si aceptan carta de aceptación y certificado directo de la empresa, o postula como práctica extracurricular.';

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 150)]
    #[Assert\NotBlank(message: 'El título de la vacante es obligatorio.')]
    #[Assert\Length(max: 150)]
    private string $title = '';

    #[ORM\Column(length: 100)]
    #[Assert\NotBlank(message: 'El área es obligatoria.')]
    #[Assert\Length(max: 100)]
    private string $area = 'Desarrollo de Software';

    #[ORM\Column(length: 80)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 80)]
    private string $modality = 'Remota / Híbrida';

    #[ORM\Column(length: 120)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 120)]
    private string $schedule = 'Horario flexible compatible con estudios';

    #[ORM\Column(length: 80)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 80)]
    private string $duration = '3 a 6 meses';

    #[ORM\Column]
    private bool $isPaid = false;

    #[ORM\Column]
    private bool $hasIesAffiliation = false;

    #[ORM\Column(type: Types::TEXT)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 800)]
    private string $iesNote = self::DEFAULT_IES_NOTE;

    #[ORM\Column(type: Types::TEXT)]
    #[Assert\NotBlank(message: 'La descripción es obligatoria.')]
    #[Assert\Length(max: 2000)]
    private string $description = '';

    #[ORM\Column(type: Types::TEXT)]
    #[Assert\NotBlank(message: 'Indica al menos un requisito.')]
    #[Assert\Length(max: 2000)]
    private string $requirements = '';

    #[ORM\Column]
    #[Assert\GreaterThanOrEqual(0)]
    private int $sortOrder = 0;

    #[ORM\Column]
    private bool $isActive = true;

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

    public function getTitle(): string
    {
        return $this->title;
    }

    public function setTitle(string $title): static
    {
        $this->title = trim($title);

        return $this;
    }

    public function getArea(): string
    {
        return $this->area;
    }

    public function setArea(string $area): static
    {
        $this->area = trim($area);

        return $this;
    }

    public function getModality(): string
    {
        return $this->modality;
    }

    public function setModality(string $modality): static
    {
        $this->modality = trim($modality);

        return $this;
    }

    public function getSchedule(): string
    {
        return $this->schedule;
    }

    public function setSchedule(string $schedule): static
    {
        $this->schedule = trim($schedule);

        return $this;
    }

    public function getDuration(): string
    {
        return $this->duration;
    }

    public function setDuration(string $duration): static
    {
        $this->duration = trim($duration);

        return $this;
    }

    public function isPaid(): bool
    {
        return $this->isPaid;
    }

    public function setIsPaid(bool $isPaid): static
    {
        $this->isPaid = $isPaid;

        return $this;
    }

    public function hasIesAffiliation(): bool
    {
        return $this->hasIesAffiliation;
    }

    public function setHasIesAffiliation(bool $hasIesAffiliation): static
    {
        $this->hasIesAffiliation = $hasIesAffiliation;

        return $this;
    }

    public function getIesNote(): string
    {
        return $this->iesNote;
    }

    public function setIesNote(string $iesNote): static
    {
        $this->iesNote = trim($iesNote);

        return $this;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function setDescription(string $description): static
    {
        $this->description = trim($description);

        return $this;
    }

    public function getRequirements(): string
    {
        return $this->requirements;
    }

    public function setRequirements(string $requirements): static
    {
        $this->requirements = trim($requirements);

        return $this;
    }

    /**
     * @return list<string>
     */
    public function getRequirementsList(): array
    {
        $lines = preg_split('/\r\n|\r|\n/', $this->requirements) ?: [];
        $items = [];
        foreach ($lines as $line) {
            $clean = trim(ltrim(trim($line), "-•* \t"));
            if ('' !== $clean) {
                $items[] = $clean;
            }
        }

        return $items;
    }

    public function getSortOrder(): int
    {
        return $this->sortOrder;
    }

    public function setSortOrder(int $sortOrder): static
    {
        $this->sortOrder = max(0, $sortOrder);

        return $this;
    }

    public function isActive(): bool
    {
        return $this->isActive;
    }

    public function setIsActive(bool $isActive): static
    {
        $this->isActive = $isActive;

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
