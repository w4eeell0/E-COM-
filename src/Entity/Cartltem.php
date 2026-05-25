<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

class CartItem
{
    private ?int $id = null;
    private ?Product $product = null;
    private ?float $price = null;
    private int $quantity = 1;

    public function getId(): ?int { return $this->id; }
    public function setId(?int $id): static { $this->id = $id; return $this; }

    public function getProduct(): ?Product { return $this->product; }
    public function setProduct(?Product $product): static
    {
        $this->product = $product;
        if ($product !== null && $this->price === null) {
            $this->price = $product->getSellPrice();
        }
        return $this;
    }

    public function getPrice(): ?float { return $this->price; }
    public function setPrice(float $price): static { $this->price = $price; return $this; }

    public function getQuantity(): int { return $this->quantity; }
    public function setQuantity(int $quantity): static { $this->quantity = $quantity; return $this; }

    public function getSubtotal(): float
    {
        return ($this->price ?? 0) * $this->quantity;
    }
}