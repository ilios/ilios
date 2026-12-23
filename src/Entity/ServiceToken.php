<?php

declare(strict_types=1);

namespace App\Entity;

use App\Attributes as IA;
use App\Repository\ServiceTokenRepository;
use DateTime;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Override;
use SortDirection;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Table(name: 'service_token')]
#[ORM\Entity(repositoryClass: ServiceTokenRepository::class)]
class ServiceToken implements ServiceTokenInterface
{
    #[IA\Type('integer')]
    #[IA\OnlyReadable]
    #[ORM\Column(name: 'id', type: 'integer')]
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'IDENTITY')]
    #[Assert\Type(type: 'integer')]
    protected ?int $id;

    #[IA\Type('boolean')]
    #[ORM\Column(name: 'enabled', type: 'boolean', nullable: false)]
    #[Assert\NotNull]
    #[Assert\Type(type: 'boolean')]
    protected bool $enabled;

    #[IA\Type('string')]
    #[ORM\Column(name: 'description', type: 'text', nullable: false)]
    #[Assert\NotBlank]
    #[Assert\Type(type: 'string')]
    #[Assert\Length(min: 1, max: 65000)]
    protected string $description;

    #[IA\Type('dateTime')]
    #[ORM\Column(type: 'datetime')]
    #[Assert\NotBlank]
    protected DateTime $createdAt;

    #[IA\Type('dateTime')]
    #[ORM\Column(type: 'datetime')]
    #[Assert\NotBlank]
    protected DateTime $expiresAt;

    #[IA\Type(IA\Type::ENTITY_COLLECTION)]
    #[ORM\OneToMany(mappedBy: 'serviceToken', targetEntity: AuditLog::class)]
    #[ORM\OrderBy(['id' => SortDirection::Ascending])]
    protected Collection $auditLogs;

    #[IA\Type(IA\Type::ENTITY_COLLECTION)]
    #[ORM\ManyToMany(targetEntity: Alert::class, mappedBy: 'serviceTokenInstigators')]
    #[ORM\OrderBy(['id' => SortDirection::Ascending])]
    protected Collection $alerts;

    public function __construct()
    {
        $this->enabled = true;
        $this->auditLogs = new ArrayCollection();
        $this->alerts = new ArrayCollection();
    }

    #[Override]
    public function setAuditLogs(Collection $auditLogs): void
    {
        $this->auditLogs = new ArrayCollection();

        foreach ($auditLogs as $auditLog) {
            $this->addAuditLog($auditLog);
        }
    }

    #[Override]
    public function addAuditLog(AuditLogInterface $auditLog): void
    {
        if (!$this->auditLogs->contains($auditLog)) {
            $this->auditLogs->add($auditLog);
        }
    }

    #[Override]
    public function removeAuditLog(AuditLogInterface $auditLog): void
    {
        $this->auditLogs->removeElement($auditLog);
    }

    #[Override]
    public function getAuditLogs(): Collection
    {
        return $this->auditLogs;
    }

    #[Override]
    public function setExpiresAt(DateTime $expiresAt): void
    {
        $this->expiresAt = $expiresAt;
    }

    #[Override]
    public function getExpiresAt(): DateTime
    {
        return $this->expiresAt;
    }

    #[Override]
    public function addAlert(AlertInterface $alert): void
    {
        if (!$this->alerts->contains($alert)) {
            $this->alerts->add($alert);
            $alert->addServiceTokenInstigator($this);
        }
    }

    #[Override]
    public function removeAlert(AlertInterface $alert): void
    {
        if ($this->alerts->contains($alert)) {
            $this->alerts->removeElement($alert);
            $alert->removeServiceTokenInstigator($this);
        }
    }

    #[Override]
    public function setAlerts(?Collection $alerts = null): void
    {
        $this->alerts = new ArrayCollection();
        if (is_null($alerts)) {
            return;
        }

        foreach ($alerts as $alert) {
            $this->addAlert($alert);
        }
    }

    #[Override]
    public function getAlerts(): Collection
    {
        return $this->alerts;
    }

    #[Override]
    public function setId(int $id): void
    {
        $this->id = $id;
    }

    #[Override]
    public function getId(): ?int
    {
        return $this->id;
    }

    #[Override]
    public function getCreatedAt(): DateTime
    {
        return $this->createdAt;
    }

    #[Override]
    public function setCreatedAt(DateTime $createdAt): void
    {
        $this->createdAt = $createdAt;
    }

    #[Override]
    public function setDescription(string $description): void
    {
        $this->description = $description;
    }

    #[Override]
    public function getDescription(): string
    {
        return $this->description;
    }

    #[Override]
    public function isEnabled(): bool
    {
        return $this->enabled;
    }

    #[Override]
    public function setEnabled(bool $enabled): void
    {
        $this->enabled = $enabled;
    }
}
