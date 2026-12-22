<?php

declare(strict_types=1);

namespace App\Entity;

use App\Attributes as IA;
use App\Repository\MeshQualifierRepository;
use DateTime;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Override;
use SortDirection;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Table(name: 'mesh_qualifier')]
#[ORM\Entity(repositoryClass: MeshQualifierRepository::class)]
#[IA\Entity]
class MeshQualifier implements MeshQualifierInterface
{
    #[ORM\Column(name: 'mesh_qualifier_uid', type: 'string', length: 12)]
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'NONE')]
    #[IA\Expose]
    #[IA\Type('string')]
    #[Assert\Type(type: 'string')]
    protected ?string $id;

    #[ORM\Column(type: 'string', length: 60)]
    #[IA\Expose]
    #[IA\Type('string')]
    #[Assert\NotBlank]
    #[Assert\Type(type: 'string')]
    #[Assert\Length(min: 1, max: 60)]
    protected string $name;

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

    #[ORM\ManyToMany(targetEntity: MeshDescriptor::class, inversedBy: 'qualifiers')]
    #[ORM\JoinTable(name: 'mesh_descriptor_x_qualifier')]
    #[ORM\JoinColumn(name: 'mesh_qualifier_uid', referencedColumnName: 'mesh_qualifier_uid')]
    #[ORM\InverseJoinColumn(name: 'mesh_descriptor_uid', referencedColumnName: 'mesh_descriptor_uid')]
    #[ORM\OrderBy(['id' => SortDirection::Ascending])]
    #[IA\Expose]
    #[IA\Type(IA\Type::ENTITY_COLLECTION)]
    protected Collection $descriptors;

    public function __construct()
    {
        $this->createdAt = new DateTime();
        $this->updatedAt = new DateTime();
        $this->descriptors = new ArrayCollection();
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
