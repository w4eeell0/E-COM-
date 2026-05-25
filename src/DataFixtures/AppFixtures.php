<?php
 
namespace App\DataFixtures;
 
use App\Entity\Category;
use App\Entity\Product;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
 
class AppFixtures extends Fixture
{
    public function __construct(private readonly UserPasswordHasherInterface $hasher) {}
 
    public function load(ObjectManager $manager): void
    {
        // Categories
        $categoriesData = [
            'Électronique', 'Informatique', 'Smartphones', 'Audio', 'Gaming', 'Photo & Vidéo',
        ];
 
        $categories = [];
        foreach ($categoriesData as $name) {
            $cat = new Category();
            $cat->setName($name);
            $manager->persist($cat);
            $categories[] = $cat;
        }
 
        // Products
        $products = [
            ['AirPods Pro Max', 549.99, 3],
            ['MacBook Air M3', 1299.99, 1],
            ['iPhone 15 Pro', 1199.99, 2],
            ['Sony WH-1000XM5', 349.99, 3],
            ['PS5 Pro', 699.99, 4],
            ['Canon EOS R50', 879.99, 5],
            ['Samsung 4K OLED 55"', 999.99, 0],
            ['Dell XPS 15', 1449.99, 1],
            ['Samsung Galaxy S25', 899.99, 2],
            ['Bose QC45', 279.99, 3],
            ['Nintendo Switch 2', 449.99, 4],
            ['Sony ZV-E10 II', 799.99, 5],
        ];
 
        foreach ($products as [$title, $price, $catIdx]) {
            $product = new Product();
            $product->setTitle($title);
            $product->setSellPrice($price);
            $product->setCategory($categories[$catIdx]);
            $manager->persist($product);
        }
 
        // Admin user
        $admin = new User();
        $admin->setEmail('admin@ecom.fr');
        $admin->setRoles(['ROLE_ADMIN']);
        $admin->setPassword($this->hasher->hashPassword($admin, 'admin123'));
        $manager->persist($admin);
 
        // Regular user
        $user = new User();
        $user->setEmail('user@ecom.fr');
        $user->setPassword($this->hasher->hashPassword($user, 'user123'));
        $manager->persist($user);
 
        $manager->flush();
    }
}