<?php

declare(strict_types=1);

namespace App\Entity;

use App\Attributes as IA;
use App\Repository\MeshConceptRepository;
use DateTime;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Override;
use SortDirection;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Table(name: 'mesh_concept')]
#[ORM\Entity(repositoryClass: MeshConceptRepository::class)]
#[IA\Entity]
class MeshConcept implements MeshConceptInterface
{
    #[ORM\Column(name: 'mesh_concept_uid', type: 'string', length: 12)]
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'NONE')]
    #[IA\Expose]
    #[IA\Type('string')]
    #[Assert\Type(type: 'string')]
    protected ?string $id;

    #[ORM\Column(type: 'string', length: 255)]
    #[IA\Expose]
    #[IA\Type('string')]
    #[Assert\NotBlank]
    #[Assert\Type(type: 'string')]
    #[Assert\Length(min: 1, max: 255)]
    protected string $name;

    #[ORM\Column(name: 'preferred', type: 'boolean')]
    #[IA\Expose]
    #[IA\Type('boolean')]
    #[Assert\NotNull]
    #[Assert\Type(type: 'bool')]
    protected bool $preferred;

    #[ORM\Column(name: 'scope_note', type: 'text', nullable: true)]
    #[IA\Expose]
    #[IA\Type('string')]
    #[Assert\Type(type: 'string')]
    #[Assert\Length(max: 65000)]
    protected ?string $scopeNote = null;

    #[ORM\Column(name: 'casn_1_name', type: 'string', length: 512, nullable: true)]
    #[IA\Expose]
    #[IA\Type('string')]
    #[Assert\Type(type: 'string')]
    #[Assert\Length(max: 512)]
    protected ?string $casn1Name = null;

    #[ORM\ManyToMany(targetEntity: MeshTerm::class, mappedBy: 'concepts')]
    #[ORM\OrderBy(['id' => SortDirection::Ascending])]
    #[IA\Expose]
    #[IA\Type(IA\Type::ENTITY_COLLECTION)]
    protected Collection $terms;

    #[ORM\Column(name: 'created_at', type: 'datetime')]
    #[IA\Expose]
    #[IA\OnlyReadable]
    #[IA\Type('dateTime')]
    protected DateTime $createdAt;

    #[ORM\Column(name: 'updated_at', type: 'datetime')]
    #[IA\Expose]
    #[IA\OnlyReadable]
    #[IA\Type('dateTime')]
    protected DateTime $updatedAt;

    #[ORM\ManyToMany(targetEntity: MeshDescriptor::class, inversedBy: 'concepts')]
    #[ORM\JoinTable(name: 'mesh_descriptor_x_concept')]
    #[ORM\JoinColumn(name: 'mesh_concept_uid', referencedColumnName: 'mesh_concept_uid')]
    #[ORM\InverseJoinColumn(name: 'mesh_descriptor_uid', referencedColumnName: 'mesh_descriptor_uid')]
    #[ORM\OrderBy(['id' => SortDirection::Ascending])]
    #[IA\Expose]
    #[IA\Type(IA\Type::ENTITY_COLLECTION)]
    protected Collection $descriptors;

    public function __construct()
    {
        $this->updatedAt = new DateTime();
        $this->createdAt = new DateTime();
        $this->preferred = false;
        $this->terms = new ArrayCollection();
        $this->descriptors = new ArrayCollection();
    }

    #[Override]
    public function setPreferred(bool $preferred): void
    {
        $this->preferred = $preferred;
    }

    #[Override]
    public function getPreferred(): bool
    {
        return $this->preferred;
    }

    #[Override]
    public function setScopeNote(?string $scopeNote): void
    {
        $this->scopeNote = $scopeNote;
    }

    #[Override]
    public function getScopeNote(): ?string
    {
        return $this->scopeNote;
    }

    #[Override]
    public function setCasn1Name(?string $casn1Name): void
    {
        $this->casn1Name = $casn1Name;
    }

    #[Override]
    public function getCasn1Name(): ?string
    {
        return $this->casn1Name;
    }

    #[Override]
    public function setTerms(Collection $terms): void
    {
        $this->terms = new ArrayCollection();

        foreach ($terms as $term) {
            $this->addTerm($term);
        }
    }

    #[Override]
    public function addTerm(MeshTermInterface $term): void
    {
        if (!$this->terms->contains($term)) {
            $this->terms->add($term);
            $term->addConcept($this);
        }
    }

    #[Override]
    public function removeTerm(MeshTermInterface $term): void
    {
        if ($this->terms->contains($term)) {
            $this->terms->removeElement($term);
            $term->removeConcept($this);
        }
    }

    #[Override]
    public function getTerms(): Collection
    {
        return $this->terms;
    }

    #[Override]
    public function setDescriptors(Collection $descriptors): void
    {
        $this->descriptors = new ArrayCollection();

        foreach ($descriptors as $descriptor) {
            $this->addDescriptor($descriptor);
        }
    }

    #[Override]
    public function addDescriptor(MeshDescriptorInterface $descriptor): void
    {
        if (!$this->descriptors->contains($descriptor)) {
            $this->descriptors->add($descriptor);
        }
    }

    #[Override]
    public function removeDescriptor(MeshDescriptorInterface $descriptor): void
    {
        $this->descriptors->removeElement($descriptor);
    }

    #[Override]
    public function getDescriptors(): Collection
    {
        return $this->descriptors;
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
    public function setId(string $id): void
    {
        $this->id = $id;
    }

    #[Override]
    public function getId(): ?string
    {
        return $this->id;
    }

    #[Override]
    public function setName(string $name): void
    {
        $this->name = $name;
    }

    #[Override]
    public function getName(): string
    {
        return $this->name;
    }

    #[Override]
    public function getUpdatedAt(): DateTime
    {
        return $this->updatedAt;
    }

    #[Override]
    public function setUpdatedAt(DateTime $updatedAt): void
    {
        $this->updatedAt = $updatedAt;
    }

    #[Override]
    public function getClassName(): string
    {
        return __CLASS__;
    }

    public function __toString(): string
    {
        return $this->id ?? '';
    }
}
