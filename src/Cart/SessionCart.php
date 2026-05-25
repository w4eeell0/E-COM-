<?php
 
namespace App\Cart;
 
use App\Entity\Cart;
use App\Entity\CartItem;
use Symfony\Component\HttpFoundation\RequestStack;
 
class SessionCart implements CartInterface
{
    private const CART_KEY = 'cart';
 
    public function __construct(private readonly RequestStack $requestStack) {}
 
    private function getSession(): \Symfony\Component\HttpFoundation\Session\SessionInterface
    {
        return $this->requestStack->getSession();
    }
 
    public function getCart(string $identifier): Cart
    {
        $session = $this->getSession();
        $cart = $session->get(self::CART_KEY);
 
        if (!$cart instanceof Cart) {
            $cart = new Cart();
            $cart->setId((int) $identifier ?: 1);
        }
 
        return $cart;
    }
 
    public function add(CartItem $item, Cart $cart): Cart
    {
        $items = $cart->getCartItems();
 
        foreach ($items as $existingItem) {
            if ($existingItem->getProduct()->getId() === $item->getProduct()->getId()) {
                $existingItem->setQuantity($existingItem->getQuantity() + $item->getQuantity());
                $this->save($cart);
                return $cart;
            }
        }
 
        $cart->addCartItem($item);
        $this->save($cart);
        return $cart;
    }
 
    public function remove(CartItem $item, Cart $cart): Cart
    {
        $items = array_filter(
            $cart->getCartItems(),
            fn(CartItem $i) => $i->getProduct()->getId() !== $item->getProduct()->getId()
        );
 
        $cart->setCartItems(array_values($items));
        $this->save($cart);
        return $cart;
    }
 
    public function clearCart(string $identifier): void
    {
        $this->getSession()->remove(self::CART_KEY);
    }
 
    private function save(Cart $cart): void
    {
        $this->getSession()->set(self::CART_KEY, $cart);
    }
}