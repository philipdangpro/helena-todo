<?php

namespace App\Entity;

use App\Repository\TaskRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: TaskRepository::class)]
#[ORM\HasLifecycleCallbacks]
class Task
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private string $title;

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $description = null;

    #[ORM\Column(length: 255)]
    private string $status;

    //#[ORM\Column(type: 'smallint', options: ['default' => 0])]
    //private int $priority = 0;

    //#[ORM\Column(type: 'datetime', nullable: true)]
    //private ?\DateTimeInterface $dueDate = null;

    #[ORM\Column(type: 'datetime')]
    private \DateTimeInterface $createdAt;

    //#[ORM\Column(type: 'datetime')]
    //private \DateTimeInterface $updatedAt;

    /* =======================
       LIFECYCLE CALLBACKS
    ======================== */

    //#[ORM\PrePersist]
    //public function onCreate(): void
    //{
    //    $this->createdAt = new \DateTime();
    //    $this->updatedAt = new \DateTime();
    //}

    //#[ORM\PreUpdate]
    //public function onUpdate(): void
    //{
    //    $this->updatedAt = new \DateTime();
    //}

    /* =======================
       GETTERS / SETTERS
    ======================== */

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function setTitle(string $title): self
    {
        $this->title = $title;
        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): self
    {
        $this->description = $description;
        return $this;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function setStatus(?string $status): self
    {
        $this->status = $status;
        return $this;
    }

    public function getCreatedAt(): \DateTimeInterface
    {
        return $this->createdAt;
    }

    public function setCreatedAt(?\DateTimeInterface $createdAt): self
    {
        $this->createdAt = $createdAt;
        return $this;
    }
}
