<?php
    declare(strict_types=1);
namespace App\Entity;
use App\Enum\TaskStatus;
use App\Repository\TaskRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;


#[ORM\Entity(repositoryClass: TaskRepository::class)]

#[ORM\Table(name: 'task')]
#[ORM\Index(name: 'idx_task_owner_id', columns: ['owner_id', 'id'])]
class Task

{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;


    #[ORM\Column(length: 200)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 200)]
    private string $title = '';

    #[ORM\Column(length: 20, enumType: TaskStatus::class)]
    private TaskStatus $status = TaskStatus::Todo;

    #[ORM\ManyToOne(targetEntity: User::class)]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull]
    private ?User $owner = null;


    #[ORM\Column]
    private \DateTimeImmutable $createdAt;


    public function __construct()
    {
    $this->createdAt = new \DateTimeImmutable('now',
    new \DateTimeZone('UTC'));
    }

    public function getId(): ?int { return $this->id; }
    public function getTitle(): string { return $this->title; }
    public function getStatus(): TaskStatus { return $this->status; }
    public function getOwner(): ?User { return $this->owner; }
    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }


    public function setTitle(string $title): self
    {
        $title = trim($title);
        if ($title === '' || mb_strlen($title) > 200) {
        throw new \InvalidArgumentException('Invalid task title.');
            }
    $this->title = $title;
    return $this;
}


public function setOwner(User $owner): self
{
    if ($this->owner !== null && $this->owner !== $owner) {
    throw new \DomainException('Task ownership is immutable.');
}
        $this->owner = $owner;
        return $this;
}


public function complete(): void
    {
        $this->status = TaskStatus::Done;
    }

    public function getStatusLabel(): string
{
return $this->status->value;
}
}