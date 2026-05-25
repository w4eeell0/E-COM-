<?php
 
namespace App\Controller;
 
use App\Repository\CategoryRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
 
class CategoryController extends AbstractController
{
    #[Route('/categories', name: 'app_browse_categories')]
    public function browse(CategoryRepository $categoryRepository): Response
    {
        return $this->render('category/browse.html.twig', [
            'categories' => $categoryRepository->findAll(),
        ]);
    }
 
    #[Route('/categories/{slug}', name: 'app_products_by_category')]
    public function productsByCategory(string $slug, CategoryRepository $categoryRepository): Response
    {
        $category = $categoryRepository->findOneBy(['slug' => $slug]);
 
        if (!$category) {
            throw $this->createNotFoundException('Catégorie introuvable.');
        }
 
        return $this->render('category/products.html.twig', [
            'category' => $category,
            'products' => $category->getProducts(),
        ]);
    }
}