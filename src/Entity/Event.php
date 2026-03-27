<?php



namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use App\Repository\EventRepository;
use Doctrine\Common\Collections\Collection;
use Doctrine\Common\Collections\ArrayCollection;
use Symfony\Component\Validator\Constraints as Assert;


#[ORM\Entity(repositoryClass: EventRepository::class)]
class Event
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $image = null;

    #[ORM\Column(length: 255)]
    private ?string $title = null;

    #[ORM\ManyToMany(targetEntity: Category::class)]
    #[ORM\JoinTable(name: "event_category")]
    #[Assert\Count(
    max: 2,
    maxMessage: 'Vous ne pouvez sélectionner que 2 catégories maximum.'
)]
    private Collection $categories;

#[ORM\Column(type: 'string', length: 255, nullable: true)]
private ?string $nom = null;

    #[ORM\Column(type: "text", nullable: true)]
    private ?string $description = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $authorName = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $socialLink = null;

    public function __construct()
    {
        $this->categories = new ArrayCollection();
    }

    public function getId(): ?int { return $this->id; }

public function getNom(): ?string
{
    return $this->nom;
}

public function setNom(string $nom): self
{
    $this->nom = $nom;
    return $this;
}

    public function getImage(): ?string { return $this->image; }
    public function setImage(?string $image): static
    {
        $this->image = $image;
        return $this;
    }

    public function getTitle(): ?string { return $this->title; }
    public function setTitle(string $title): static
    {
        $this->title = $title;
        return $this;
    }

    public function getCategories(): Collection { return $this->categories; }
    public function addCategory(Category $category): static
    {
        if (!$this->categories->contains($category) && count($this->categories) < 2) {
            $this->categories[] = $category;
        }
        return $this;
    }
    public function removeCategory(Category $category): static
    {
        $this->categories->removeElement($category);
        return $this;
    }

    public function getDescription(): ?string { return $this->description; }
    public function setDescription(?string $description): static
    {
        $this->description = $description;
        return $this;
    }

    public function getAuthorName(): ?string { return $this->authorName; }
    public function setAuthorName(?string $authorName): static
    {
        $this->authorName = $authorName;
        return $this;
    }

    public function getSocialLink(): ?string { return $this->socialLink; }
    public function setSocialLink(?string $socialLink): static
    {
        $this->socialLink = $socialLink;
        return $this;
    }
    
}



