<?php

declare(strict_types=1);

namespace App\Entity;

use App\Attributes as IA;
use App\Repository\CourseLearningMaterialRepository;
use DateTime;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Override;
use SortDirection;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Table(name: 'course_learning_material')]
#[ORM\Entity(repositoryClass: CourseLearningMaterialRepository::class)]
#[IA\Entity]
class CourseLearningMaterial implements CourseLearningMaterialInterface
{
    #[ORM\Column(name: 'course_learning_material_id', type: 'integer')]
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'IDENTITY')]
    #[IA\Expose]
    #[IA\Type('integer')]
    #[IA\OnlyReadable]
    #[Assert\Type(type: 'integer')]
    protected ?int $id;

    #[ORM\Column(name: 'notes', type: 'text', nullable: true)]
    #[IA\Expose]
    #[IA\Type('string')]
    #[IA\RemoveMarkup]
    #[Assert\Type(type: 'string')]
    #[Assert\Length(max: 65000)]
    protected ?string $notes = null;

    #[ORM\Column(name: 'required', type: 'boolean')]
    #[IA\Expose]
    #[IA\Type('boolean')]
    #[Assert\NotNull]
    #[Assert\Type(type: 'bool')]
    protected bool $required;

    #[ORM\Column(name: 'notes_are_public', type: 'boolean')]
    #[IA\Expose]
    #[IA\Type('boolean')]
    #[Assert\NotNull]
    #[Assert\Type(type: 'bool')]
    protected bool $publicNotes;

    #[ORM\ManyToOne(targetEntity: Course::class, inversedBy: 'learningMaterials')]
    #[ORM\JoinColumn(name: 'course_id', referencedColumnName: 'course_id', onDelete: 'CASCADE')]
    #[IA\Expose]
    #[IA\Type('entity')]
    #[Assert\NotNull]
    protected CourseInterface $course;

    #[ORM\ManyToOne(targetEntity: LearningMaterial::class, inversedBy: 'courseLearningMaterials')]
    #[ORM\JoinColumn(name: 'learning_material_id', referencedColumnName: 'learning_material_id')]
    #[IA\Expose]
    #[IA\Type('entity')]
    #[Assert\NotNull]
    protected LearningMaterialInterface $learningMaterial;

    #[ORM\ManyToMany(targetEntity: MeshDescriptor::class, inversedBy: 'courseLearningMaterials')]
    #[ORM\JoinTable(name: 'course_learning_material_x_mesh')]
    #[ORM\JoinColumn(
        name: 'course_learning_material_id',
        referencedColumnName: 'course_learning_material_id',
        onDelete: 'CASCADE'
    )]
    #[ORM\InverseJoinColumn(
        name: 'mesh_descriptor_uid',
        referencedColumnName: 'mesh_descriptor_uid',
        onDelete: 'CASCADE'
    )]
    #[ORM\OrderBy(['id' => SortDirection::Ascending])]
    #[IA\Expose]
    #[IA\Type(IA\Type::ENTITY_COLLECTION)]
    protected Collection $meshDescriptors;

    #[ORM\Column(name: 'position', type: 'integer')]
    #[IA\Expose]
    #[IA\Type('integer')]
    #[Assert\NotBlank]
    #[Assert\Type(type: 'integer')]
    protected int $position;

    #[ORM\Column(name: 'start_date', type: 'datetime', nullable: true)]
    #[IA\Expose]
    #[IA\Type('dateTime')]
    protected ?DateTime $startDate = null;

    #[ORM\Column(name: 'end_date', type: 'datetime', nullable: true)]
    #[IA\Expose]
    #[IA\Type('dateTime')]
    protected ?DateTime $endDate = null;

    public function __construct()
    {
        $this->meshDescriptors = new ArrayCollection();
        $this->publicNotes = false;
        $this->required = false;
        $this->position = 0;
    }

    #[Override]
    public function setCourse(CourseInterface $course): void
    {
        $this->course = $course;
    }

    #[Override]
    public function getCourse(): CourseInterface
    {
        return $this->course;
    }

    #[Override]
    public function getIndexableCourses(): array
    {
        return [$this->course];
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
    public function setNotes(?string $notes): void
    {
        $this->notes = $notes;
    }

    #[Override]
    public function getNotes(): ?string
    {
        return $this->notes;
    }

    #[Override]
    public function setRequired(bool $required): void
    {
        $this->required = $required;
    }

    #[Override]
    public function isRequired(): bool
    {
        return $this->required;
    }

    #[Override]
    public function setPublicNotes(bool $publicNotes): void
    {
        $this->publicNotes = $publicNotes;
    }

    #[Override]
    public function hasPublicNotes(): bool
    {
        return $this->publicNotes;
    }

    #[Override]
    public function setLearningMaterial(LearningMaterialInterface $learningMaterial): void
    {
        $this->learningMaterial = $learningMaterial;
    }

    #[Override]
    public function getLearningMaterial(): LearningMaterialInterface
    {
        return $this->learningMaterial;
    }

    #[Override]
    public function setStartDate(?DateTime $startDate = null): void
    {
        $this->startDate = $startDate;
    }

    #[Override]
    public function getStartDate(): ?DateTime
    {
        return $this->startDate;
    }

    #[Override]
    public function setEndDate(?DateTime $endDate = null): void
    {
        $this->endDate = $endDate;
    }

    #[Override]
    public function getEndDate(): ?DateTime
    {
        return $this->endDate;
    }


    #[Override]
    public function setMeshDescriptors(Collection $meshDescriptors): void
    {
        $this->meshDescriptors = new ArrayCollection();

        foreach ($meshDescriptors as $meshDescriptor) {
            $this->addMeshDescriptor($meshDescriptor);
        }
    }

    #[Override]
    public function addMeshDescriptor(MeshDescriptorInterface $meshDescriptor): void
    {
        if (!$this->meshDescriptors->contains($meshDescriptor)) {
            $this->meshDescriptors->add($meshDescriptor);
        }
    }

    #[Override]
    public function removeMeshDescriptor(MeshDescriptorInterface $meshDescriptor): void
    {
        $this->meshDescriptors->removeElement($meshDescriptor);
    }

    #[Override]
    public function getMeshDescriptors(): Collection
    {
        return $this->meshDescriptors;
    }

    #[Override]
    public function setPosition(int $position): void
    {
        $this->position = $position;
    }

    #[Override]
    public function getPosition(): int
    {
        return $this->position;
    }

    #[Override]
    public function __toString(): string
    {
        return isset($this->id) ? (string) $this->id : '';
    }
}
