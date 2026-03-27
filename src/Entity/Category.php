<?php

namespace App\Entity;

use App\Repository\CategoryRepository;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

#[ORM\Entity(repositoryClass: CategoryRepository::class)]
class Category
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $interface;
    
    
    #[ORM\Column(length: 255)]
    private ?string $name = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getInterface(): ?string
    {
        return $this->interface;
    }

    public function setInterface(string $interface): static
    {
        $this->interface = $interface;

        return $this;
    }

    #[ORM\OneToMany(mappedBy: 'category', targetEntity: Product::class)]
private Collection $products;

public function __construct()
{
    $this->products = new ArrayCollection();
}

/**
 * @return Collection|Product[]
 */

 
public function getProducts(): Collection
{
    return $this->products;
}

public function addProduct(Product $product): static
{
    if (!$this->products->contains($product)) {
        $this->products->add($product);
        $product->setCategorie($this);
    }

    return $this;
}

public function removeProduct(Product $product): static
{
    if ($this->products->removeElement($product)) {
        // set the owning side to null (unless already changed)
        if ($product->getCategorie() === $this) {
            $product->setCategorie(null);
        }
    }

    return $this;
}

public function getName(): ?string
{
    return $this->name;
}

public function setName(string $name): static
{
    $this->name = $name;
    return $this;
}

}


