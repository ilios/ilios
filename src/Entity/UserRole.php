<?php

declare(strict_types=1);

namespace App\Entity;

use App\Attributes as IA;
use App\Repository\UserRoleRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Override;
use SortDirection;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Table(name: 'user_role')]
#[ORM\Entity(repositoryClass: UserRoleRepository::class)]
#[IA\Entity]
class UserRole implements UserRoleInterface
{
    #[ORM\Column(name: 'user_role_id', type: 'integer')]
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
    #[Assert\Length(min: 1, max: 60)]
    protected string $title;

    /**
     * Don't put users in the UserRole API it takes too long to load
     */
    #[ORM\ManyToMany(targetEntity: User::class, mappedBy: 'roles')]
    #[ORM\OrderBy(['id' => SortDirection::Ascending])]
    #[IA\Type(IA\Type::ENTITY_COLLECTION)]
    protected Collection $users;

    public function __construct()
    {
        $this->users = new ArrayCollection();
    }

    #[Override]
    public function addUser(UserInterface $user): void
    {
        if (!$this->users->contains($user)) {
            $this->users->add($user);
            $user->addRole($this);
        }
    }

    #[Override]
    public function removeUser(UserInterface $user): void
    {
        if ($this->users->contains($user)) {
            $this->users->removeElement($user);
            $user->removeRole($this);
        }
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
