<?php

declare(strict_types=1);

namespace App\Entity;

use App\Attributes as IA;
use App\Repository\CourseRepository;
use DateTime;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Override;
use SortDirection;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Table(name: 'course')]
#[ORM\Index(columns: ['course_id', 'title'], name: 'title_course_k')]
#[ORM\Index(columns: ['external_id'], name: 'external_id')]
#[ORM\Index(columns: ['clerkship_type_id'], name: 'clerkship_type_id')]
#[ORM\Entity(repositoryClass: CourseRepository::class)]
#[IA\Entity]
class Course implements CourseInterface
{
    #[ORM\Column(name: 'course_id', type: 'integer')]
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'IDENTITY')]
    #[IA\Expose]
    #[IA\Type('integer')]
    #[IA\OnlyReadable]
    #[Assert\Type(type: 'integer')]
    protected ?int $id;

    #[ORM\Column(type: 'string', length: 200, nullable: true)]
    #[IA\Expose]
    #[IA\Type('string')]
    #[Assert\NotBlank]
    #[Assert\Type(type: 'string')]
    #[Assert\Length(min: 1, max: 200)]
    protected ?string $title = null;

    #[ORM\Column(name: 'course_level', type: 'smallint')]
    #[IA\Expose]
    #[IA\Type('integer')]
    #[Assert\NotBlank]
    #[Assert\Type(type: 'integer')]
    #[Assert\Range(min: 1, max: 10)]
    protected int $level;

    #[ORM\Column(name: 'year', type: 'smallint')]
    #[IA\Expose]
    #[IA\Type('integer')]
    #[Assert\NotBlank]
    #[Assert\Type(type: 'integer')]
    protected int $year;

    #[ORM\Column(name: 'start_date', type: 'date')]
    #[IA\Expose]
    #[IA\Type('dateTime')]
    #[Assert\NotBlank]
    protected DateTime $startDate;

    #[ORM\Column(name: 'end_date', type: 'date')]
    #[IA\Expose]
    #[IA\Type('dateTime')]
    #[Assert\NotBlank]
    protected DateTime $endDate;

    #[ORM\Column(name: 'external_id', type: 'string', length: 255, nullable: true)]
    #[IA\Expose]
    #[IA\Type('string')]
    #[Assert\Type(type: 'string')]
    #[Assert\Length(max: 255)]
    protected ?string $externalId = null;

    #[ORM\Column(type: 'boolean')]
    #[IA\Expose]
    #[IA\Type('boolean')]
    #[Assert\NotNull]
    #[Assert\Type(type: 'bool')]
    protected bool $locked;

    #[ORM\Column(type: 'boolean')]
    #[IA\Expose]
    #[IA\Type('boolean')]
    #[Assert\NotNull]
    #[Assert\Type(type: 'boolean')]
    protected bool $archived;

    #[ORM\Column(name: 'published_as_tbd', type: 'boolean')]
    #[IA\Expose]
    #[IA\Type('boolean')]
    #[Assert\NotNull]
    #[Assert\Type(type: 'bool')]
    protected bool $publishedAsTbd;

    #[ORM\Column(type: 'boolean')]
    #[IA\Expose]
    #[IA\Type('boolean')]
    #[Assert\NotNull]
    #[Assert\Type(type: 'bool')]
    protected bool $published;

    #[ORM\ManyToOne(targetEntity: CourseClerkshipType::class, inversedBy: 'courses')]
    #[ORM\JoinColumn(name: 'clerkship_type_id', referencedColumnName: 'course_clerkship_type_id')]
    #[IA\Expose]
    #[IA\Type('entity')]
    protected ?CourseClerkshipTypeInterface $clerkshipType = null;

    #[ORM\ManyToOne(targetEntity: School::class, inversedBy: 'courses')]
    #[ORM\JoinColumn(name: 'school_id', referencedColumnName: 'school_id')]
    #[IA\Expose]
    #[IA\Type('entity')]
    #[Assert\NotNull]
    protected SchoolInterface $school;

    #[ORM\ManyToMany(targetEntity: User::class, inversedBy: 'directedCourses')]
    #[ORM\JoinTable(name: 'course_director')]
    #[ORM\JoinColumn(name: 'course_id', referencedColumnName: 'course_id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'user_id', referencedColumnName: 'user_id', onDelete: 'CASCADE')]
    #[ORM\OrderBy(['id' => SortDirection::Ascending])]
    #[IA\Expose]
    #[IA\Type(IA\Type::ENTITY_COLLECTION)]
    protected Collection $directors;

    #[ORM\ManyToMany(targetEntity: User::class, inversedBy: 'administeredCourses')]
    #[ORM\JoinTable(name: 'course_administrator')]
    #[ORM\JoinColumn(name: 'course_id', referencedColumnName: 'course_id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'user_id', referencedColumnName: 'user_id', onDelete: 'CASCADE')]
    #[ORM\OrderBy(['id' => SortDirection::Ascending])]
    #[IA\Expose]
    #[IA\Type(IA\Type::ENTITY_COLLECTION)]
    protected Collection $administrators;

    #[ORM\ManyToMany(targetEntity: User::class, inversedBy: 'studentAdvisedCourses')]
    #[ORM\JoinTable(name: 'course_student_advisor')]
    #[ORM\JoinColumn(name: 'course_id', referencedColumnName: 'course_id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'user_id', referencedColumnName: 'user_id', onDelete: 'CASCADE')]
    #[ORM\OrderBy(['id' => SortDirection::Ascending])]
    #[IA\Expose]
    #[IA\Type(IA\Type::ENTITY_COLLECTION)]
    protected Collection $studentAdvisors;

    #[ORM\ManyToMany(targetEntity: Cohort::class, inversedBy: 'courses')]
    #[ORM\JoinTable(name: 'course_x_cohort')]
    #[ORM\JoinColumn(name: 'course_id', referencedColumnName: 'course_id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'cohort_id', referencedColumnName: 'cohort_id', onDelete: 'CASCADE')]
    #[ORM\OrderBy(['id' => SortDirection::Ascending])]
    #[IA\Expose]
    #[IA\Type(IA\Type::ENTITY_COLLECTION)]
    protected Collection $cohorts;

    #[ORM\ManyToMany(targetEntity: Term::class, inversedBy: 'courses')]
    #[ORM\JoinTable(name: 'course_x_term')]
    #[ORM\JoinColumn(name: 'course_id', referencedColumnName: 'course_id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'term_id', referencedColumnName: 'term_id', onDelete: 'CASCADE')]
    #[ORM\OrderBy(['id' => SortDirection::Ascending])]
    #[IA\Expose]
    #[IA\Type(IA\Type::ENTITY_COLLECTION)]
    protected Collection $terms;

    #[ORM\OneToMany(mappedBy: 'course', targetEntity: CourseObjective::class)]
    #[ORM\OrderBy(['position' => SortDirection::Ascending, 'id' => SortDirection::Ascending])]
    #[IA\Expose]
    #[IA\Type(IA\Type::ENTITY_COLLECTION)]
    protected Collection $courseObjectives;

    #[ORM\ManyToMany(targetEntity: MeshDescriptor::class, inversedBy: 'courses')]
    #[ORM\JoinTable(name: 'course_x_mesh')]
    #[ORM\JoinColumn(name: 'course_id', referencedColumnName: 'course_id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(
        name: 'mesh_descriptor_uid',
        referencedColumnName: 'mesh_descriptor_uid',
        onDelete: 'CASCADE'
    )]
    #[ORM\OrderBy(['id' => SortDirection::Ascending])]
    #[IA\Expose]
    #[IA\Type(IA\Type::ENTITY_COLLECTION)]
    protected Collection $meshDescriptors;

    #[ORM\OneToMany(mappedBy: 'course', targetEntity: CourseLearningMaterial::class)]
    #[ORM\OrderBy(['id' => SortDirection::Ascending])]
    #[IA\Expose]
    #[IA\Type(IA\Type::ENTITY_COLLECTION)]
    protected Collection $learningMaterials;

    #[ORM\OneToMany(mappedBy: 'course', targetEntity: Session::class)]
    #[ORM\OrderBy(['id' => SortDirection::Ascending])]
    #[IA\Expose]
    #[IA\Type(IA\Type::ENTITY_COLLECTION)]
    protected Collection $sessions;

    #[ORM\OneToMany(mappedBy: 'course', targetEntity: CurriculumInventorySequenceBlock::class)]
    #[ORM\OrderBy(['id' => SortDirection::Ascending])]
    #[IA\Type(IA\Type::ENTITY_COLLECTION)]
    protected Collection $sequenceBlocks;

    #[ORM\ManyToOne(targetEntity: Course::class, inversedBy: 'descendants')]
    #[ORM\JoinColumn(name: 'ancestor_id', referencedColumnName: 'course_id')]
    #[IA\Expose]
    #[IA\Type('entity')]
    protected ?CourseInterface $ancestor = null;

    #[ORM\OneToMany(mappedBy: 'ancestor', targetEntity: Course::class)]
    #[ORM\OrderBy(['id' => SortDirection::Ascending])]
    #[IA\Expose]
    #[IA\Type(IA\Type::ENTITY_COLLECTION)]
    protected Collection $descendants;

    public function __construct()
    {
        $this->directors = new ArrayCollection();
        $this->administrators = new ArrayCollection();
        $this->studentAdvisors = new ArrayCollection();
        $this->cohorts = new ArrayCollection();
        $this->terms = new ArrayCollection();
        $this->courseObjectives = new ArrayCollection();
        $this->meshDescriptors = new ArrayCollection();
        $this->learningMaterials = new ArrayCollection();
        $this->sessions = new ArrayCollection();
        $this->sequenceBlocks = new ArrayCollection();
        $this->descendants = new ArrayCollection();
        $this->publishedAsTbd = false;
        $this->published = false;
        $this->archived = false;
        $this->locked = false;
    }

    #[Override]
    public function setLevel(int $level): void
    {
        $this->level = $level;
    }

    #[Override]
    public function getLevel(): int
    {
        return $this->level;
    }

    #[Override]
    public function setYear(int $year): void
    {
        $this->year = $year;
    }

    #[Override]
    public function getYear(): int
    {
        return $this->year;
    }

    #[Override]
    public function setStartDate(?DateTime $startDate = null): void
    {
        $this->startDate = $startDate;
    }

    #[Override]
    public function getStartDate(): DateTime
    {
        return $this->startDate;
    }

    #[Override]
    public function setEndDate(?DateTime $endDate = null): void
    {
        $this->endDate = $endDate;
    }

    #[Override]
    public function getEndDate(): DateTime
    {
        return $this->endDate;
    }

    #[Override]
    public function setExternalId(?string $externalId): void
    {
        $this->externalId = $externalId;
    }

    #[Override]
    public function getExternalId(): ?string
    {
        return $this->externalId;
    }

    #[Override]
    public function setClerkshipType(?CourseClerkshipTypeInterface $clerkshipType = null): void
    {
        $this->clerkshipType = $clerkshipType;
    }

    #[Override]
    public function getClerkshipType(): ?CourseClerkshipTypeInterface
    {
        return $this->clerkshipType;
    }

    #[Override]
    public function setLearningMaterials(?Collection $learningMaterials = null): void
    {
        $this->learningMaterials = new ArrayCollection();
        if (is_null($learningMaterials)) {
            return;
        }

        foreach ($learningMaterials as $learningMaterial) {
            $this->addLearningMaterial($learningMaterial);
        }
    }

    #[Override]
    public function addLearningMaterial(CourseLearningMaterialInterface $learningMaterial): void
    {
        if (!$this->learningMaterials->contains($learningMaterial)) {
            $this->learningMaterials->add($learningMaterial);
        }
    }

    #[Override]
    public function removeLearningMaterial(CourseLearningMaterialInterface $learningMaterial): void
    {
        if ($this->learningMaterials->contains($learningMaterial)) {
            $this->learningMaterials->removeElement($learningMaterial);
        }
    }

    #[Override]
    public function getLearningMaterials(): Collection
    {
        return $this->learningMaterials;
    }

    #[Override]
    public function setAncestor(?CourseInterface $ancestor = null): void
    {
        $this->ancestor = $ancestor;
    }

    #[Override]
    public function getAncestor(): ?CourseInterface
    {
        return $this->ancestor;
    }

    #[Override]
    public function getAncestorOrSelf(): CourseInterface
    {
        $ancestor = $this->getAncestor();

        return $ancestor ?: $this;
    }

    #[Override]
    public function setDescendants(Collection $descendants): void
    {
        $this->descendants = new ArrayCollection();

        foreach ($descendants as $descendant) {
            $this->addDescendant($descendant);
        }
    }

    #[Override]
    public function addDescendant(CourseInterface $descendant): void
    {
        $this->descendants->add($descendant);
    }

    #[Override]
    public function removeDescendant(CourseInterface $descendant): void
    {
        $this->descendants->removeElement($descendant);
    }

    #[Override]
    public function getDescendants(): Collection
    {
        return $this->descendants;
    }

    #[Override]
    public function addDirector(UserInterface $director): void
    {
        if (!$this->directors->contains($director)) {
            $this->directors->add($director);
            $director->addDirectedCourse($this);
        }
    }

    #[Override]
    public function removeDirector(UserInterface $director): void
    {
        if ($this->directors->contains($director)) {
            $this->directors->removeElement($director);
            $director->removeDirectedCourse($this);
        }
    }

    #[Override]
    public function setDirectors(Collection $directors): void
    {
        $this->directors = new ArrayCollection();

        foreach ($directors as $director) {
            $this->addDirector($director);
        }
    }

    #[Override]
    public function getDirectors(): Collection
    {
        return $this->directors;
    }

    #[Override]
    public function addCohort(CohortInterface $cohort): void
    {
        if (!$this->cohorts->contains($cohort)) {
            $this->cohorts->add($cohort);
            $cohort->addCourse($this);
        }
    }

    #[Override]
    public function removeCohort(CohortInterface $cohort): void
    {
        if ($this->cohorts->contains($cohort)) {
            $this->cohorts->removeElement($cohort);
            $cohort->removeCourse($this);
        }
    }
    #[Override]
    public function setCohorts(Collection $cohorts): void
    {
        $this->cohorts = new ArrayCollection();

        foreach ($cohorts as $cohort) {
            $this->addCohort($cohort);
        }
    }

    #[Override]
    public function getCohorts(): Collection
    {
        return $this->cohorts;
    }

    #[Override]
    public function addTerm(TermInterface $term): void
    {
        if (!$this->terms->contains($term)) {
            $this->terms->add($term);
            $term->addCourse($this);
        }
    }

    #[Override]
    public function removeTerm(TermInterface $term): void
    {
        if ($this->terms->contains($term)) {
            $this->terms->removeElement($term);
            $term->removeCourse($this);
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

    #[Override]
    public function getAdministrators(): Collection
    {
        return $this->administrators;
    }

    #[Override]
    public function addAdministrator(UserInterface $administrator): void
    {
        if (!$this->administrators->contains($administrator)) {
            $this->administrators->add($administrator);
            $administrator->addAdministeredCourse($this);
        }
    }

    #[Override]
    public function removeAdministrator(UserInterface $administrator): void
    {
        if ($this->administrators->contains($administrator)) {
            $this->administrators->removeElement($administrator);
            $administrator->removeAdministeredCourse($this);
        }
    }

    #[Override]
    public function setAdministrators(Collection $administrators): void
    {
        $this->administrators = new ArrayCollection();

        foreach ($administrators as $administrator) {
            $this->addAdministrator($administrator);
        }
    }

    #[Override]
    public function addStudentAdvisor(UserInterface $studentAdvisor): void
    {
        if (!$this->studentAdvisors->contains($studentAdvisor)) {
            $this->studentAdvisors->add($studentAdvisor);
            $studentAdvisor->addStudentAdvisedCourse($this);
        }
    }
    #[Override]
    public function removeStudentAdvisor(UserInterface $studentAdvisor): void
    {
        if ($this->studentAdvisors->contains($studentAdvisor)) {
            $this->studentAdvisors->removeElement($studentAdvisor);
            $studentAdvisor->removeStudentAdvisedCourse($this);
        }
    }

    /**
     * When and objective is removed from a course it needs to remove any relationships
     * to children that belong to sessions in that course
     */
    #[Override]
    public function removeCourseObjective(CourseObjectiveInterface $courseObjective): void
    {
        if ($this->courseObjectives->contains($courseObjective)) {
            $this->courseObjectives->removeElement($courseObjective);
            /** @var SessionInterface $session */
            foreach ($this->getSessions() as $session) {
                /** @var SessionObjectiveInterface $sessionObjective */
                foreach ($session->getSessionObjectives() as $sessionObjective) {
                    $sessionObjective->removeCourseObjective($courseObjective);
                }
            }
        }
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
    public function getCourseObjectives(): Collection
    {
        return $this->courseObjectives;
    }
    #[Override]
    public function setSequenceBlocks(Collection $sequenceBlocks): void
    {
        $this->sequenceBlocks = new ArrayCollection();

        foreach ($sequenceBlocks as $sequenceBlock) {
            $this->addSequenceBlock($sequenceBlock);
        }
    }

    #[Override]
    public function addSequenceBlock(CurriculumInventorySequenceBlockInterface $sequenceBlock): void
    {
        if (!$this->sequenceBlocks->contains($sequenceBlock)) {
            $this->sequenceBlocks->add($sequenceBlock);
        }
    }

    #[Override]
    public function removeSequenceBlock(CurriculumInventorySequenceBlockInterface $sequenceBlock): void
    {
        $this->sequenceBlocks->removeElement($sequenceBlock);
    }

    #[Override]
    public function getSequenceBlocks(): Collection
    {
        return $this->sequenceBlocks;
    }

    #[Override]
    public function getIndexableCourses(): array
    {
        return [$this];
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
    public function isArchived(): bool
    {
        return $this->archived;
    }

    #[Override]
    public function setArchived(bool $archived): void
    {
        $this->archived = $archived;
    }

    #[Override]
    public function setLocked(bool $locked): void
    {
        $this->locked = $locked;
    }

    #[Override]
    public function isLocked(): bool
    {
        return $this->locked;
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
    public function setPublished(bool $published): void
    {
        $this->published = $published;
    }

    #[Override]
    public function isPublished(): bool
    {
        return $this->published;
    }

    #[Override]
    public function setPublishedAsTbd(bool $publishedAsTbd): void
    {
        $this->publishedAsTbd = $publishedAsTbd;
    }

    #[Override]
    public function isPublishedAsTbd(): bool
    {
        return $this->publishedAsTbd;
    }

    #[Override]
    public function getSchool(): SchoolInterface
    {
        return $this->school;
    }

    #[Override]
    public function setSchool(SchoolInterface $school): void
    {
        $this->school = $school;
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
    public function addSession(SessionInterface $session): void
    {
        if (!$this->sessions->contains($session)) {
            $this->sessions->add($session);
        }
    }

    #[Override]
    public function removeSession(SessionInterface $session): void
    {
        $this->sessions->removeElement($session);
    }

    #[Override]
    public function getSessions(): Collection
    {
        return $this->sessions;
    }

    #[Override]
    public function setStudentAdvisors(Collection $studentAdvisors): void
    {
        $this->studentAdvisors = new ArrayCollection();

        foreach ($studentAdvisors as $studentAdvisor) {
            $this->addStudentAdvisor($studentAdvisor);
        }
    }

    #[Override]
    public function getStudentAdvisors(): Collection
    {
        return $this->studentAdvisors;
    }

    #[Override]
    public function setTitle(?string $title): void
    {
        $this->title = $title;
    }

    #[Override]
    public function getTitle(): ?string
    {
        return $this->title;
    }

    #[Override]
    public function __toString(): string
    {
        return isset($this->id) ? (string) $this->id : '';
    }
}
