<?php

declare(strict_types=1);

namespace App\Entity;

use App\Attributes as IA;
use App\Repository\ProgramYearRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Override;
use SortDirection;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Table(name: 'program_year')]
#[ORM\Entity(repositoryClass: ProgramYearRepository::class)]
#[IA\Entity]
class ProgramYear implements ProgramYearInterface
{
    #[ORM\Column(name: 'program_year_id', type: 'integer')]
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'IDENTITY')]
    #[IA\Expose]
    #[IA\Type('integer')]
    #[IA\OnlyReadable]
    #[Assert\Type(type: 'integer')]
    protected ?int $id;

    #[ORM\Column(name: 'start_year', type: 'smallint')]
    #[IA\Expose]
    #[IA\Type('integer')]
    #[Assert\NotBlank]
    #[Assert\Type(type: 'integer')]
    protected int $startYear;

    #[ORM\Column(name: 'locked', type: 'boolean')]
    #[IA\Expose]
    #[IA\Type('boolean')]
    #[Assert\NotNull]
    #[Assert\Type(type: 'bool')]
    protected bool $locked;

    #[ORM\Column(name: 'archived', type: 'boolean')]
    #[IA\Expose]
    #[IA\Type('boolean')]
    #[Assert\NotNull]
    #[Assert\Type(type: 'bool')]
    protected bool $archived;

    #[ORM\ManyToOne(targetEntity: Program::class, inversedBy: 'programYears')]
    #[ORM\JoinColumn(name: 'program_id', referencedColumnName: 'program_id')]
    #[IA\Expose]
    #[IA\Type('entity')]
    #[Assert\NotNull]
    protected ProgramInterface $program;

    #[ORM\OneToOne(mappedBy: 'programYear', targetEntity: Cohort::class)]
    #[IA\Expose]
    #[IA\Type('entity')]
    protected CohortInterface $cohort;

    #[ORM\ManyToMany(targetEntity: User::class, inversedBy: 'programYears')]
    #[ORM\JoinTable(name: 'program_year_director')]
    #[ORM\JoinColumn(name: 'program_year_id', referencedColumnName: 'program_year_id')]
    #[ORM\InverseJoinColumn(name: 'user_id', referencedColumnName: 'user_id')]
    #[ORM\OrderBy(['id' => SortDirection::Ascending])]
    #[IA\Expose]
    #[IA\Type(IA\Type::ENTITY_COLLECTION)]
    protected Collection $directors;

    #[ORM\ManyToMany(targetEntity: Competency::class, inversedBy: 'programYears')]
    #[ORM\JoinTable(name: 'program_year_x_competency')]
    #[ORM\JoinColumn(name: 'program_year_id', referencedColumnName: 'program_year_id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'competency_id', referencedColumnName: 'competency_id', onDelete: 'CASCADE')]
    #[ORM\OrderBy(['id' => SortDirection::Ascending])]
    #[IA\Expose]
    #[IA\Type(IA\Type::ENTITY_COLLECTION)]
    protected Collection $competencies;

    #[ORM\ManyToMany(targetEntity: Term::class, inversedBy: 'programYears')]
    #[ORM\JoinTable(name: 'program_year_x_term')]
    #[ORM\JoinColumn(name: 'program_year_id', referencedColumnName: 'program_year_id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'term_id', referencedColumnName: 'term_id', onDelete: 'CASCADE')]
    #[ORM\OrderBy(['id' => SortDirection::Ascending])]
    #[IA\Expose]
    #[IA\Type(IA\Type::ENTITY_COLLECTION)]
    protected Collection $terms;

    #[ORM\OneToMany(mappedBy: 'programYear', targetEntity: ProgramYearObjective::class)]
    #[ORM\OrderBy(['position' => SortDirection::Ascending, 'id' => SortDirection::Ascending])]
    #[IA\Expose]
    #[IA\Type(IA\Type::ENTITY_COLLECTION)]
    protected Collection $programYearObjectives;

    public function __construct()
    {
        $this->archived = false;
        $this->locked = false;
        $this->directors = new ArrayCollection();
        $this->competencies = new ArrayCollection();
        $this->terms = new ArrayCollection();
        $this->programYearObjectives = new ArrayCollection();
    }

    #[Override]
    public function setStartYear(int $startYear): void
    {
        $this->startYear = $startYear;
    }

    #[Override]
    public function getStartYear(): int
    {
        return $this->startYear;
    }

    #[Override]
    public function setProgram(ProgramInterface $program): void
    {
        $this->program = $program;
    }

    #[Override]
    public function getProgram(): ProgramInterface
    {
        return $this->program;
    }

    #[Override]
    public function setCohort(CohortInterface $cohort): void
    {
        $this->cohort = $cohort;
    }

    #[Override]
    public function getCohort(): ?CohortInterface
    {
        return $this->cohort;
    }

    #[Override]
    public function getSchool(): SchoolInterface
    {
        return $this->program->getSchool();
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
    public function setCompetencies(Collection $competencies): void
    {
        $this->competencies = new ArrayCollection();

        foreach ($competencies as $competency) {
            $this->addCompetency($competency);
        }
    }

    #[Override]
    public function addCompetency(CompetencyInterface $competency): void
    {
        if (!$this->competencies->contains($competency)) {
            $this->competencies->add($competency);
        }
    }

    #[Override]
    public function removeCompetency(CompetencyInterface $competency): void
    {
        if ($this->competencies->contains($competency)) {
            $this->competencies->removeElement($competency);
        }
    }

    #[Override]
    public function getCompetencies(): Collection
    {
        return $this->competencies;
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
    public function addDirector(UserInterface $director): void
    {
        if (!$this->directors->contains($director)) {
            $this->directors->add($director);
        }
    }

    #[Override]
    public function removeDirector(UserInterface $director): void
    {
        $this->directors->removeElement($director);
    }

    #[Override]
    public function getDirectors(): Collection
    {
        return $this->directors;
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
    public function __toString(): string
    {
        return isset($this->id) ? (string) $this->id : '';
    }
}
