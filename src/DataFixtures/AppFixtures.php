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
    private UserPasswordHasherInterface $passwordHasher;

    public function __construct(UserPasswordHasherInterface $passwordHasher)
    {
        $this->passwordHasher = $passwordHasher;
    }

    public function load(ObjectManager $manager): void
    {
        // 1. Create Default User (John Doe)
        $user = new User();
        $user->setEmail('john.doe@email.com');
        $user->setFullName('John Doe');
        $user->setPhone('+1 (555) 123-4567');
        $user->setAddress("123 Main Street, Apt 4B\nNew York, NY 10001\nUnited States");
        $hashedPassword = $this->passwordHasher->hashPassword($user, 'password123');
        $user->setPassword($hashedPassword);
        $manager->persist($user);

        // 2. Create Categories
        $categoriesData = [
            ['name' => 'Electronics', 'slug' => 'electronics', 'desc' => 'Headphones, speakers, gadgets and more'],
            ['name' => 'Fashion', 'slug' => 'fashion', 'desc' => 'Clothing, accessories and footwear'],
            ['name' => 'Home & Garden', 'slug' => 'home-garden', 'desc' => 'Furniture, decor and gardening tools'],
            ['name' => 'Sports & Fitness', 'slug' => 'sports', 'desc' => 'Workout gear, yoga mats and equipment'],
            ['name' => 'Books', 'slug' => 'books', 'desc' => 'Fiction, non-fiction and educational'],
            ['name' => 'Beauty & Health', 'slug' => 'beauty', 'desc' => 'Skincare, cosmetics and wellness'],
            ['name' => 'Toys & Games', 'slug' => 'toys', 'desc' => 'Fun for kids and family entertainment'],
            ['name' => 'Automotive', 'slug' => 'automotive', 'desc' => 'Car accessories and maintenance tools'],
            ['name' => 'Pet Supplies', 'slug' => 'pets', 'desc' => 'Food, toys and accessories for pets'],
        ];

        $categories = [];
        foreach ($categoriesData as $data) {
            $category = new Category();
            $category->setName($data['name']);
            $category->setSlug($data['slug']);
            $category->setDescription($data['desc']);
            $manager->persist($category);
            $categories[$data['slug']] = $category;
        }

        // 3. Create Products
        $productsData = [
            // Electronics
            [
                'name' => 'Wireless Headphones',
                'price' => 79.99,
                'image' => 'airbod.png',
                'sku' => 'WH-2024-001',
                'avail' => 'In Stock',
                'cat' => 'electronics',
                'desc' => 'Experience premium sound quality with our wireless headphones. Featuring advanced noise cancellation technology, comfortable over-ear design, and up to 30 hours of battery life. Perfect for music lovers, travelers, and professionals. The foldable design makes them easy to carry, while the premium materials ensure durability and long-lasting comfort.'
            ],
            [
                'name' => 'Bluetooth Speaker',
                'price' => 59.99,
                'image' => 'item.png',
                'sku' => 'BS-2024-005',
                'avail' => 'In Stock',
                'cat' => 'electronics',
                'desc' => 'Portable Bluetooth speaker with 360-degree sound. Water-resistant, 12-hour battery life, and powerful bass. Take your music anywhere.'
            ],
            [
                'name' => 'Smartphone Stand',
                'price' => 19.99,
                'image' => 'mouse.png',
                'sku' => 'SS-2024-007',
                'avail' => 'In Stock',
                'cat' => 'electronics',
                'desc' => 'Adjustable aluminum smartphone stand. Universal compatibility, non-slip base, perfect for hands-free video calls and desktop viewing.'
            ],
            [
                'name' => 'USB-C Cable 2m',
                'price' => 12.99,
                'image' => 'mouse.png',
                'sku' => 'UC-2024-008',
                'avail' => 'In Stock',
                'cat' => 'electronics',
                'desc' => 'Nylon braided USB-C to USB-C fast charging cable. 2 meters length, supports up to 60W power delivery, and high-speed data transfer.'
            ],
            [
                'name' => 'Wireless Mouse',
                'price' => 29.99,
                'image' => 'mouse.png',
                'sku' => 'WM-2024-009',
                'avail' => 'In Stock',
                'cat' => 'electronics',
                'desc' => 'Ergonomic wireless mouse with silent clicks. Adjustable DPI, long battery life, and compact size suitable for travel and office work.'
            ],
            [
                'name' => 'Mechanical Keyboard',
                'price' => 89.99,
                'image' => 'mouse.png',
                'sku' => 'MK-2024-010',
                'avail' => 'In Stock',
                'cat' => 'electronics',
                'desc' => 'Tenkeyless mechanical gaming keyboard with RGB backlighting. Tactile blue switches, durable build, and customizable lighting profiles.'
            ],
            [
                'name' => 'Webcam HD 1080p',
                'price' => 49.99,
                'image' => 'mouse.png',
                'sku' => 'WC-2024-011',
                'avail' => 'In Stock',
                'cat' => 'electronics',
                'desc' => 'Full HD 1080p webcam with built-in microphone. Low-light correction, plug-and-play setup, ideal for remote work, streaming, and online classes.'
            ],
            [
                'name' => 'Power Bank 20000mAh',
                'price' => 39.99,
                'image' => 'mouse.png',
                'sku' => 'PB-2024-012',
                'avail' => 'In Stock',
                'cat' => 'electronics',
                'desc' => 'High-capacity power bank. Features multiple USB output ports, fast charging technology, and LED display for power levels.'
            ],
            [
                'name' => 'Smart Watch Pro',
                'price' => 199.99,
                'image' => 'mouse.png',
                'sku' => 'SW-2024-013',
                'avail' => 'In Stock',
                'cat' => 'electronics',
                'desc' => 'Feature-rich smartwatch with heart rate monitoring, GPS tracking, sleep analysis, and notifications display. Up to 7 days battery life.'
            ],

            // Fashion
            [
                'name' => 'Classic Leather Jacket',
                'price' => 149.99,
                'image' => 'item.png',
                'sku' => 'LJ-2024-002',
                'avail' => 'In Stock',
                'cat' => 'fashion',
                'desc' => 'A timeless fashion piece, made from 100% genuine leather. Features premium zippers, comfortable inner lining, and multiple pockets. Perfect for smart-casual wear.'
            ],

            // Home & Garden
            [
                'name' => 'Smart Plant Sensor',
                'price' => 34.99,
                'image' => 'item.png',
                'sku' => 'PS-2024-003',
                'avail' => 'In Stock',
                'cat' => 'home-garden',
                'desc' => 'Monitor your plant\'s health effortlessly. Measures soil moisture, ambient temperature, sunlight, and fertilizer levels. Connects to your smartphone.'
            ],

            // Sports
            [
                'name' => 'Yoga Mat Premium',
                'price' => 29.99,
                'image' => 'item.png',
                'sku' => 'YM-2024-004',
                'avail' => 'In Stock',
                'cat' => 'sports',
                'desc' => 'Eco-friendly premium yoga mat. Extra thick for joint protection, non-slip textured surface, lightweight, and comes with a carrying strap.'
            ],

            // Books
            [
                'name' => 'Web Development Guide',
                'price' => 24.99,
                'image' => 'item.png',
                'sku' => 'WD-2024-006',
                'avail' => 'In Stock',
                'cat' => 'books',
                'desc' => 'The ultimate guide to modern web development. Covering HTML5, CSS3, ES6+ JavaScript, and popular frontend frameworks. Suitable for beginners and intermediates.'
            ],
        ];

        foreach ($productsData as $data) {
            $product = new Product();
            $product->setName($data['name']);
            $product->setPrice($data['price']);
            $product->setImage($data['image']);
            $product->setSku($data['sku']);
            $product->setAvailability($data['avail']);
            $product->setDescription($data['desc']);
            $product->setCategory($categories[$data['cat']]);
            $manager->persist($product);
        }

        $manager->flush();
    }
}
