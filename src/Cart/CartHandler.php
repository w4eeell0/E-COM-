<?php
 
namespace App\Cart;
 
use App\Entity\Cart;
use App\Entity\CartItem;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
 
class CartHandler
{
    public function __construct(
        #[Autowire(service: SessionCart::class)]
        private readonly CartInterface $strategy
    ) {}
 
    public function handle(Cart $cart, CartItem $item): Cart
    {
        return $this->strategy->add($item, $cart);
    }
 
    public function removeItem(Cart $cart, CartItem $item): Cart
    {
        return $this->strategy->remove($item, $cart);
    }
 
    public function getCart(string $identifier): Cart
    {
        return $this->strategy->getCart($identifier);
    }
 
    public function clear(string $identifier): void
    {
        $this->strategy->clearCart($identifier);
    }
}