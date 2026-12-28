<?php

declare(strict_types=1);

namespace App\Entity;

use App\Attributes as IA;
use App\Repository\TermRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Override;
use SortDirection;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Table(name: 'term')]
#[ORM\UniqueConstraint(name: 'unique_term_title', columns: ['vocabulary_id', 'title', 'parent_term_id'])]
#[ORM\Entity(repositoryClass: TermRepository::class)]
#[IA\Entity]
class Term implements TermInterface
{
    #[ORM\Column(name: 'term_id', type: 'integer')]
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'IDENTITY')]
    #[IA\Expose]
    #[IA\Type('integer')]
    #[IA\OnlyReadable]
    #[Assert\Type(type: 'integer')]
    protected ?int $id;

    #[ORM\ManyToMany(targetEntity: Course::class, mappedBy: 'terms')]
    #[ORM\OrderBy(['id' => SortDirection::Ascending])]
    #[IA\Expose]
    #[IA\Type(IA\Type::ENTITY_COLLECTION)]
    protected Collection $courses;

    #[ORM\Column(name: 'description', type: 'text', nullable: true)]
    #[IA\Expose]
    #[IA\Type('string')]
    #[Assert\Type(type: 'string')]
    #[Assert\Length(max: 65000)]
    protected ?string $description = null;

    #[ORM\ManyToOne(targetEntity: Term::class, inversedBy: 'children')]
    #[ORM\JoinColumn(name: 'parent_term_id', referencedColumnName: 'term_id')]
    #[IA\Expose]
    #[IA\Type('entity')]
    protected ?TermInterface $parent = null;

    #[ORM\OneToMany(mappedBy: 'parent', targetEntity: Term::class)]
    #[ORM\OrderBy(['id' => SortDirection::Ascending])]
    #[IA\Expose]
    #[IA\Type(IA\Type::ENTITY_COLLECTION)]
    protected Collection $children;

    #[ORM\ManyToMany(targetEntity: ProgramYear::class, mappedBy: 'terms')]
    #[ORM\OrderBy(['id' => SortDirection::Ascending])]
    #[IA\Expose]
    #[IA\Type(IA\Type::ENTITY_COLLECTION)]
    protected Collection $programYears;

    #[ORM\ManyToMany(targetEntity: Session::class, mappedBy: 'terms')]
    #[ORM\OrderBy(['id' => SortDirection::Ascending])]
    #[IA\Expose]
    #[IA\Type(IA\Type::ENTITY_COLLECTION)]
    protected Collection $sessions;

    #[ORM\ManyToMany(targetEntity: SessionObjective::class, mappedBy: 'terms')]
    #[ORM\OrderBy(['position' => SortDirection::Ascending, 'id' => SortDirection::Ascending])]
    #[IA\Expose]
    #[IA\Type(IA\Type::ENTITY_COLLECTION)]
    protected Collection $sessionObjectives;

    #[ORM\ManyToMany(targetEntity: CourseObjective::class, mappedBy: 'terms')]
    #[ORM\OrderBy(['position' => SortDirection::Ascending, 'id' => SortDirection::Ascending])]
    #[IA\Expose]
    #[IA\Type(IA\Type::ENTITY_COLLECTION)]
    protected Collection $courseObjectives;

    #[ORM\ManyToMany(targetEntity: ProgramYearObjective::class, mappedBy: 'terms')]
    #[ORM\OrderBy(['position' => SortDirection::Ascending, 'id' => SortDirection::Ascending])]
    #[IA\Expose]
    #[IA\Type(IA\Type::ENTITY_COLLECTION)]
    protected Collection $programYearObjectives;

    #[ORM\Column(type: 'string', length: 200, nullable: false)]
    #[IA\Expose]
    #[IA\Type('string')]
    #[Assert\NotBlank]
    #[Assert\Type(type: 'string')]
    #[Assert\Length(min: 1, max: 200)]
    protected string $title;

    #[ORM\ManyToOne(targetEntity: Vocabulary::class, inversedBy: 'terms')]
    #[ORM\JoinColumn(name: 'vocabulary_id', referencedColumnName: 'vocabulary_id', nullable: false)]
    #[IA\Expose]
    #[IA\Type('entity')]
    #[Assert\NotNull]
    protected VocabularyInterface $vocabulary;

    #[ORM\ManyToMany(targetEntity: AamcResourceType::class, inversedBy: 'terms')]
    #[ORM\JoinTable(name: 'term_x_aamc_resource_type')]
    #[ORM\JoinColumn(name: 'term_id', referencedColumnName: 'term_id')]
    #[ORM\InverseJoinColumn(name: 'resource_type_id', referencedColumnName: 'resource_type_id')]
    #[ORM\OrderBy(['id' => SortDirection::Ascending])]
    #[IA\Expose]
    #[IA\Type(IA\Type::ENTITY_COLLECTION)]
    protected Collection $aamcResourceTypes;

    #[ORM\Column(type: 'boolean')]
    #[IA\Expose]
    #[IA\Type('boolean')]
    #[Assert\NotNull]
    #[Assert\Type(type: 'bool')]
    protected bool $active;

    public function __construct()
    {
        $this->aamcResourceTypes = new ArrayCollection();
        $this->courses = new ArrayCollection();
        $this->programYears = new ArrayCollection();
        $this->sessions = new ArrayCollection();
        $this->children = new ArrayCollection();
        $this->sessionObjectives = new ArrayCollection();
        $this->courseObjectives = new ArrayCollection();
        $this->programYearObjectives = new ArrayCollection();
        $this->active = true;
    }

    #[Override]
    public function addCourse(CourseInterface $course): void
    {
        if (!$this->courses->contains($course)) {
            $this->courses->add($course);
            $course->addTerm($this);
        }
    }

    #[Override]
    public function removeCourse(CourseInterface $course): void
    {
        if ($this->courses->contains($course)) {
            $this->courses->removeElement($course);
            $course->removeTerm($this);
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
    public function addProgramYear(ProgramYearInterface $programYear): void
    {
        if (!$this->programYears->contains($programYear)) {
            $this->programYears->add($programYear);
            $programYear->addTerm($this);
        }
    }

    #[Override]
    public function removeProgramYear(ProgramYearInterface $programYear): void
    {
        if ($this->programYears->contains($programYear)) {
            $this->programYears->removeElement($programYear);
            $programYear->removeTerm($this);
        }
    }

    #[Override]
    public function setProgramYears(Collection $programYears): void
    {
        $this->programYears = new ArrayCollection();

        foreach ($programYears as $programYear) {
            $this->addProgramYear($programYear);
        }
    }

    #[Override]
    public function getProgramYears(): Collection
    {
        return $this->programYears;
    }

    #[Override]
    public function addSession(SessionInterface $session): void
    {
        if (!$this->sessions->contains($session)) {
            $this->sessions->add($session);
            $session->addTerm($this);
        }
    }

    #[Override]
    public function removeSession(SessionInterface $session): void
    {
        if ($this->sessions->contains($session)) {
            $this->sessions->removeElement($session);
            $session->removeTerm($this);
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
    public function getVocabulary(): VocabularyInterface
    {
        return $this->vocabulary;
    }

    #[Override]
    public function setVocabulary(VocabularyInterface $vocabulary): void
    {
        $this->vocabulary = $vocabulary;
    }

    #[Override]
    public function getParent(): ?TermInterface
    {
        return $this->parent;
    }

    #[Override]
    public function setParent(?TermInterface $parent = null): void
    {
        $this->parent = $parent;
    }

    #[Override]
    public function getChildren(): Collection
    {
        return $this->children;
    }

    #[Override]
    public function setChildren(Collection $children): void
    {
        $this->children = new ArrayCollection();

        foreach ($children as $child) {
            $this->addChild($child);
        }
    }

    #[Override]
    public function addChild(TermInterface $child): void
    {
        if (!$this->children->contains($child)) {
            $this->children->add($child);
        }
    }

    #[Override]
    public function removeChild(TermInterface $child): void
    {
        $this->children->removeElement($child);
    }

    #[Override]
    public function hasChildren(): bool
    {
        return !$this->children->isEmpty();
    }

    #[Override]
    public function setAamcResourceTypes(Collection $aamcResourceTypes): void
    {
        $this->aamcResourceTypes = new ArrayCollection();

        foreach ($aamcResourceTypes as $aamcResourceType) {
            $this->addAamcResourceType($aamcResourceType);
        }
    }

    #[Override]
    public function addAamcResourceType(AamcResourceTypeInterface $aamcResourceType): void
    {
        if (!$this->aamcResourceTypes->contains($aamcResourceType)) {
            $this->aamcResourceTypes->add($aamcResourceType);
        }
    }

    #[Override]
    public function removeAamcResourceType(AamcResourceTypeInterface $aamcResourceType): void
    {
        $this->aamcResourceTypes->removeElement($aamcResourceType);
    }

    #[Override]
    public function getAamcResourceTypes(): Collection
    {
        return $this->aamcResourceTypes;
    }

    #[Override]
    public function getIndexableCourses(): array
    {
        $sessionCourses = $this->sessions->map(fn(SessionInterface $session) => $session->getCourse());

        return array_merge(
            $this->courses->toArray(),
            $sessionCourses->toArray()
        );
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
    public function isActive(): bool
    {
        return $this->active;
    }

    #[Override]
    public function setActive(bool $active): void
    {
        $this->active = $active;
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
    public function setDescription(?string $description): void
    {
        $this->description = $description;
    }

    #[Override]
    public function getDescription(): ?string
    {
        return $this->description;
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
    public function setTitle(string $title): void
    {
        $this->title = $title;
    }

    #[Override]
    public function getTitle(): string
    {
        return $this->title;
    }

    #[Override]
    public function __toString(): string
    {
        return isset($this->id) ? (string) $this->id : '';
    }
}
