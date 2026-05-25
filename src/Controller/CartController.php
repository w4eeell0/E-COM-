<?php
 
namespace App\Controller;
 
use App\Cart\CartHandler;
use App\Entity\CartItem;
use App\Repository\ProductRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
 
#[Route('/panier')]
class CartController extends AbstractController
{
    public function __construct(private readonly CartHandler $cartHandler) {}
 
    #[Route('', name: 'app_cart')]
    public function index(): Response
    {
        return $this->render('cart/index.html.twig');
    }
 
    #[Route('/ajouter/{id}', name: 'app_cart_add', methods: ['POST'], requirements: ['id' => '\d+'])]
    public function add(int $id, Request $request, ProductRepository $productRepository): Response
    {
        if (!$this->isCsrfTokenValid('add_to_cart', $request->request->get('_token'))) {
            $this->addFlash('error', 'Token CSRF invalide.');
            return $this->redirectToRoute('app_home');
        }
 
        $product = $productRepository->find($id);
        if (!$product) {
            throw $this->createNotFoundException('Produit introuvable.');
        }
 
        $quantity = max(1, (int) $request->request->get('quantity', 1));
 
        $cart = $this->cartHandler->getCart('session');
 
        $item = new CartItem();
        $item->setProduct($product);
        $item->setPrice($product->getSellPrice());
        $item->setQuantity($quantity);
 
        $this->cartHandler->handle($cart, $item);
 
        $this->addFlash('success', sprintf('"%s" ajouté au panier !', $product->getTitle()));
 
        return $this->redirectToRoute('app_cart');
    }
 
    #[Route('/supprimer/{id}', name: 'app_cart_remove', requirements: ['id' => '\d+'])]
    public function remove(int $id, ProductRepository $productRepository): Response
    {
        $product = $productRepository->find($id);
        if (!$product) {
            throw $this->createNotFoundException();
        }
 
        $cart = $this->cartHandler->getCart('session');
 
        $item = new CartItem();
        $item->setProduct($product);
 
        $this->cartHandler->removeItem($cart, $item);
 
        $this->addFlash('success', 'Produit retiré du panier.');
        return $this->redirectToRoute('app_cart');
    }
 
    #[Route('/vider', name: 'app_cart_clear')]
    public function clear(): Response
    {
        $this->cartHandler->clear('session');
        $this->addFlash('info', 'Panier vidé.');
        return $this->redirectToRoute('app_cart');
    }
}