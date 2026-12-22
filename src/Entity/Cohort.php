<?php

declare(strict_types=1);

namespace App\Entity;

use App\Attributes as IA;
use App\Repository\CohortRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Override;
use SortDirection;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: CohortRepository::class)]
#[ORM\Table(name: 'cohort')]
#[ORM\Index(columns: ['program_year_id', 'cohort_id', 'title'], name: 'whole_k')]
#[IA\Entity]
class Cohort implements CohortInterface
{
    #[ORM\Column(name: 'cohort_id', type: 'integer')]
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'IDENTITY')]
    #[IA\Expose]
    #[IA\Type('integer')]
    #[IA\OnlyReadable]
    #[Assert\Type(type: 'integer')]
    protected ?int $id;

    #[ORM\Column(type: 'string', length: 60)]
    #[IA\Expose]
    #[IA\Type('string')]
    #[Assert\NotBlank]
    #[Assert\Type(type: 'string')]
    #[Assert\Length(min: 1, max: 60)]
    protected string $title;

    #[ORM\OneToOne(inversedBy: 'cohort', targetEntity: ProgramYear::class)]
    #[ORM\JoinColumn(
        name: 'program_year_id',
        referencedColumnName: 'program_year_id',
        unique: true,
        onDelete: 'cascade'
    )]
    #[IA\Expose]
    #[IA\Type('entity')]
    protected ?ProgramYearInterface $programYear = null;

    #[ORM\ManyToMany(targetEntity: Course::class, mappedBy: 'cohorts')]
    #[ORM\OrderBy(['id' => SortDirection::Ascending])]
    #[IA\Expose]
    #[IA\Type(IA\Type::ENTITY_COLLECTION)]
    protected Collection $courses;

    #[ORM\OneToMany(targetEntity: LearnerGroup::class, mappedBy: 'cohort')]
    #[ORM\OrderBy(['id' => SortDirection::Ascending])]
    #[IA\Expose]
    #[IA\Type(IA\Type::ENTITY_COLLECTION)]
    protected Collection $learnerGroups;

    #[ORM\ManyToMany(targetEntity: User::class, mappedBy: 'cohorts')]
    #[ORM\OrderBy(['id' => SortDirection::Ascending])]
    #[IA\Expose]
    #[IA\Type(IA\Type::ENTITY_COLLECTION)]
    protected Collection $users;

    public function __construct()
    {
        $this->courses = new ArrayCollection();
        $this->learnerGroups = new ArrayCollection();
        $this->users = new ArrayCollection();
    }

    #[Override]
    public function setProgramYear(?ProgramYearInterface $programYear = null): void
    {
        $this->programYear = $programYear;
    }

    #[Override]
    public function getProgramYear(): ?ProgramYearInterface
    {
        return $this->programYear;
    }

    #[Override]
    public function addCourse(CourseInterface $course): void
    {
        if (!$this->courses->contains($course)) {
            $this->courses->add($course);
            $course->addCohort($this);
        }
    }

    #[Override]
    public function removeCourse(CourseInterface $course): void
    {
        if ($this->courses->contains($course)) {
            $this->courses->removeElement($course);
            $course->removeCohort($this);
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
    public function addUser(UserInterface $user): void
    {
        if (!$this->users->contains($user)) {
            $this->users->add($user);
            $user->addCohort($this);
        }
    }

    #[Override]
    public function removeUser(UserInterface $user): void
    {
        $this->users->removeElement($user);
        $user->removeCohort($this);
    }

    #[Override]
    public function setUsers(Collection $users): void
    {
        $this->users = new ArrayCollection();

        foreach ($users as $user) {
            $this->addUser($user);
        }
    }
    #[Override]
    public function getUsers(): Collection
    {
        return $this->users;
    }

    #[Override]
    public function getSchool(): ?SchoolInterface
    {
        if ($programYear = $this->getProgramYear()) {
            return $programYear->getSchool();
        }
        return null;
    }

    #[Override]
    public function getProgram(): ?ProgramInterface
    {
        return $this->programYear?->getProgram();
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
    public function setLearnerGroups(Collection $learnerGroups): void
    {
        $this->learnerGroups = new ArrayCollection();

        foreach ($learnerGroups as $learnerGroup) {
            $this->addLearnerGroup($learnerGroup);
        }
    }

    #[Override]
    public function addLearnerGroup(LearnerGroupInterface $learnerGroup): void
    {
        if (!$this->learnerGroups->contains($learnerGroup)) {
            $this->learnerGroups->add($learnerGroup);
        }
    }

    #[Override]
    public function removeLearnerGroup(LearnerGroupInterface $learnerGroup): void
    {
        $this->learnerGroups->removeElement($learnerGroup);
    }

    #[Override]
    public function getLearnerGroups(): Collection
    {
        return $this->learnerGroups;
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
