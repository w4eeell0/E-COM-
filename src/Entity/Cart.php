<?php
 
namespace App\Entity;
 
class Cart
{
    private ?int $id = null;
    private \DateTimeImmutable $createdAt;
    /** @var CartItem[] */
    private array $cartItems = [];
 
    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
    }
 
    public function getId(): ?int { return $this->id; }
    public function setId(?int $id): static { $this->id = $id; return $this; }
 
    public function getCreatedAt(): \DateTimeImmutable { return $this->createdAt; }
 
    /** @return CartItem[] */
    public function getCartItems(): array { return $this->cartItems; }
    public function setCartItems(array $cartItems): static { $this->cartItems = $cartItems; return $this; }
 
    public function addCartItem(CartItem $item): static
    {
        $this->cartItems[] = $item;
        return $this;
    }
 
    public function total(): float
    {
        return array_sum(array_map(fn(CartItem $item) => $item->getSubtotal(), $this->cartItems));
    }
}