<?php

declare(strict_types=1);

namespace App\Entity;

use App\Attributes as IA;
use App\Repository\LearnerGroupRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Override;
use SortDirection;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

#[ORM\Table(name: '`group`')]
#[ORM\Entity(repositoryClass: LearnerGroupRepository::class)]
#[IA\Entity]
class LearnerGroup implements LearnerGroupInterface
{
    #[ORM\Column(name: 'group_id', type: 'integer')]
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

    #[ORM\Column(name: 'location', type: 'string', length: 100, nullable: true)]
    #[IA\Expose]
    #[IA\Type('string')]
    #[Assert\Type(type: 'string')]
    #[Assert\Length(max: 100)]
    protected ?string $location = null;

    #[ORM\Column(name: 'url', type: 'string', length: 2000, nullable: true)]
    #[IA\Expose]
    #[IA\Type('string')]
    #[Assert\Type(type: 'string')]
    #[Assert\Length(max: 2000)]
    #[Assert\Url(requireTld: false)]
    protected ?string $url = null;

    #[ORM\Column(name: 'needs_accommodation', type: 'boolean')]
    #[IA\Expose]
    #[IA\Type('boolean')]
    #[Assert\NotNull]
    #[Assert\Type(type: 'bool')]
    protected bool $needsAccommodation;

    #[ORM\ManyToOne(targetEntity: Cohort::class, inversedBy: 'learnerGroups')]
    #[ORM\JoinColumn(name: 'cohort_id', referencedColumnName: 'cohort_id', nullable: false, onDelete: 'CASCADE')]
    #[IA\Expose]
    #[IA\Type('entity')]
    #[Assert\NotNull]
    protected CohortInterface $cohort;

    #[ORM\ManyToOne(targetEntity: LearnerGroup::class, inversedBy: 'children')]
    #[ORM\JoinColumn(name: 'parent_group_id', referencedColumnName: 'group_id', onDelete: 'CASCADE')]
    #[IA\Expose]
    #[IA\Type('entity')]
    protected ?LearnerGroupInterface $parent = null;

    #[ORM\ManyToOne(targetEntity: LearnerGroup::class, inversedBy: 'descendants')]
    #[ORM\JoinColumn(name: 'ancestor_id', referencedColumnName: 'group_id')]
    #[IA\Expose]
    #[IA\Type('entity')]
    protected ?LearnerGroupInterface $ancestor = null;

    #[ORM\OneToMany(mappedBy: 'ancestor', targetEntity: LearnerGroup::class)]
    #[ORM\OrderBy(['id' => SortDirection::Ascending])]
    #[IA\Expose]
    #[IA\Type(IA\Type::ENTITY_COLLECTION)]
    protected Collection $descendants;

    #[ORM\OneToMany(mappedBy: 'parent', targetEntity: LearnerGroup::class)]
    #[ORM\OrderBy(['id' => SortDirection::Ascending])]
    #[IA\Expose]
    #[IA\Type(IA\Type::ENTITY_COLLECTION)]
    protected Collection $children;

    #[ORM\ManyToMany(targetEntity: IlmSession::class, mappedBy: 'learnerGroups')]
    #[ORM\OrderBy(['id' => SortDirection::Ascending])]
    #[IA\Expose]
    #[IA\Type(IA\Type::ENTITY_COLLECTION)]
    protected Collection $ilmSessions;

    #[ORM\ManyToMany(targetEntity: Offering::class, mappedBy: 'learnerGroups')]
    #[ORM\OrderBy(['id' => SortDirection::Ascending])]
    #[IA\Expose]
    #[IA\Type(IA\Type::ENTITY_COLLECTION)]
    protected Collection $offerings;

    #[ORM\ManyToMany(targetEntity: InstructorGroup::class, inversedBy: 'learnerGroups')]
    #[ORM\JoinTable(name: 'group_x_instructor_group')]
    #[ORM\JoinColumn(name: 'group_id', referencedColumnName: 'group_id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(
        name: 'instructor_group_id',
        referencedColumnName: 'instructor_group_id',
        onDelete: 'CASCADE'
    )]
    #[ORM\OrderBy(['id' => SortDirection::Ascending])]
    #[IA\Expose]
    #[IA\Type(IA\Type::ENTITY_COLLECTION)]
    protected Collection $instructorGroups;

    #[ORM\ManyToMany(targetEntity: User::class, inversedBy: 'learnerGroups')]
    #[ORM\JoinTable(name: 'group_x_user')]
    #[ORM\JoinColumn(name: 'group_id', referencedColumnName: 'group_id')]
    #[ORM\InverseJoinColumn(name: 'user_id', referencedColumnName: 'user_id')]
    #[ORM\OrderBy(['id' => SortDirection::Ascending])]
    #[IA\Expose]
    #[IA\Type(IA\Type::ENTITY_COLLECTION)]
    protected Collection $users;

    #[ORM\ManyToMany(targetEntity: User::class, inversedBy: 'instructedLearnerGroups')]
    #[ORM\JoinTable(name: 'group_x_instructor')]
    #[ORM\JoinColumn(name: 'group_id', referencedColumnName: 'group_id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'user_id', referencedColumnName: 'user_id', onDelete: 'CASCADE')]
    #[ORM\OrderBy(['id' => SortDirection::Ascending])]
    #[IA\Expose]
    #[IA\Type(IA\Type::ENTITY_COLLECTION)]
    protected Collection $instructors;

    public function __construct()
    {
        $this->users = new ArrayCollection();
        $this->ilmSessions = new ArrayCollection();
        $this->offerings = new ArrayCollection();
        $this->children = new ArrayCollection();
        $this->instructorGroups = new ArrayCollection();
        $this->instructors = new ArrayCollection();
        $this->descendants = new ArrayCollection();
        $this->needsAccommodation = false;
    }

    #[Override]
    public function setLocation(?string $location): void
    {
        $this->location = $location;
    }

    #[Override]
    public function getLocation(): ?string
    {
        return $this->location;
    }

    #[Override]
    public function setCohort(CohortInterface $cohort): void
    {
        $this->cohort = $cohort;
    }

    #[Override]
    public function getCohort(): CohortInterface
    {
        return $this->cohort;
    }

    #[Override]
    public function addIlmSession(IlmSessionInterface $ilmSession): void
    {
        if (!$this->ilmSessions->contains($ilmSession)) {
            $this->ilmSessions->add($ilmSession);
            $ilmSession->addLearnerGroup($this);
        }
    }

    #[Override]
    public function removeIlmSession(IlmSessionInterface $ilmSession): void
    {
        if ($this->ilmSessions->contains($ilmSession)) {
            $this->ilmSessions->removeElement($ilmSession);
            $ilmSession->removeLearnerGroup($this);
        }
    }

    #[Override]
    public function setParent(?LearnerGroupInterface $parent = null): void
    {
        $this->parent = $parent;
    }

    #[Override]
    public function getParent(): ?LearnerGroupInterface
    {
        return $this->parent;
    }

    #[Override]
    public function setAncestor(?LearnerGroupInterface $ancestor = null): void
    {
        $this->ancestor = $ancestor;
    }

    #[Override]
    public function getAncestor(): ?LearnerGroupInterface
    {
        return $this->ancestor;
    }

    /**
     * If the group has no ancestor then we need the material itself
     */
    #[Override]
    public function getAncestorOrSelf(): LearnerGroupInterface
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
    public function addDescendant(LearnerGroupInterface $descendant): void
    {
        if (!$this->descendants->contains($descendant)) {
            $this->descendants->add($descendant);
            $descendant->setAncestor($this);
        }
    }

    #[Override]
    public function removeDescendant(LearnerGroupInterface $descendant): void
    {
        $this->descendants->removeElement($descendant);
    }

    #[Override]
    public function getDescendants(): Collection
    {
        return $this->descendants;
    }

    #[Override]
    public function setChildren(?Collection $children = null): void
    {
        $this->children = new ArrayCollection();
        if (is_null($children)) {
            return;
        }

        foreach ($children as $child) {
            $this->addChild($child);
        }
    }

    #[Override]
    public function addChild(LearnerGroupInterface $child): void
    {
        if (!$this->children->contains($child)) {
            $this->children->add($child);
        }
    }

    #[Override]
    public function removeChild(LearnerGroupInterface $child): void
    {
        $this->children->removeElement($child);
    }

    #[Override]
    public function getChildren(): Collection
    {
        return $this->children;
    }

    #[Override]
    public function addOffering(OfferingInterface $offering): void
    {
        if (!$this->offerings->contains($offering)) {
            $this->offerings->add($offering);
            $offering->addLearnerGroup($this);
        }
    }

    #[Override]
    public function removeOffering(OfferingInterface $offering): void
    {
        if ($this->offerings->contains($offering)) {
            $this->offerings->removeElement($offering);
            $offering->removeLearnerGroup($this);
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
    public function getSchool(): ?SchoolInterface
    {
        return $this->cohort->getSchool();
    }

    #[Override]
    public function getProgram(): ?ProgramInterface
    {
        return $this->cohort->getProgram();
    }

    #[Override]
    public function getProgramYear(): ?ProgramYearInterface
    {
        return $this->getCohort()->getProgramYear();
    }

    #[Override]
    public function setNeedsAccommodation(bool $needsAccommodation): void
    {
        $this->needsAccommodation = $needsAccommodation;
    }

    #[Override]
    public function getNeedsAccommodation(): bool
    {
        return $this->needsAccommodation;
    }

    #[Override]
    public function setUrl(?string $url): void
    {
        $this->url = $url;
    }

    #[Override]
    public function getUrl(): ?string
    {
        return $this->url;
    }

    #[Assert\Callback]
    public function validateUserRelationships(ExecutionContextInterface $context): void
    {
        $parent = $this->getParent();
        if (null === $parent) {
            return;
        }

        if (count($this->users) === 0) {
            return;
        }

        $parentUsers = $parent->getUsers();
        $siblings = $parent->getChildren()->filter(fn(LearnerGroupInterface $group) => $group !== $this);

        //get all the users in all groups at this level in a flat array
        $siblingUsers = array_merge(
            ...$siblings->map(fn(LearnerGroupInterface $group) => $group->getUsers()->toArray())->toArray()
        );

        foreach ($this->users as $user) {
            if (!$parentUsers->contains($user)) {
                $context->buildViolation('Every user in a learner group must also be a user in its parent group.')
                    ->atPath('users')
                    ->addViolation();
                return;
            }
            if (in_array($user, $siblingUsers)) {
                $context->buildViolation('A user cannot be added to more than one sibling group.')
                    ->atPath('users')
                    ->addViolation();
                return;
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
    public function setInstructorGroups(Collection $instructorGroups): void
    {
        $this->instructorGroups = new ArrayCollection();

        foreach ($instructorGroups as $instructorGroup) {
            $this->addInstructorGroup($instructorGroup);
        }
    }

    #[Override]
    public function addInstructorGroup(InstructorGroupInterface $instructorGroup): void
    {
        if (!$this->instructorGroups->contains($instructorGroup)) {
            $this->instructorGroups->add($instructorGroup);
        }
    }

    #[Override]
    public function removeInstructorGroup(InstructorGroupInterface $instructorGroup): void
    {
        $this->instructorGroups->removeElement($instructorGroup);
    }

    #[Override]
    public function getInstructorGroups(): Collection
    {
        return $this->instructorGroups;
    }


    #[Override]
    public function setIlmSessions(Collection $ilmSessions): void
    {
        $this->ilmSessions = new ArrayCollection();

        foreach ($ilmSessions as $ilmSession) {
            $this->addIlmSession($ilmSession);
        }
    }

    #[Override]
    public function getIlmSessions(): Collection
    {
        return $this->ilmSessions;
    }

    #[Override]
    public function setInstructors(Collection $instructors): void
    {
        $this->instructors = new ArrayCollection();

        foreach ($instructors as $instructor) {
            $this->addInstructor($instructor);
        }
    }

    #[Override]
    public function addInstructor(UserInterface $instructor): void
    {
        if (!$this->instructors->contains($instructor)) {
            $this->instructors->add($instructor);
        }
    }

    #[Override]
    public function removeInstructor(UserInterface $instructor): void
    {
        $this->instructors->removeElement($instructor);
    }

    #[Override]
    public function getInstructors(): Collection
    {
        return $this->instructors;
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
    public function setUsers(Collection $users): void
    {
        $this->users = new ArrayCollection();

        foreach ($users as $user) {
            $this->addUser($user);
        }
    }

    #[Override]
    public function addUser(UserInterface $user): void
    {
        if (!$this->users->contains($user)) {
            $this->users->add($user);
        }
    }

    #[Override]
    public function removeUser(UserInterface $user): void
    {
        $this->users->removeElement($user);
    }

    #[Override]
    public function getUsers(): Collection
    {
        return $this->users;
    }

    #[Override]
    public function __toString(): string
    {
        return isset($this->id) ? (string) $this->id : '';
    }
}
