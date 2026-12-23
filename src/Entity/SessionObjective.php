<?php

declare(strict_types=1);

namespace App\Entity;

use App\Attributes as IA;
use App\Repository\SessionObjectiveRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Override;
use SortDirection;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Table(name: 'session_x_objective')]
#[ORM\Index(columns: ['session_id'], name: 'IDX_FA74B40B613FECDF')]
#[ORM\Entity(repositoryClass: SessionObjectiveRepository::class)]
#[IA\Entity]
class SessionObjective implements SessionObjectiveInterface
{
    #[ORM\Column(name: 'session_objective_id', type: 'integer')]
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'IDENTITY')]
    #[IA\Expose]
    #[IA\Type('integer')]
    #[IA\OnlyReadable]
    #[Assert\Type(type: 'integer')]
    protected ?int $id;

    #[ORM\ManyToOne(targetEntity: Session::class, inversedBy: 'sessionObjectives')]
    #[ORM\JoinColumn(name: 'session_id', referencedColumnName: 'session_id', onDelete: 'CASCADE')]
    #[IA\Expose]
    #[IA\Type('entity')]
    #[Assert\NotNull]
    protected SessionInterface $session;

    #[ORM\Column(name: 'position', type: 'integer')]
    #[IA\Expose]
    #[IA\Type('integer')]
    #[Assert\NotBlank]
    #[Assert\Type(type: 'integer')]
    protected int $position;

    #[ORM\ManyToMany(targetEntity: Term::class, inversedBy: 'sessionObjectives')]
    #[ORM\JoinTable(name: 'session_objective_x_term')]
    #[ORM\JoinColumn(name: 'session_objective_id', referencedColumnName: 'session_objective_id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'term_id', referencedColumnName: 'term_id', onDelete: 'CASCADE')]
    #[ORM\OrderBy(['id' => SortDirection::Ascending])]
    #[IA\Expose]
    #[IA\Type(IA\Type::ENTITY_COLLECTION)]
    protected Collection $terms;

    #[ORM\Column(type: 'text')]
    #[IA\Expose]
    #[IA\Type('string')]
    #[IA\RemoveMarkup]
    #[Assert\NotBlank]
    #[Assert\Type(type: 'string')]
    #[Assert\Length(min: 1, max: 65000)]
    protected string $title;

    #[ORM\ManyToMany(targetEntity: CourseObjective::class, inversedBy: 'sessionObjectives')]
    #[ORM\JoinTable('session_objective_x_course_objective')]
    #[ORM\JoinColumn(name: 'session_objective_id', referencedColumnName: 'session_objective_id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(
        name: 'course_objective_id',
        referencedColumnName: 'course_objective_id',
        onDelete: 'CASCADE'
    )]
    #[ORM\OrderBy(['id' => SortDirection::Ascending])]
    #[IA\Expose]
    #[IA\Type(IA\Type::ENTITY_COLLECTION)]
    protected Collection $courseObjectives;

    #[ORM\ManyToMany(targetEntity: MeshDescriptor::class, inversedBy: 'sessionObjectives')]
    #[ORM\JoinTable(name: 'session_objective_x_mesh')]
    #[ORM\JoinColumn(name: 'session_objective_id', referencedColumnName: 'session_objective_id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(
        name: 'mesh_descriptor_uid',
        referencedColumnName: 'mesh_descriptor_uid',
        onDelete: 'CASCADE'
    )]
    #[ORM\OrderBy(['id' => SortDirection::Ascending])]
    #[IA\Expose]
    #[IA\Type(IA\Type::ENTITY_COLLECTION)]
    protected Collection $meshDescriptors;

    #[ORM\ManyToOne(targetEntity: SessionObjective::class, inversedBy: 'descendants')]
    #[ORM\JoinColumn(name: 'ancestor_id', referencedColumnName: 'session_objective_id')]
    #[IA\Expose]
    #[IA\Type('entity')]
    protected ?SessionObjectiveInterface $ancestor = null;

    #[ORM\OneToMany(mappedBy: 'ancestor', targetEntity: SessionObjective::class)]
    #[ORM\OrderBy(['id' => SortDirection::Ascending])]
    #[IA\Expose]
    #[IA\Type(IA\Type::ENTITY_COLLECTION)]
    protected Collection $descendants;

    #[ORM\Column(type: 'boolean')]
    #[IA\Expose]
    #[IA\Type('boolean')]
    #[Assert\NotNull]
    #[Assert\Type(type: 'bool')]
    protected bool $active;

    public function __construct()
    {
        $this->position = 0;
        $this->active = true;
        $this->terms = new ArrayCollection();
        $this->courseObjectives = new ArrayCollection();
        $this->meshDescriptors = new ArrayCollection();
        $this->descendants = new ArrayCollection();
    }

    #[Override]
    public function setSession(SessionInterface $session): void
    {
        $this->session = $session;
    }

    #[Override]
    public function getSession(): SessionInterface
    {
        return $this->session;
    }

    #[Override]
    public function getIndexableCourses(): array
    {
        return [$this->session->getCourse()];
    }

    #[Override]
    public function setCourseObjectives(Collection $courseObjectives): void
    {
        $this->courseObjectives = new ArrayCollection();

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
    public function setAncestor(?SessionObjectiveInterface $ancestor = null): void
    {
        $this->ancestor = $ancestor;
    }

    #[Override]
    public function getAncestor(): ?SessionObjectiveInterface
    {
        return $this->ancestor;
    }

    #[Override]
    public function getAncestorOrSelf(): SessionObjectiveInterface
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
    public function addDescendant(SessionObjectiveInterface $descendant): void
    {
        if (!$this->descendants->contains($descendant)) {
            $this->descendants->add($descendant);
        }
    }

    #[Override]
    public function removeDescendant(SessionObjectiveInterface $descendant): void
    {
        $this->descendants->removeElement($descendant);
    }

    #[Override]
    public function getDescendants(): Collection
    {
        return $this->descendants;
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
    public function addTerm(TermInterface $term): void
    {
        if (!$this->terms->contains($term)) {
            $this->terms->add($term);
        }
    }

    #[Override]
    public function removeTerm(TermInterface $term): void
    {
        $this->terms->removeElement($term);
    }

    #[Override]
    public function getTerms(): Collection
    {
        return $this->terms;
    }

    #[Override]
    public function getSessions(): Collection
    {
        $session = $this->getSession();
        return new ArrayCollection([$session]);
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
