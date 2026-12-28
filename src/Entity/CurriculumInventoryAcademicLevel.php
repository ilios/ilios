<?php

declare(strict_types=1);

namespace App\Entity;

use App\Attributes as IA;
use App\Repository\CurriculumInventoryAcademicLevelRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Override;
use SortDirection;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Table(name: 'curriculum_inventory_academic_level')]
#[ORM\UniqueConstraint(name: 'report_id_level', columns: ['report_id', 'level'])]
#[ORM\Index(columns: ['report_id'], name: 'IDX_B4D3296D4BD2A4C0')]
#[ORM\Entity(repositoryClass: CurriculumInventoryAcademicLevelRepository::class)]
#[IA\Entity]
class CurriculumInventoryAcademicLevel implements CurriculumInventoryAcademicLevelInterface
{
    #[ORM\Id]
    #[ORM\Column(name: 'academic_level_id', type: 'integer')]
    #[ORM\GeneratedValue(strategy: 'AUTO')]
    #[IA\Expose]
    #[IA\Type('integer')]
    #[IA\OnlyReadable]
    #[Assert\Type(type: 'integer')]
    protected ?int $id;

    #[ORM\Column(type: 'string', length: 50)]
    #[IA\Expose]
    #[IA\Type('string')]
    #[Assert\NotBlank]
    #[Assert\Type(type: 'string')]
    #[Assert\Length(min: 1, max: 50)]
    protected string $name;

    #[ORM\Column(name: 'description', type: 'text', nullable: true)]
    #[IA\Expose]
    #[IA\Type('string')]
    #[Assert\Type(type: 'string')]
    #[Assert\Length(max: 65000)]
    protected ?string $description = null;

    #[ORM\Column(name: 'level', type: 'integer')]
    #[IA\Expose]
    #[IA\Type('integer')]
    #[Assert\NotBlank]
    #[Assert\Type(type: 'integer')]
    protected int $level;

    #[ORM\ManyToOne(targetEntity: CurriculumInventoryReport::class, inversedBy: 'academicLevels')]
    #[ORM\JoinColumn(name: 'report_id', referencedColumnName: 'report_id', onDelete: 'cascade')]
    #[IA\Expose]
    #[IA\Type('entity')]
    protected CurriculumInventoryReportInterface $report;

    #[ORM\OneToMany(mappedBy: 'startingAcademicLevel', targetEntity: CurriculumInventorySequenceBlock::class)]
    #[ORM\OrderBy(['id' => SortDirection::Ascending])]
    #[IA\Expose]
    #[IA\Type(IA\Type::ENTITY_COLLECTION)]
    protected Collection $startingSequenceBlocks;

    #[ORM\OneToMany(mappedBy: 'endingAcademicLevel', targetEntity: CurriculumInventorySequenceBlock::class)]
    #[ORM\OrderBy(['id' => SortDirection::Ascending])]
    #[IA\Expose]
    #[IA\Type(IA\Type::ENTITY_COLLECTION)]
    protected Collection $endingSequenceBlocks;

    public function __construct()
    {
        $this->startingSequenceBlocks = new ArrayCollection();
        $this->endingSequenceBlocks = new ArrayCollection();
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
    public function setReport(CurriculumInventoryReportInterface $report): void
    {
        $this->report = $report;
    }

    #[Override]
    public function getReport(): CurriculumInventoryReportInterface
    {
        return $this->report;
    }

    #[Override]
    public function setStartingSequenceBlocks(Collection $sequenceBlocks): void
    {
        $this->startingSequenceBlocks = new ArrayCollection();

        foreach ($sequenceBlocks as $sequenceBlock) {
            $this->addStartingSequenceBlock($sequenceBlock);
        }
    }

    #[Override]
    public function addStartingSequenceBlock(
        CurriculumInventorySequenceBlockInterface $sequenceBlock
    ): void {
        if (!$this->startingSequenceBlocks->contains($sequenceBlock)) {
            $this->startingSequenceBlocks->add($sequenceBlock);
        }
    }

    #[Override]
    public function removeStartingSequenceBlock(
        CurriculumInventorySequenceBlockInterface $sequenceBlock
    ): void {
        $this->startingSequenceBlocks->removeElement($sequenceBlock);
    }

    #[Override]
    public function getStartingSequenceBlocks(): Collection
    {
        return $this->startingSequenceBlocks;
    }

    #[Override]
    public function setEndingSequenceBlocks(Collection $sequenceBlocks): void
    {
        $this->startingSequenceBlocks = new ArrayCollection();

        foreach ($sequenceBlocks as $sequenceBlock) {
            $this->addEndingSequenceBlock($sequenceBlock);
        }
    }

    #[Override]
    public function addEndingSequenceBlock(
        CurriculumInventorySequenceBlockInterface $sequenceBlock
    ): void {
        if (!$this->endingSequenceBlocks->contains($sequenceBlock)) {
            $this->endingSequenceBlocks->add($sequenceBlock);
        }
    }

    #[Override]
    public function removeEndingSequenceBlock(
        CurriculumInventorySequenceBlockInterface $sequenceBlock
    ): void {
        $this->endingSequenceBlocks->removeElement($sequenceBlock);
    }

    #[Override]
    public function getEndingSequenceBlocks(): Collection
    {
        return $this->endingSequenceBlocks;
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
    public function __toString(): string
    {
        return isset($this->id) ? (string) $this->id : '';
    }
}
