<?php

declare(strict_types=1);

namespace App\Entity;

use App\Attributes as IA;
use App\Repository\AamcResourceTypeRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Override;
use SortDirection;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: AamcResourceTypeRepository::class)]
#[ORM\Table(name: 'aamc_resource_type')]
#[IA\Entity]
class AamcResourceType implements AamcResourceTypeInterface
{
    #[ORM\Column(name: 'resource_type_id', type: 'string', length: 21)]
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'NONE')]
    #[IA\Expose]
    #[IA\Type('string')]
    #[Assert\NotBlank]
    #[Assert\Type(type: 'string')]
    #[Assert\Length(min: 1, max: 21)]
    protected ?string $id;

    #[ORM\Column(type: 'string', length: 200)]
    #[IA\Expose]
    #[IA\Type('string')]
    #[Assert\NotBlank]
    #[Assert\Type(type: 'string')]
    #[Assert\Length(min: 1, max: 200)]
    protected string $title;

    #[ORM\Column(name: 'description', type: 'text')]
    #[IA\Expose]
    #[IA\Type('string')]
    #[Assert\NotBlank]
    #[Assert\Type(type: 'string')]
    #[Assert\Length(min: 1, max: 65000)]
    protected string $description;

    #[ORM\ManyToMany(targetEntity: Term::class, mappedBy: 'aamcResourceTypes')]
    #[ORM\OrderBy(['id' => SortDirection::Ascending])]
    #[IA\Expose]
    #[IA\Type(IA\Type::ENTITY_COLLECTION)]
    protected Collection $terms;

    public function __construct()
    {
        $this->terms = new ArrayCollection();
    }

    #[Override]
    public function addTerm(TermInterface $term): void
    {
        if (!$this->terms->contains($term)) {
            $this->terms->add($term);
            $term->addAamcResourceType($this);
        }
    }

    #[Override]
    public function removeTerm(TermInterface $term): void
    {
        if ($this->terms->contains($term)) {
            $this->terms->removeElement($term);
            $term->removeAamcResourceType($this);
        }
    }
    #[Override]
    public function setTerms(?Collection $terms = null): void
    {
        $this->terms = new ArrayCollection();
        if (is_null($terms)) {
            return;
        }

        foreach ($terms as $term) {
            $this->addTerm($term);
        }
    }

    #[Override]
    public function getTerms(): Collection
    {
        return $this->terms;
    }

    public function __toString(): string
    {
        return $this->id ?? '';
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
    public function setTitle(string $title): void
    {
        $this->title = $title;
    }

    #[Override]
    public function getTitle(): string
    {
        return $this->title;
    }
}
