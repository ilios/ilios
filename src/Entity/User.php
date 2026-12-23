<?php

declare(strict_types=1);

namespace App\Entity;

use App\Attributes as IA;
use App\Repository\UserRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Override;
use SortDirection;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

#[ORM\Table(name: 'user')]
#[ORM\Index(columns: ["school_id"], name: "fkey_user_school")]
#[ORM\Entity(repositoryClass: UserRepository::class)]
#[IA\Entity]
class User implements UserInterface
{
    #[ORM\Column(name: 'user_id', type: 'integer')]
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'IDENTITY')]
    #[IA\Expose]
    #[IA\Type('integer')]
    #[IA\OnlyReadable]
    #[Assert\Type(type: 'integer')]
    protected ?int $id;

    #[ORM\Column(name: 'last_name', type: 'string', length: 50)]
    #[IA\Expose]
    #[IA\Type('string')]
    #[Assert\NotBlank]
    #[Assert\Type(type: 'string')]
    #[Assert\Length(min: 1, max: 50)]
    protected string $lastName;

    #[ORM\Column(name: 'first_name', type: 'string', length: 50)]
    #[IA\Expose]
    #[IA\Type('string')]
    #[Assert\NotBlank]
    #[Assert\Type(type: 'string')]
    #[Assert\Length(min: 1, max: 50)]
    protected string $firstName;

    #[ORM\Column(name: 'middle_name', type: 'string', length: 50, nullable: true)]
    #[IA\Expose]
    #[IA\Type('string')]
    #[Assert\Type(type: 'string')]
    #[Assert\Length(max: 50)]
    protected ?string $middleName = null;

    #[ORM\Column(name: 'display_name', type: 'string', length: 200, nullable: true)]
    #[IA\Expose]
    #[IA\Type('string')]
    #[Assert\Type(type: 'string')]
    #[Assert\Length(max: 200)]
    protected ?string $displayName = null;

    #[ORM\Column(name: 'phone', type: 'string', length: 30, nullable: true)]
    #[IA\Expose]
    #[IA\Type('string')]
    #[Assert\Type(type: 'string')]
    #[Assert\Length(max: 30)]
    protected ?string $phone = null;

    #[ORM\Column(name: 'email', type: 'string', length: 100)]
    #[IA\Expose]
    #[IA\Type('string')]
    #[Assert\Email]
    #[Assert\NotBlank]
    #[Assert\Length(min: 1, max: 100)]
    protected string $email;

    #[ORM\Column(name: 'preferred_email', type: 'string', length: 100, nullable: true)]
    #[IA\Expose]
    #[IA\Type('string')]
    #[Assert\Email]
    #[Assert\Length(max: 100)]
    protected ?string $preferredEmail = null;

    #[ORM\Column(name: 'pronouns', type: 'string', length: 50, nullable: true)]
    #[IA\Expose]
    #[IA\Type('string')]
    #[Assert\Length(max: 50)]
    protected ?string $pronouns = null;

    #[ORM\Column(name: 'added_via_ilios', type: 'boolean')]
    #[IA\Expose]
    #[IA\Type('boolean')]
    #[Assert\NotNull]
    #[Assert\Type(type: 'boolean')]
    protected bool $addedViaIlios;

    #[ORM\Column(name: 'enabled', type: 'boolean')]
    #[IA\Expose]
    #[IA\Type('boolean')]
    #[Assert\NotNull]
    #[Assert\Type(type: 'boolean')]
    protected bool $enabled;

    #[ORM\Column(name: 'uc_uid', type: 'string', length: 16, nullable: true)]
    #[IA\Expose]
    #[IA\Type('string')]
    #[Assert\Type(type: 'string')]
    #[Assert\Length(max: 16)]
    protected ?string $campusId = null;

    #[ORM\Column(name: 'other_id', type: 'string', length: 16, nullable: true)]
    #[IA\Expose]
    #[IA\Type('string')]
    #[Assert\Type(type: 'string')]
    #[Assert\Length(max: 16)]
    protected ?string $otherId = null;

    #[ORM\Column(name: 'examined', type: 'boolean')]
    #[IA\Expose]
    #[IA\Type('boolean')]
    #[Assert\NotNull]
    #[Assert\Type(type: 'boolean')]
    protected bool $examined;

    #[ORM\Column(name: 'user_sync_ignore', type: 'boolean')]
    #[IA\Expose]
    #[IA\Type('boolean')]
    #[Assert\NotNull]
    #[Assert\Type(type: 'boolean')]
    protected bool $userSyncIgnore;

    #[ORM\Column(name: 'ics_feed_key', type: 'string', length: 64, unique: true)]
    #[IA\Expose]
    #[IA\Type('string')]
    #[Assert\NotBlank]
    #[Assert\Length(min: 64, max: 64)]
    protected string $icsFeedKey;

    #[ORM\OneToOne(mappedBy: 'user', targetEntity: Authentication::class)]
    #[IA\Expose]
    #[IA\Type('entity')]
    protected ?AuthenticationInterface $authentication = null;

    #[ORM\OneToMany(mappedBy: 'user', targetEntity: AuditLog::class)]
    #[ORM\OrderBy(['id' => SortDirection::Ascending])]
    protected Collection $auditLogs;

    /**
     * Don't put learningMaterials in the user API it takes forever to load them all
     */
    #[ORM\OneToMany(mappedBy: 'owningUser', targetEntity: LearningMaterial::class)]
    #[ORM\OrderBy(['id' => SortDirection::Ascending])]
    #[IA\Type(IA\Type::ENTITY_COLLECTION)]
    protected Collection $learningMaterials;

    #[ORM\OneToMany(mappedBy: 'user', targetEntity: Report::class)]
    #[ORM\OrderBy(['id' => SortDirection::Ascending])]
    #[IA\Expose]
    #[IA\Type(IA\Type::ENTITY_COLLECTION)]
    protected Collection $reports;

    #[ORM\ManyToOne(targetEntity: School::class)]
    #[ORM\JoinColumn(name: 'school_id', referencedColumnName: 'school_id', nullable: false)]
    #[IA\Expose]
    #[IA\Type('entity')]
    protected SchoolInterface $school;

    #[ORM\ManyToMany(targetEntity: Course::class, mappedBy: 'directors')]
    #[ORM\OrderBy(['id' => SortDirection::Ascending])]
    #[IA\Expose]
    #[IA\Type(IA\Type::ENTITY_COLLECTION)]
    protected Collection $directedCourses;

    #[ORM\ManyToMany(targetEntity: Course::class, mappedBy: 'administrators')]
    #[ORM\OrderBy(['id' => SortDirection::Ascending])]
    #[IA\Expose]
    #[IA\Type(IA\Type::ENTITY_COLLECTION)]
    protected Collection $administeredCourses;

    #[ORM\ManyToMany(targetEntity: Course::class, mappedBy: 'studentAdvisors')]
    #[ORM\OrderBy(['id' => SortDirection::Ascending])]
    #[IA\Expose]
    #[IA\Type(IA\Type::ENTITY_COLLECTION)]
    protected Collection $studentAdvisedCourses;

    #[ORM\ManyToMany(targetEntity: Session::class, mappedBy: 'administrators')]
    #[ORM\OrderBy(['id' => SortDirection::Ascending])]
    #[IA\Expose]
    #[IA\Type(IA\Type::ENTITY_COLLECTION)]
    protected Collection $administeredSessions;

    #[ORM\ManyToMany(targetEntity: Session::class, mappedBy: 'studentAdvisors')]
    #[ORM\OrderBy(['id' => SortDirection::Ascending])]
    #[IA\Expose]
    #[IA\Type(IA\Type::ENTITY_COLLECTION)]
    protected Collection $studentAdvisedSessions;

    #[ORM\ManyToMany(targetEntity: LearnerGroup::class, mappedBy: 'users')]
    #[ORM\OrderBy(['id' => SortDirection::Ascending])]
    #[IA\Expose]
    #[IA\Type(IA\Type::ENTITY_COLLECTION)]
    protected Collection $learnerGroups;

    #[ORM\ManyToMany(targetEntity: LearnerGroup::class, mappedBy: 'instructors')]
    #[ORM\OrderBy(['id' => SortDirection::Ascending])]
    #[IA\Expose]
    #[IA\Type(IA\Type::ENTITY_COLLECTION)]
    protected Collection $instructedLearnerGroups;

    #[ORM\ManyToMany(targetEntity: InstructorGroup::class, mappedBy: 'users')]
    #[ORM\OrderBy(['id' => SortDirection::Ascending])]
    #[IA\Expose]
    #[IA\Type(IA\Type::ENTITY_COLLECTION)]
    protected Collection $instructorGroups;

    #[ORM\ManyToMany(targetEntity: IlmSession::class, mappedBy: 'instructors')]
    #[ORM\OrderBy(['id' => SortDirection::Ascending])]
    #[IA\Expose]
    #[IA\Type(IA\Type::ENTITY_COLLECTION)]
    protected Collection $instructorIlmSessions;

    #[ORM\ManyToMany(targetEntity: IlmSession::class, mappedBy: 'learners')]
    #[ORM\OrderBy(['id' => SortDirection::Ascending])]
    #[IA\Expose]
    #[IA\Type(IA\Type::ENTITY_COLLECTION)]
    protected Collection $learnerIlmSessions;

    #[ORM\ManyToMany(targetEntity: Offering::class, mappedBy: 'learners')]
    #[ORM\OrderBy(['id' => SortDirection::Ascending])]
    #[IA\Expose]
    #[IA\Type(IA\Type::ENTITY_COLLECTION)]
    protected Collection $offerings;

    #[ORM\ManyToMany(targetEntity: Offering::class, mappedBy: 'instructors')]
    #[ORM\OrderBy(['id' => SortDirection::Ascending])]
    #[IA\Expose]
    #[IA\Type(IA\Type::ENTITY_COLLECTION)]
    protected Collection $instructedOfferings;

    #[ORM\ManyToMany(targetEntity: ProgramYear::class, mappedBy: 'directors')]
    #[ORM\OrderBy(['id' => SortDirection::Ascending])]
    #[IA\Expose]
    #[IA\Type(IA\Type::ENTITY_COLLECTION)]
    protected Collection $programYears;

    /**
     * Don't put alerts in the user API it takes forever to load them all
     */
    #[ORM\ManyToMany(targetEntity: Alert::class, mappedBy: 'instigators')]
    #[ORM\OrderBy(['id' => SortDirection::Ascending])]
    #[IA\Type(IA\Type::ENTITY_COLLECTION)]
    protected Collection $alerts;

    #[ORM\ManyToMany(targetEntity: UserRole::class, inversedBy: 'users')]
    #[ORM\JoinTable(name: 'user_x_user_role')]
    #[ORM\JoinColumn(name: 'user_id', referencedColumnName: 'user_id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'user_role_id', referencedColumnName: 'user_role_id', onDelete: 'CASCADE')]
    #[ORM\OrderBy(['id' => SortDirection::Ascending])]
    #[IA\Expose]
    #[IA\Type(IA\Type::ENTITY_COLLECTION)]
    protected Collection $roles;

    #[ORM\ManyToMany(targetEntity: Cohort::class, inversedBy: 'users')]
    #[ORM\JoinTable(name: 'user_x_cohort')]
    #[ORM\JoinColumn(name: 'user_id', referencedColumnName: 'user_id')]
    #[ORM\InverseJoinColumn(name: 'cohort_id', referencedColumnName: 'cohort_id')]
    #[ORM\OrderBy(['id' => SortDirection::Ascending])]
    #[IA\Expose]
    #[IA\Type(IA\Type::ENTITY_COLLECTION)]
    protected Collection $cohorts;

    #[ORM\ManyToOne(targetEntity: Cohort::class)]
    #[ORM\JoinColumn(name: 'primary_cohort_id', referencedColumnName: 'cohort_id')]
    #[IA\Expose]
    #[IA\Type('entity')]
    protected ?CohortInterface $primaryCohort = null;

    #[ORM\OneToMany(mappedBy: 'user', targetEntity: PendingUserUpdate::class)]
    #[ORM\OrderBy(['id' => SortDirection::Ascending])]
    #[IA\Expose]
    #[IA\Type(IA\Type::ENTITY_COLLECTION)]
    protected Collection $pendingUserUpdates;

    #[ORM\ManyToMany(targetEntity: School::class, mappedBy: 'directors')]
    #[ORM\OrderBy(['id' => SortDirection::Ascending])]
    #[IA\Expose]
    #[IA\Type(IA\Type::ENTITY_COLLECTION)]
    protected Collection $directedSchools;

    #[ORM\ManyToMany(targetEntity: School::class, mappedBy: 'administrators')]
    #[ORM\OrderBy(['id' => SortDirection::Ascending])]
    #[IA\Expose]
    #[IA\Type(IA\Type::ENTITY_COLLECTION)]
    protected Collection $administeredSchools;

    #[ORM\ManyToMany(targetEntity: Program::class, mappedBy: 'directors')]
    #[ORM\OrderBy(['id' => SortDirection::Ascending])]
    #[IA\Expose]
    #[IA\Type(IA\Type::ENTITY_COLLECTION)]
    protected Collection $directedPrograms;

    #[ORM\Column(name: 'root', type: 'boolean')]
    #[IA\Expose]
    #[IA\Type('boolean')]
    #[Assert\NotNull]
    #[Assert\Type(type: 'boolean')]
    protected bool $root;

    #[ORM\ManyToMany(targetEntity: CurriculumInventoryReport::class, mappedBy: 'administrators')]
    #[ORM\OrderBy(['id' => SortDirection::Ascending])]
    #[IA\Expose]
    #[IA\Type(IA\Type::ENTITY_COLLECTION)]
    protected Collection $administeredCurriculumInventoryReports;

    #[ORM\OneToMany(mappedBy: 'user', targetEntity: UserSessionMaterialStatus::class)]
    #[IA\Expose]
    #[IA\Type(IA\Type::ENTITY_COLLECTION)]
    protected Collection $sessionMaterialStatuses;

    public function __construct()
    {
        $this->directedCourses = new ArrayCollection();
        $this->learnerGroups = new ArrayCollection();
        $this->instructedLearnerGroups = new ArrayCollection();
        $this->instructorGroups = new ArrayCollection();
        $this->offerings = new ArrayCollection();
        $this->instructedOfferings = new ArrayCollection();
        $this->instructorIlmSessions = new ArrayCollection();
        $this->programYears = new ArrayCollection();
        $this->alerts = new ArrayCollection();
        $this->roles = new ArrayCollection();
        $this->learningMaterials = new ArrayCollection();
        $this->reports = new ArrayCollection();
        $this->cohorts = new ArrayCollection();
        $this->pendingUserUpdates = new ArrayCollection();
        $this->auditLogs = new ArrayCollection();
        $this->administeredSessions = new ArrayCollection();
        $this->administeredCourses = new ArrayCollection();
        $this->studentAdvisedCourses = new ArrayCollection();
        $this->studentAdvisedSessions = new ArrayCollection();
        $this->learnerIlmSessions = new ArrayCollection();
        $this->directedSchools = new ArrayCollection();
        $this->administeredSchools = new ArrayCollection();
        $this->directedPrograms = new ArrayCollection();
        $this->administeredCurriculumInventoryReports = new ArrayCollection();
        $this->sessionMaterialStatuses = new ArrayCollection();
        $this->addedViaIlios = false;
        $this->enabled = true;
        $this->examined = false;
        $this->userSyncIgnore = false;
        $this->root = false;

        $this->icsFeedKey = self::generateIcsFeedKey();
    }

    #[Override]
    public function setLastName(string $lastName): void
    {
        $this->lastName = $lastName;
    }

    #[Override]
    public function getLastName(): string
    {
        return $this->lastName;
    }

    #[Override]
    public function setFirstName(string $firstName): void
    {
        $this->firstName = $firstName;
    }

    #[Override]
    public function getFirstName(): string
    {
        return $this->firstName;
    }

    #[Override]
    public function setMiddleName(?string $middleName): void
    {
        $this->middleName = $middleName;
    }

    #[Override]
    public function getMiddleName(): ?string
    {
        return $this->middleName;
    }

    #[Override]
    public function getFirstAndLastName(): string
    {
        return $this->getFirstName() . ' ' . $this->getLastName();
    }

    #[Override]
    public function setDisplayName(?string $displayName): void
    {
        $this->displayName = $displayName;
    }

    #[Override]
    public function getDisplayName(): ?string
    {
        return $this->displayName;
    }

    #[Override]
    public function setPhone(?string $phone): void
    {
        $this->phone = $phone;
    }

    #[Override]
    public function getPhone(): ?string
    {
        return $this->phone;
    }

    #[Override]
    public function setEmail(string $email): void
    {
        $this->email = $email;
    }

    #[Override]
    public function getEmail(): string
    {
        return $this->email;
    }

    #[Override]
    public function setPreferredEmail(?string $email): void
    {
        $this->preferredEmail = $email;
    }

    #[Override]
    public function getPreferredEmail(): ?string
    {
        return $this->preferredEmail;
    }

    #[Override]
    public function setPronouns(?string $pronouns): void
    {
        $this->pronouns = $pronouns;
    }

    #[Override]
    public function getPronouns(): ?string
    {
        return $this->pronouns;
    }

    #[Override]
    public function setAddedViaIlios(bool $addedViaIlios): void
    {
        $this->addedViaIlios = $addedViaIlios;
    }

    #[Override]
    public function isAddedViaIlios(): bool
    {
        return $this->addedViaIlios;
    }

    #[Override]
    public function setCampusId(?string $campusId): void
    {
        $this->campusId = $campusId;
    }

    #[Override]
    public function getCampusId(): ?string
    {
        return $this->campusId;
    }

    #[Override]
    public function setOtherId(?string $otherId): void
    {
        $this->otherId = $otherId;
    }

    #[Override]
    public function getOtherId(): ?string
    {
        return $this->otherId;
    }

    #[Override]
    public function setExamined(bool $examined): void
    {
        $this->examined = $examined;
    }

    #[Override]
    public function isExamined(): bool
    {
        return $this->examined;
    }

    #[Override]
    public function setUserSyncIgnore(bool $userSyncIgnore): void
    {
        $this->userSyncIgnore = $userSyncIgnore;
    }

    #[Override]
    public function isUserSyncIgnore(): bool
    {
        return $this->userSyncIgnore;
    }

    #[Override]
    public static function generateIcsFeedKey(): string
    {
        $random = random_bytes(128);

        // and current time to give some more uniqueness
        $key = microtime() . '_' . $random;

        // hash the string to give consistent length and URL safe characters
        return hash('sha256', $key);
    }

    #[Override]
    public function setIcsFeedKey(string $icsFeedKey): void
    {
        $this->icsFeedKey = $icsFeedKey;
    }

    #[Override]
    public function getIcsFeedKey(): string
    {
        return $this->icsFeedKey;
    }

    #[Override]
    public function setDirectedCourses(Collection $courses): void
    {
        $this->directedCourses = new ArrayCollection();

        foreach ($courses as $course) {
            $this->addDirectedCourse($course);
        }
    }

    #[Override]
    public function addDirectedCourse(CourseInterface $course): void
    {
        if (!$this->directedCourses->contains($course)) {
            $this->directedCourses->add($course);
            $course->addDirector($this);
        }
    }

    #[Override]
    public function removeDirectedCourse(CourseInterface $course): void
    {
        $this->directedCourses->removeElement($course);
        $course->removeDirector($this);
    }

    #[Override]
    public function getDirectedCourses(): Collection
    {
        return $this->directedCourses;
    }

    #[Override]
    public function setAdministeredCourses(Collection $courses): void
    {
        $this->administeredCourses = new ArrayCollection();

        foreach ($courses as $course) {
            $this->addAdministeredCourse($course);
        }
    }

    #[Override]
    public function addAdministeredCourse(CourseInterface $course): void
    {
        if (!$this->administeredCourses->contains($course)) {
            $this->administeredCourses->add($course);
            $course->addAdministrator($this);
        }
    }

    #[Override]
    public function removeAdministeredCourse(CourseInterface $course): void
    {
        $this->administeredCourses->removeElement($course);
        $course->removeAdministrator($this);
    }

    #[Override]
    public function getAdministeredCourses(): Collection
    {
        return $this->administeredCourses;
    }

    #[Override]
    public function setStudentAdvisedCourses(Collection $courses): void
    {
        $this->studentAdvisedCourses = new ArrayCollection();

        foreach ($courses as $course) {
            $this->addStudentAdvisedCourse($course);
        }
    }

    #[Override]
    public function addStudentAdvisedCourse(CourseInterface $course): void
    {
        if (!$this->studentAdvisedCourses->contains($course)) {
            $this->studentAdvisedCourses->add($course);
            $course->addStudentAdvisor($this);
        }
    }

    #[Override]
    public function removeStudentAdvisedCourse(CourseInterface $course): void
    {
        $this->studentAdvisedCourses->removeElement($course);
        $course->removeStudentAdvisor($this);
    }

    #[Override]
    public function getStudentAdvisedCourses(): Collection
    {
        return $this->studentAdvisedCourses;
    }

    #[Override]
    public function setAdministeredSessions(Collection $sessions): void
    {
        $this->administeredSessions = new ArrayCollection();

        foreach ($sessions as $session) {
            $this->addAdministeredSession($session);
        }
    }

    #[Override]
    public function addAdministeredSession(SessionInterface $session): void
    {
        if (!$this->administeredSessions->contains($session)) {
            $this->administeredSessions->add($session);
            $session->addAdministrator($this);
        }
    }

    #[Override]
    public function removeAdministeredSession(SessionInterface $session): void
    {
        $this->administeredSessions->removeElement($session);
        $session->removeAdministrator($this);
    }

    #[Override]
    public function getAdministeredSessions(): Collection
    {
        return $this->administeredSessions;
    }

    #[Override]
    public function setStudentAdvisedSessions(Collection $sessions): void
    {
        $this->studentAdvisedSessions = new ArrayCollection();

        foreach ($sessions as $session) {
            $this->addStudentAdvisedSession($session);
        }
    }

    #[Override]
    public function addStudentAdvisedSession(SessionInterface $session): void
    {
        if (!$this->studentAdvisedSessions->contains($session)) {
            $this->studentAdvisedSessions->add($session);
            $session->addStudentAdvisor($this);
        }
    }

    #[Override]
    public function removeStudentAdvisedSession(SessionInterface $session): void
    {
        $this->studentAdvisedSessions->removeElement($session);
        $session->removeStudentAdvisor($this);
    }

    #[Override]
    public function getStudentAdvisedSessions(): Collection
    {
        return $this->studentAdvisedSessions;
    }

    #[Override]
    public function isDirectingCourse(int $courseId): bool
    {
        return $this->directedCourses->map(fn(CourseInterface $course) => $course->getId())->contains($courseId);
    }

    #[Override]
    public function addLearnerGroup(LearnerGroupInterface $learnerGroup): void
    {
        if (!$this->learnerGroups->contains($learnerGroup)) {
            $this->learnerGroups->add($learnerGroup);
            $learnerGroup->addUser($this);
        }
    }

    #[Override]
    public function removeLearnerGroup(LearnerGroupInterface $learnerGroup): void
    {
        if ($this->learnerGroups->contains($learnerGroup)) {
            $this->learnerGroups->removeElement($learnerGroup);
            $learnerGroup->removeUser($this);
        }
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
    public function getLearnerGroups(): Collection
    {
        return $this->learnerGroups;
    }

    #[Override]
    public function setInstructedLearnerGroups(Collection $learnerGroups): void
    {
        $this->instructedLearnerGroups = new ArrayCollection();

        foreach ($learnerGroups as $learnerGroup) {
            $this->addInstructedLearnerGroup($learnerGroup);
        }
    }

    #[Override]
    public function addInstructedLearnerGroup(LearnerGroupInterface $learnerGroup): void
    {
        if (!$this->instructedLearnerGroups->contains($learnerGroup)) {
            $this->instructedLearnerGroups->add($learnerGroup);
            $learnerGroup->addInstructor($this);
        }
    }

    #[Override]
    public function removeInstructedLearnerGroup(LearnerGroupInterface $learnerGroup): void
    {
        $this->instructedLearnerGroups->removeElement($learnerGroup);
        $learnerGroup->removeInstructor($this);
    }

    #[Override]
    public function getInstructedLearnerGroups(): Collection
    {
        return $this->instructedLearnerGroups;
    }

    #[Override]
    public function addInstructorGroup(InstructorGroupInterface $instructorGroup): void
    {
        if (!$this->instructorGroups->contains($instructorGroup)) {
            $this->instructorGroups->add($instructorGroup);
            $instructorGroup->addUser($this);
        }
    }

    #[Override]
    public function removeInstructorGroup(InstructorGroupInterface $instructorGroup): void
    {
        $this->instructorGroups->removeElement($instructorGroup);
        $instructorGroup->removeUser($this);
    }

    #[Override]
    public function setInstructorGroups(Collection $instructorGroups): void
    {
        $this->instructorGroups = new ArrayCollection();

        foreach ($instructorGroups as $instructorGroup) {
            $this->addInstructorGroup($instructorGroup);
        }
    }

    #[Override]
    public function getInstructorGroups(): Collection
    {
        return $this->instructorGroups;
    }

    #[Override]
    public function setInstructorIlmSessions(Collection $sessions): void
    {
        $this->instructorIlmSessions = new ArrayCollection();

        foreach ($sessions as $session) {
            $this->addInstructorIlmSession($session);
        }
    }

    #[Override]
    public function addInstructorIlmSession(IlmSessionInterface $session): void
    {
        if (!$this->instructorIlmSessions->contains($session)) {
            $this->instructorIlmSessions->add($session);
            $session->addInstructor($this);
        }
    }

    #[Override]
    public function removeInstructorIlmSession(IlmSessionInterface $session): void
    {
        $this->instructorIlmSessions->removeElement($session);
        $session->removeInstructor($this);
    }

    #[Override]
    public function getInstructorIlmSessions(): Collection
    {
        return $this->instructorIlmSessions;
    }

    #[Override]
    public function setLearnerIlmSessions(Collection $ilmSessions): void
    {
        $this->learnerIlmSessions = new ArrayCollection();

        foreach ($ilmSessions as $ilmSession) {
            $this->addLearnerIlmSession($ilmSession);
        }
    }

    #[Override]
    public function addLearnerIlmSession(IlmSessionInterface $ilmSession): void
    {
        if (!$this->learnerIlmSessions->contains($ilmSession)) {
            $this->learnerIlmSessions->add($ilmSession);
            $ilmSession->addLearner($this);
        }
    }

    #[Override]
    public function removeLearnerIlmSession(IlmSessionInterface $ilmSession): void
    {
        if ($this->learnerIlmSessions->contains($ilmSession)) {
            $this->learnerIlmSessions->removeElement($ilmSession);
            $ilmSession->removeLearner($this);
        }
    }

    #[Override]
    public function getLearnerIlmSessions(): Collection
    {
        return $this->learnerIlmSessions;
    }

    #[Override]
    public function addAlert(AlertInterface $alert): void
    {
        if (!$this->alerts->contains($alert)) {
            $this->alerts->add($alert);
            $alert->addInstigator($this);
        }
    }

    #[Override]
    public function removeAlert(AlertInterface $alert): void
    {
        $this->alerts->removeElement($alert);
        $alert->removeInstigator($this);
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
    public function setRoles(Collection $roles): void
    {
        $this->roles = new ArrayCollection();

        foreach ($roles as $role) {
            $this->addRole($role);
        }
    }

    #[Override]
    public function addRole(UserRoleInterface $role): void
    {
        if (!$this->roles->contains($role)) {
            $this->roles->add($role);
        }
    }

    #[Override]
    public function removeRole(UserRoleInterface $role): void
    {
        $this->roles->removeElement($role);
    }

    #[Override]
    public function getRoles(): Collection
    {
        return $this->roles;
    }

    #[Override]
    public function setReports(Collection $reports): void
    {
        $this->reports = new ArrayCollection();

        foreach ($reports as $report) {
            $this->addReport($report);
        }
    }

    #[Override]
    public function addReport(ReportInterface $report): void
    {
        if (!$this->reports->contains($report)) {
            $this->reports->add($report);
        }
    }

    #[Override]
    public function removeReport(ReportInterface $report): void
    {
        $this->reports->removeElement($report);
    }

    #[Override]
    public function getReports(): Collection
    {
        return $this->reports;
    }

    /**
     * Remove Primary cohort if it is no longer a cohorts
     */
    #[Override]
    public function setCohorts(Collection $cohorts): void
    {
        $this->cohorts = new ArrayCollection();
        foreach ($cohorts as $cohort) {
            $this->addCohort($cohort);
        }
        if (!$cohorts->contains($this->getPrimaryCohort())) {
            $this->setPrimaryCohort(null);
        }
    }

    /**
     * Remove Primary cohort if it is no longer a cohorts
     */
    #[Override]
    public function removeCohort(CohortInterface $cohort): void
    {
        $this->cohorts->removeElement($cohort);
        $primaryCohort = $this->getPrimaryCohort();
        if ($primaryCohort && $cohort === $primaryCohort) {
            $this->setPrimaryCohort(null);
        }
    }

    #[Override]
    public function addCohort(CohortInterface $cohort): void
    {
        if (!$this->cohorts->contains($cohort)) {
            $this->cohorts->add($cohort);
        }
    }

    #[Override]
    public function getCohorts(): Collection
    {
        return $this->cohorts;
    }

    #[Override]
    public function setPrimaryCohort(?CohortInterface $primaryCohort = null): void
    {
        if ($primaryCohort && !$this->getCohorts()->contains($primaryCohort)) {
            $this->addCohort($primaryCohort);
        }
        $this->primaryCohort = $primaryCohort;
    }

    #[Override]
    public function getPrimaryCohort(): ?CohortInterface
    {
        return $this->primaryCohort;
    }

    #[Override]
    public function setInstructedOfferings(Collection $instructedOfferings): void
    {
        $this->instructedOfferings = new ArrayCollection();

        foreach ($instructedOfferings as $instructedOffering) {
            $this->addInstructedOffering($instructedOffering);
        }
    }

    #[Override]
    public function addInstructedOffering(Offering $instructedOffering): void
    {
        if (!$this->instructedOfferings->contains($instructedOffering)) {
            $this->instructedOfferings->add($instructedOffering);
            $instructedOffering->addInstructor($this);
        }
    }

    #[Override]
    public function removeInstructedOffering(Offering $instructedOffering): void
    {
        $this->instructedOfferings->removeElement($instructedOffering);
        $instructedOffering->removeInstructor($this);
    }

    #[Override]
    public function getInstructedOfferings(): Collection
    {
        return $this->instructedOfferings;
    }

    #[Override]
    public function setAuthentication(?AuthenticationInterface $authentication = null): void
    {
        $this->authentication = $authentication;

        $authentication?->setUser($this);
    }

    #[Override]
    public function getAuthentication(): ?AuthenticationInterface
    {
        return $this->authentication;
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
    public function setPendingUserUpdates(Collection $pendingUserUpdates): void
    {
        $this->pendingUserUpdates = new ArrayCollection();

        foreach ($pendingUserUpdates as $pendingUserUpdate) {
            $this->addPendingUserUpdate($pendingUserUpdate);
        }
    }

    #[Override]
    public function addPendingUserUpdate(PendingUserUpdateInterface $pendingUserUpdate): void
    {
        if (!$this->pendingUserUpdates->contains($pendingUserUpdate)) {
            $this->pendingUserUpdates->add($pendingUserUpdate);
        }
    }

    #[Override]
    public function removePendingUserUpdate(PendingUserUpdateInterface $pendingUserUpdate): void
    {
        $this->pendingUserUpdates->removeElement($pendingUserUpdate);
    }

    #[Override]
    public function getPendingUserUpdates(): Collection
    {
        return $this->pendingUserUpdates;
    }

    #[Override]
    public function addProgramYear(ProgramYearInterface $programYear): void
    {
        if (!$this->programYears->contains($programYear)) {
            $this->programYears->add($programYear);
            $programYear->addDirector($this);
        }
    }

    #[Override]
    public function removeProgramYear(ProgramYearInterface $programYear): void
    {
        if ($this->programYears->contains($programYear)) {
            $this->programYears->removeElement($programYear);
            $programYear->removeDirector($this);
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
    public function addOffering(OfferingInterface $offering): void
    {
        if (!$this->offerings->contains($offering)) {
            $this->offerings->add($offering);
            $offering->addLearner($this);
        }
    }

    #[Override]
    public function removeOffering(OfferingInterface $offering): void
    {
        if ($this->offerings->contains($offering)) {
            $this->offerings->removeElement($offering);
            $offering->removeLearner($this);
        }
    }

    #[Override]
    public function setOfferings(Collection $offerings): void
    {
        $this->offerings = new ArrayCollection();

        foreach ($offerings as $offering) {
            $this->addOffering($offering);
        }
    }

    #[Override]
    public function getOfferings(): Collection
    {
        return $this->offerings;
    }

    #[Override]
    public function setDirectedSchools(Collection $schools): void
    {
        $this->directedSchools = new ArrayCollection();

        foreach ($schools as $school) {
            $this->addDirectedSchool($school);
        }
    }

    #[Override]
    public function addDirectedSchool(SchoolInterface $school): void
    {
        if (!$this->directedSchools->contains($school)) {
            $this->directedSchools->add($school);
            $school->addDirector($this);
        }
    }

    #[Override]
    public function removeDirectedSchool(SchoolInterface $school): void
    {
        $this->directedSchools->removeElement($school);
        $school->removeDirector($this);
    }

    #[Override]
    public function getDirectedSchools(): Collection
    {
        return $this->directedSchools;
    }

    #[Override]
    public function setAdministeredSchools(Collection $schools): void
    {
        $this->administeredSchools = new ArrayCollection();

        foreach ($schools as $school) {
            $this->addAdministeredSchool($school);
        }
    }

    #[Override]
    public function addAdministeredSchool(SchoolInterface $school): void
    {
        if (!$this->administeredSchools->contains($school)) {
            $this->administeredSchools->add($school);
            $school->addAdministrator($this);
        }
    }

    #[Override]
    public function removeAdministeredSchool(SchoolInterface $school): void
    {
        $this->administeredSchools->removeElement($school);
        $school->removeAdministrator($this);
    }

    #[Override]
    public function getAdministeredSchools(): Collection
    {
        return $this->administeredSchools;
    }

    #[Override]
    public function setDirectedPrograms(Collection $programs): void
    {
        $this->directedPrograms = new ArrayCollection();

        foreach ($programs as $program) {
            $this->addDirectedProgram($program);
        }
    }

    #[Override]
    public function addDirectedProgram(ProgramInterface $program): void
    {
        if (!$this->directedPrograms->contains($program)) {
            $this->directedPrograms->add($program);
            $program->addDirector($this);
        }
    }

    #[Override]
    public function removeDirectedProgram(ProgramInterface $program): void
    {
        $this->directedPrograms->removeElement($program);
        $program->removeDirector($this);
    }

    #[Override]
    public function getDirectedPrograms(): Collection
    {
        return $this->directedPrograms;
    }

    /**
     * Get all the schools a user is affiliated with, so we can match
     * permissions.
     */
    #[Override]
    public function getAllSchools(): Collection
    {
        $cohortSchools = $this->getCohorts()->map(fn(CohortInterface $cohort) => $cohort->getSchool());

        $directedCourseSchools = $this->getDirectedCourses()->map(fn(CourseInterface $course) => $course->getSchool());

        $learnerGroupSchools = $this->getLearnerGroups()->map(fn(LearnerGroupInterface $lg) => $lg->getSchool());

        $instructedLgSchools = $this->getInstructedLearnerGroups()->map(
            fn(LearnerGroupInterface $lg) => $lg->getSchool()
        );

        $instGroupSchools = $this->getInstructorGroups()->map(fn(InstructorGroupInterface $ig) => $ig->getSchool());

        $insIlmSchools = $this->getInstructorIlmSessions()->map(fn(IlmSessionInterface $ilm) => $ilm->getSchool());

        $allSchools = array_merge(
            $cohortSchools->toArray(),
            $directedCourseSchools->toArray(),
            $learnerGroupSchools->toArray(),
            $instructedLgSchools->toArray(),
            $instGroupSchools->toArray(),
            $insIlmSchools->toArray()
        );
        $allSchools[] = $this->getSchool();
        $allSchools = array_unique($allSchools);
        $allSchools = array_filter($allSchools);

        return new ArrayCollection($allSchools);
    }

    #[Override]
    public function isRoot(): bool
    {
        return $this->root;
    }

    #[Override]
    public function setRoot(bool $root): void
    {
        $this->root = $root;
    }

    #[Override]
    public function getAdministeredCurriculumInventoryReports(): Collection
    {
        return $this->administeredCurriculumInventoryReports;
    }

    #[Override]
    public function setAdministeredCurriculumInventoryReports(Collection $reports): void
    {
        $this->administeredCurriculumInventoryReports = new ArrayCollection();

        foreach ($reports as $report) {
            $this->addAdministeredCurriculumInventoryReport($report);
        }
    }

    #[Override]
    public function addAdministeredCurriculumInventoryReport(CurriculumInventoryReportInterface $report): void
    {
        if (!$this->administeredCurriculumInventoryReports->contains($report)) {
            $this->administeredCurriculumInventoryReports->add($report);
            $report->addAdministrator($this);
        }
    }

    #[Override]
    public function removeAdministeredCurriculumInventoryReport(CurriculumInventoryReportInterface $report): void
    {
        $this->administeredCurriculumInventoryReports->removeElement($report);
        $report->removeAdministrator($this);
    }

    #[Override]
    public function setSessionMaterialStatuses(Collection $sessionMaterialStatuses): void
    {
        $this->sessionMaterialStatuses = new ArrayCollection();

        foreach ($sessionMaterialStatuses as $slm) {
            $this->addSessionMaterialStatus($slm);
        }
    }

    #[Override]
    public function addSessionMaterialStatus(UserSessionMaterialStatus $sessionMaterialStatus): void
    {
        if (!$this->sessionMaterialStatuses->contains($sessionMaterialStatus)) {
            $this->sessionMaterialStatuses->add($sessionMaterialStatus);
        }
    }

    #[Override]
    public function removeSessionMaterialStatus(UserSessionMaterialStatus $sessionMaterialStatus): void
    {
        $this->sessionMaterialStatuses->removeElement($sessionMaterialStatus);
    }

    #[Override]
    public function getSessionMaterialStatuses(): Collection
    {
        return $this->sessionMaterialStatuses;
    }

    #[Assert\Callback]
    public function validateUserRelationships(ExecutionContextInterface $context): void
    {
        $learnerGroupsWithParent = $this->learnerGroups->filter(
            fn(LearnerGroupInterface $group): bool => !is_null($group->getParent())
        );

        foreach ($learnerGroupsWithParent as $learnerGroup) {
            $parent = $learnerGroup->getParent();
            if (!$this->learnerGroups->contains($parent)) {
                $context->buildViolation(
                    'Every user in a learner group must also be a user in its parent group.'
                )
                    ->atPath('learnerGroups')
                    ->addViolation();
                return;
            }

            $siblings = $parent->getChildren()->filter(
                fn(LearnerGroupInterface $group) => $group !== $learnerGroup
            );
            foreach ($siblings as $sibling) {
                if ($this->learnerGroups->contains($sibling)) {
                    $context->buildViolation('A user cannot be added to more than one sibling group.')
                        ->atPath('learnerGroups')
                        ->addViolation();
                    return;
                }
            }
        }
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
    public function isEnabled(): bool
    {
        return $this->enabled;
    }

    #[Override]
    public function setEnabled(bool $enabled): void
    {
        $this->enabled = $enabled;
    }

    #[Override]
    public function setLearningMaterials(Collection $learningMaterials): void
    {
        $this->learningMaterials = new ArrayCollection();

        foreach ($learningMaterials as $learningMaterial) {
            $this->addLearningMaterial($learningMaterial);
        }
    }

    #[Override]
    public function addLearningMaterial(LearningMaterialInterface $learningMaterial): void
    {
        if (!$this->learningMaterials->contains($learningMaterial)) {
            $this->learningMaterials->add($learningMaterial);
        }
    }

    #[Override]
    public function removeLearningMaterial(LearningMaterialInterface $learningMaterial): void
    {
        $this->learningMaterials->removeElement($learningMaterial);
    }

    #[Override]
    public function getLearningMaterials(): Collection
    {
        return $this->learningMaterials;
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
    public function __toString(): string
    {
        return isset($this->id) ? (string) $this->id : '';
    }
}
