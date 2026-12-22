<?php

declare(strict_types=1);

namespace App\Entity;

use App\Attributes as IA;
use App\Repository\CurriculumInventoryReportRepository;
use DateTime;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Override;
use SortDirection;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Table(name: 'curriculum_inventory_report')]
#[ORM\Index(columns: ['program_id'], name: 'IDX_6E31899E3EB8070A')]
#[ORM\UniqueConstraint(name: 'idx_ci_report_token_unique', columns: ['token'])]
#[ORM\Entity(repositoryClass: CurriculumInventoryReportRepository::class)]
#[IA\Entity]
class CurriculumInventoryReport implements CurriculumInventoryReportInterface
{
    #[ORM\Column(name: 'report_id', type: 'integer')]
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
    #[Assert\Type(type: 'string')]
    #[Assert\Length(max: 200)]
    protected ?string $name = null;

    #[ORM\Column(name: 'description', type: 'text', nullable: true)]
    #[IA\Expose]
    #[IA\Type('string')]
    #[Assert\Type(type: 'string')]
    #[Assert\Length(max: 65000)]
    protected ?string $description = null;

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

    #[ORM\OneToOne(mappedBy: 'report', targetEntity: CurriculumInventoryExport::class)]
    #[IA\Expose]
    #[IA\Type('entity')]
    protected ?CurriculumInventoryExportInterface $export = null;

    #[ORM\OneToOne(mappedBy: 'report', targetEntity: CurriculumInventorySequence::class)]
    #[IA\Expose]
    #[IA\Type('entity')]
    protected ?CurriculumInventorySequenceInterface $sequence = null;

    #[ORM\OneToMany(mappedBy: 'report', targetEntity: CurriculumInventorySequenceBlock::class)]
    #[ORM\OrderBy(['id' => SortDirection::Ascending])]
    #[IA\Expose]
    #[IA\Type(IA\Type::ENTITY_COLLECTION)]
    protected Collection $sequenceBlocks;

    #[ORM\ManyToOne(targetEntity: Program::class, inversedBy: 'curriculumInventoryReports')]
    #[ORM\JoinColumn(name: 'program_id', referencedColumnName: 'program_id')]
    #[IA\Expose]
    #[IA\Type('entity')]
    protected ?ProgramInterface $program = null;

    #[ORM\OneToMany(mappedBy: 'report', targetEntity: CurriculumInventoryAcademicLevel::class)]
    #[ORM\OrderBy(['id' => SortDirection::Ascending])]
    #[IA\Expose]
    #[IA\Type(IA\Type::ENTITY_COLLECTION)]
    protected Collection $academicLevels;

    #[ORM\Column(name: 'token', type: 'string', length: 64, nullable: true)]
    #[Assert\Type(type: 'string')]
    #[Assert\Length(max: 64)]
    protected string $token;

    #[ORM\ManyToMany(targetEntity: User::class, inversedBy: 'administeredCurriculumInventoryReports')]
    #[ORM\JoinTable(name: 'curriculum_inventory_report_administrator')]
    #[ORM\JoinColumn(name: 'report_id', referencedColumnName: 'report_id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'user_id', referencedColumnName: 'user_id', onDelete: 'CASCADE')]
    #[ORM\OrderBy(['id' => SortDirection::Ascending])]
    #[IA\Expose]
    #[IA\Type(IA\Type::ENTITY_COLLECTION)]
    protected Collection $administrators;

    public function __construct()
    {
        $this->academicLevels = new ArrayCollection();
        $this->sequenceBlocks = new ArrayCollection();
        $this->administrators = new ArrayCollection();
    }

    #[Override]
    public function setName(?string $name): void
    {
        $this->name = $name;
    }
    #[Override]
    public function getName(): ?string
    {
        return $this->name;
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
    public function setStartDate(DateTime $startDate): void
    {
        $this->startDate = $startDate;
    }

    #[Override]
    public function getStartDate(): DateTime
    {
        return $this->startDate;
    }

    #[Override]
    public function setEndDate(DateTime $endDate): void
    {
        $this->endDate = $endDate;
    }

    #[Override]
    public function getEndDate(): DateTime
    {
        return $this->endDate;
    }

    #[Override]
    public function setExport(?CurriculumInventoryExportInterface $export = null): void
    {
        $this->export = $export;
    }

    #[Override]
    public function getExport(): ?CurriculumInventoryExportInterface
    {
        return $this->export;
    }

    #[Override]
    public function setSequence(?CurriculumInventorySequenceInterface $sequence = null): void
    {
        $this->sequence = $sequence;
    }

    #[Override]
    public function getSequence(): ?CurriculumInventorySequenceInterface
    {
        return $this->sequence;
    }

    #[Override]
    public function setProgram(?ProgramInterface $program = null): void
    {
        $this->program = $program;
    }

    #[Override]
    public function getProgram(): ?ProgramInterface
    {
        return $this->program;
    }

    #[Override]
    public function setAcademicLevels(?Collection $academicLevels = null): void
    {
        $this->academicLevels = new ArrayCollection();
        if (is_null($academicLevels)) {
            return;
        }
        foreach ($academicLevels as $academicLevel) {
            $this->addAcademicLevel($academicLevel);
        }
    }

    #[Override]
    public function addAcademicLevel(CurriculumInventoryAcademicLevelInterface $academicLevel): void
    {
        if (!$this->academicLevels->contains($academicLevel)) {
            $this->academicLevels->add($academicLevel);
        }
    }

    #[Override]
    public function removeAcademicLevel(CurriculumInventoryAcademicLevelInterface $academicLevel): void
    {
        $this->academicLevels->removeElement($academicLevel);
    }

    #[Override]
    public function getAcademicLevels(): Collection
    {
        return $this->academicLevels;
    }

    #[Override]
    public function getSchool(): ?SchoolInterface
    {
        if ($program = $this->getProgram()) {
            return $program->getSchool();
        }
        return null;
    }

    #[Override]
    public function getToken(): string
    {
        return $this->token;
    }

    #[Override]
    public function generateToken(): void
    {
        $random = random_bytes(128);

        // prepend id to avoid a conflict
        // and current time to prevent a conflict with regeneration
        $key = $this->getId() . microtime() . $random;

        // hash the string to give consistent length and URL safe characters
        $this->token = hash('sha256', $key);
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
            $administrator->addAdministeredCurriculumInventoryReport($this);
        }
    }

    #[Override]
    public function removeAdministrator(UserInterface $administrator): void
    {
        if ($this->administrators->contains($administrator)) {
            $this->administrators->removeElement($administrator);
            $administrator->removeAdministeredCurriculumInventoryReport($this);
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
    public function setSequenceBlocks(Collection $sequenceBlocks): void
    {
        $this->sequenceBlocks = new ArrayCollection();

        foreach ($sequenceBlocks as $sequenceBlock) {
            $this->addSequenceBlock($sequenceBlock);
        }
    }

    #[Override]
    public function addSequenceBlock(
        CurriculumInventorySequenceBlockInterface $sequenceBlock
    ): void {
        if (!$this->sequenceBlocks->contains($sequenceBlock)) {
            $this->sequenceBlocks->add($sequenceBlock);
        }
    }

    #[Override]
    public function removeSequenceBlock(
        CurriculumInventorySequenceBlockInterface $sequenceBlock
    ): void {
        $this->sequenceBlocks->removeElement($sequenceBlock);
    }

    #[Override]
    public function getSequenceBlocks(): Collection
    {
        return $this->sequenceBlocks;
    }

    #[Override]
    public function __toString(): string
    {
        return isset($this->id) ? (string) $this->id : '';
    }
}
