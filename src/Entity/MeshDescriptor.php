<?php

declare(strict_types=1);

namespace App\Entity;

use App\Attributes as IA;
use App\Repository\MeshDescriptorRepository;
use DateTime;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Override;
use SortDirection;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Table(name: 'mesh_descriptor')]
#[ORM\Entity(repositoryClass: MeshDescriptorRepository::class)]
#[IA\Entity]
class MeshDescriptor implements MeshDescriptorInterface
{
    #[ORM\Column(name: 'mesh_descriptor_uid', type: 'string', length: 12)]
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'NONE')]
    #[IA\Expose]
    #[IA\Type('string')]
    #[Assert\Type(type: 'string')]
    #[Assert\Length(max: 12)]
    protected ?string $id;

    #[ORM\Column(type: 'string', length: 192)]
    #[IA\Expose]
    #[IA\Type('string')]
    #[Assert\NotBlank]
    #[Assert\Type(type: 'string')]
    #[Assert\Length(min: 1, max: 192)]
    protected string $name;

    #[ORM\Column(name: 'annotation', type: 'text', nullable: true)]
    #[IA\Expose]
    #[IA\Type('string')]
    #[Assert\Type(type: 'string')]
    #[Assert\Length(max: 65000)]
    protected ?string $annotation = null;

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

    #[ORM\Column(name: 'deleted', type: 'boolean')]
    #[IA\Expose]
    #[IA\Type('boolean')]
    protected bool $deleted;

    #[ORM\ManyToMany(targetEntity: Course::class, mappedBy: 'meshDescriptors')]
    #[ORM\OrderBy(['id' => SortDirection::Ascending])]
    #[IA\Expose]
    #[IA\Type(IA\Type::ENTITY_COLLECTION)]
    protected Collection $courses;

    #[ORM\ManyToMany(targetEntity: Session::class, mappedBy: 'meshDescriptors')]
    #[ORM\OrderBy(['id' => SortDirection::Ascending])]
    #[IA\Expose]
    #[IA\Type(IA\Type::ENTITY_COLLECTION)]
    protected Collection $sessions;

    #[ORM\ManyToMany(targetEntity: MeshConcept::class, mappedBy: 'descriptors')]
    #[ORM\OrderBy(['id' => SortDirection::Ascending])]
    #[IA\Expose]
    #[IA\Type(IA\Type::ENTITY_COLLECTION)]
    protected Collection $concepts;

    #[ORM\ManyToMany(targetEntity: MeshQualifier::class, mappedBy: 'descriptors')]
    #[ORM\OrderBy(['id' => SortDirection::Ascending])]
    #[IA\Expose]
    #[IA\Type(IA\Type::ENTITY_COLLECTION)]
    protected Collection $qualifiers;

    #[ORM\OneToMany(mappedBy: 'descriptor', targetEntity: MeshTree::class)]
    #[ORM\OrderBy(['id' => SortDirection::Ascending])]
    #[IA\Expose]
    #[IA\Type(IA\Type::ENTITY_COLLECTION)]
    protected Collection $trees;

    #[ORM\ManyToMany(targetEntity: SessionLearningMaterial::class, mappedBy: 'meshDescriptors')]
    #[ORM\OrderBy(['id' => SortDirection::Ascending])]
    #[IA\Expose]
    #[IA\Type(IA\Type::ENTITY_COLLECTION)]
    protected Collection $sessionLearningMaterials;

    #[ORM\ManyToMany(targetEntity: CourseLearningMaterial::class, mappedBy: 'meshDescriptors')]
    #[ORM\OrderBy(['id' => SortDirection::Ascending])]
    #[IA\Expose]
    #[IA\Type(IA\Type::ENTITY_COLLECTION)]
    protected Collection $courseLearningMaterials;

    #[ORM\OneToOne(mappedBy: 'descriptor', targetEntity: MeshPreviousIndexing::class)]
    #[IA\Expose]
    #[IA\Type('entity')]
    protected MeshPreviousIndexingInterface $previousIndexing;

    #[ORM\ManyToMany(targetEntity: SessionObjective::class, mappedBy: 'meshDescriptors')]
    #[ORM\OrderBy(['position' => SortDirection::Ascending, 'id' => SortDirection::Ascending])]
    #[IA\Expose]
    #[IA\Type(IA\Type::ENTITY_COLLECTION)]
    protected Collection $sessionObjectives;

    #[ORM\ManyToMany(targetEntity: CourseObjective::class, mappedBy: 'meshDescriptors')]
    #[ORM\OrderBy(['position' => SortDirection::Ascending, 'id' => SortDirection::Ascending])]
    #[IA\Expose]
    #[IA\Type(IA\Type::ENTITY_COLLECTION)]
    protected Collection $courseObjectives;

    #[ORM\ManyToMany(targetEntity: ProgramYearObjective::class, mappedBy: 'meshDescriptors')]
    #[ORM\OrderBy(['position' => SortDirection::Ascending, 'id' => SortDirection::Ascending])]
    #[IA\Expose]
    #[IA\Type(IA\Type::ENTITY_COLLECTION)]
    protected Collection $programYearObjectives;

    public function __construct()
    {
        $this->courses = new ArrayCollection();
        $this->sessions = new ArrayCollection();
        $this->sessionLearningMaterials = new ArrayCollection();
        $this->courseLearningMaterials = new ArrayCollection();
        $this->programYearObjectives = new ArrayCollection();
        $this->courseObjectives = new ArrayCollection();
        $this->sessionObjectives = new ArrayCollection();
        $this->trees = new ArrayCollection();
        $this->concepts = new ArrayCollection();
        $this->qualifiers = new ArrayCollection();
        $this->createdAt = new DateTime();
        $this->updatedAt = new DateTime();
        $this->deleted = false;
    }

    #[Override]
    public function setAnnotation(?string $annotation): void
    {
        $this->annotation = $annotation;
    }

    #[Override]
    public function getAnnotation(): ?string
    {
        return $this->annotation;
    }

    #[Override]
    public function setSessionLearningMaterials(Collection $sessionLearningMaterials): void
    {
        $this->sessionLearningMaterials = new ArrayCollection();

        foreach ($sessionLearningMaterials as $sessionLearningMaterial) {
            $this->addSessionLearningMaterial($sessionLearningMaterial);
        }
    }

    #[Override]
    public function addSessionLearningMaterial(SessionLearningMaterialInterface $sessionLearningMaterial): void
    {
        if (!$this->sessionLearningMaterials->contains($sessionLearningMaterial)) {
            $this->sessionLearningMaterials->add($sessionLearningMaterial);
            $sessionLearningMaterial->addMeshDescriptor($this);
        }
    }

    #[Override]
    public function removeSessionLearningMaterial(SessionLearningMaterialInterface $sessionLearningMaterial): void
    {
        if ($this->sessionLearningMaterials->contains($sessionLearningMaterial)) {
            $this->sessionLearningMaterials->removeElement($sessionLearningMaterial);
            $sessionLearningMaterial->removeMeshDescriptor($this);
        }
    }

    #[Override]
    public function getSessionLearningMaterials(): Collection
    {
        return $this->sessionLearningMaterials;
    }

    #[Override]
    public function setCourseLearningMaterials(Collection $courseLearningMaterials): void
    {
        $this->courseLearningMaterials = new ArrayCollection();

        foreach ($courseLearningMaterials as $courseLearningMaterial) {
            $this->addCourseLearningMaterial($courseLearningMaterial);
        }
    }

    #[Override]
    public function addCourseLearningMaterial(CourseLearningMaterialInterface $courseLearningMaterial): void
    {
        if (!$this->courseLearningMaterials->contains($courseLearningMaterial)) {
            $this->courseLearningMaterials->add($courseLearningMaterial);
            $courseLearningMaterial->addMeshDescriptor($this);
        }
    }

    #[Override]
    public function removeCourseLearningMaterial(CourseLearningMaterialInterface $courseLearningMaterial): void
    {
        if ($this->courseLearningMaterials->contains($courseLearningMaterial)) {
            $this->courseLearningMaterials->removeElement($courseLearningMaterial);
            $courseLearningMaterial->removeMeshDescriptor($this);
        }
    }

    #[Override]
    public function getCourseLearningMaterials(): Collection
    {
        return $this->courseLearningMaterials;
    }

    #[Override]
    public function setQualifiers(Collection $qualifiers): void
    {
        $this->qualifiers = new ArrayCollection();

        foreach ($qualifiers as $qualifier) {
            $this->addQualifier($qualifier);
        }
    }

    #[Override]
    public function addQualifier(MeshQualifierInterface $qualifier): void
    {
        if (!$this->qualifiers->contains($qualifier)) {
            $this->qualifiers->add($qualifier);
            $qualifier->addDescriptor($this);
        }
    }

    #[Override]
    public function removeQualifier(MeshQualifierInterface $qualifier): void
    {
        if ($this->qualifiers->contains($qualifier)) {
            $this->qualifiers->removeElement($qualifier);
            $qualifier->removeDescriptor($this);
        }
    }

    #[Override]
    public function getQualifiers(): Collection
    {
        return $this->qualifiers;
    }

    #[Override]
    public function setTrees(Collection $trees): void
    {
        $this->trees = new ArrayCollection();

        foreach ($trees as $tree) {
            $this->addTree($tree);
        }
    }

    #[Override]
    public function addTree(MeshTreeInterface $tree): void
    {
        if (!$this->trees->contains($tree)) {
            $this->trees->add($tree);
        }
    }

    #[Override]
    public function removeTree(MeshTreeInterface $tree): void
    {
        if ($this->trees->contains($tree)) {
            $this->trees->removeElement($tree);
        }
    }

    #[Override]
    public function getTrees(): Collection
    {
        return $this->trees;
    }

    #[Override]
    public function setPreviousIndexing(?MeshPreviousIndexingInterface $previousIndexing = null): void
    {
        $this->previousIndexing = $previousIndexing;
    }

    #[Override]
    public function getPreviousIndexing(): MeshPreviousIndexingInterface
    {
        return $this->previousIndexing;
    }

    #[Override]
    public function addCourse(CourseInterface $course): void
    {
        if (!$this->courses->contains($course)) {
            $this->courses->add($course);
            $course->addMeshDescriptor($this);
        }
    }

    #[Override]
    public function removeCourse(CourseInterface $course): void
    {
        if ($this->courses->contains($course)) {
            $this->courses->removeElement($course);
            $course->removeMeshDescriptor($this);
        }
    }

    #[Override]
    public function setCourses(Collection $courses): void
    {
        $this->courses = new ArrayCollection();

        foreach ($courses as $course) {
            $this->addCourse($course);
        }
    }
    #[Override]
    public function getCourses(): Collection
    {
        return $this->courses;
    }

    #[Override]
    public function addSession(SessionInterface $session): void
    {
        if (!$this->sessions->contains($session)) {
            $this->sessions->add($session);
            $session->addMeshDescriptor($this);
        }
    }

    #[Override]
    public function removeSession(SessionInterface $session): void
    {
        if ($this->sessions->contains($session)) {
            $this->sessions->removeElement($session);
            $session->removeMeshDescriptor($this);
        }
    }

    #[Override]
    public function setSessions(Collection $sessions): void
    {
        $this->sessions = new ArrayCollection();

        foreach ($sessions as $session) {
            $this->addSession($session);
        }
    }

    #[Override]
    public function getSessions(): Collection
    {
        return $this->sessions;
    }

    #[Override]
    public function addConcept(MeshConceptInterface $concept): void
    {
        if (!$this->concepts->contains($concept)) {
            $this->concepts->add($concept);
            $concept->addDescriptor($this);
        }
    }

    #[Override]
    public function removeConcept(MeshConceptInterface $concept): void
    {
        if ($this->concepts->contains($concept)) {
            $this->concepts->removeElement($concept);
            $concept->removeDescriptor($this);
        }
    }

    #[Override]
    public function setConcepts(Collection $concepts): void
    {
        $this->concepts = new ArrayCollection();

        foreach ($concepts as $concept) {
            $this->addConcept($concept);
        }
    }

    #[Override]
    public function getConcepts(): Collection
    {
        return $this->concepts;
    }

    #[Override]
    public function isDeleted(): bool
    {
        return $this->deleted;
    }

    #[Override]
    public function setDeleted(bool $deleted): void
    {
        $this->deleted = $deleted;
    }

    #[Override]
    public function getIndexableCourses(): array
    {
        $courseLmCourses = $this->courseLearningMaterials
            ->map(fn(CourseLearningMaterialInterface $clm) => $clm->getCourse());

        $sessionLMCourses = $this->sessionLearningMaterials
            ->map(fn(SessionLearningMaterialInterface $slm) => $slm->getSession()->getCourse());

        $sessionCourses = $this->sessions
            ->map(fn(SessionInterface $session) => $session->getCourse());

        $objectiveCourses = $this->courseObjectives
            ->map(fn(CourseObjectiveInterface $objective) => $objective->getIndexableCourses());
        $flatObjectiveCourses = count($objectiveCourses) ? array_merge(...$objectiveCourses->toArray()) : [];

        return array_merge(
            $this->courses->toArray(),
            $courseLmCourses->toArray(),
            $sessionLMCourses->toArray(),
            $sessionCourses->toArray(),
            $flatObjectiveCourses
        );
    }

    #[Override]
    public function setCourseObjectives(?Collection $courseObjectives = null): void
    {
        $this->courseObjectives = new ArrayCollection();
        if (is_null($courseObjectives)) {
            return;
        }

        foreach ($courseObjectives as $courseObjective) {
            $this->addCourseObjective($courseObjective);
        }
    }

    #[Override]
    public function addCourseObjective(CourseObjectiveInterface $courseObjective): void
    {
        if (!$this->courseObjectives->contains($courseObjective)) {
            $this->courseObjectives->add($courseObjective);
        }
    }

    #[Override]
    public function removeCourseObjective(CourseObjectiveInterface $courseObjective): void
    {
        $this->courseObjectives->removeElement($courseObjective);
    }

    #[Override]
    public function getCourseObjectives(): Collection
    {
        return $this->courseObjectives;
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
    public function setProgramYearObjectives(?Collection $programYearObjectives = null): void
    {
        $this->programYearObjectives = new ArrayCollection();
        if (is_null($programYearObjectives)) {
            return;
        }

        foreach ($programYearObjectives as $programYearObjective) {
            $this->addProgramYearObjective($programYearObjective);
        }
    }

    #[Override]
    public function addProgramYearObjective(ProgramYearObjectiveInterface $programYearObjective): void
    {
        if (!$this->programYearObjectives->contains($programYearObjective)) {
            $this->programYearObjectives->add($programYearObjective);
        }
    }

    #[Override]
    public function removeProgramYearObjective(ProgramYearObjectiveInterface $programYearObjective): void
    {
        $this->programYearObjectives->removeElement($programYearObjective);
    }

    #[Override]
    public function getProgramYearObjectives(): Collection
    {
        return $this->programYearObjectives;
    }

    #[Override]
    public function setSessionObjectives(?Collection $sessionObjectives = null): void
    {
        $this->sessionObjectives = new ArrayCollection();
        if (is_null($sessionObjectives)) {
            return;
        }

        foreach ($sessionObjectives as $sessionObjective) {
            $this->addSessionObjective($sessionObjective);
        }
    }

    #[Override]
    public function addSessionObjective(SessionObjectiveInterface $sessionObjective): void
    {
        if (!$this->sessionObjectives->contains($sessionObjective)) {
            $this->sessionObjectives->add($sessionObjective);
        }
    }

    #[Override]
    public function removeSessionObjective(SessionObjectiveInterface $sessionObjective): void
    {
        $this->sessionObjectives->removeElement($sessionObjective);
    }

    #[Override]
    public function getSessionObjectives(): Collection
    {
        return $this->sessionObjectives;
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
