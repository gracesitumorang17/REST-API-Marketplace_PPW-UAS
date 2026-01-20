<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'Premium UI Kit',
                'description' => 'A comprehensive UI kit with over 100 components for modern web applications. Includes buttons, forms, cards, and more.',
                'price' => 49.99,
                'file_url' => 'https://example.com/files/premium-ui-kit.zip',
            ],
            [
                'name' => 'React Dashboard Template',
                'description' => 'Professional dashboard template built with React and Material-UI. Perfect for admin panels and data visualization.',
                'price' => 79.99,
                'file_url' => 'https://example.com/files/react-dashboard.zip',
            ],
            [
                'name' => 'WordPress Theme - Business',
                'description' => 'Responsive WordPress theme ideal for business and corporate websites. Includes page builder and custom widgets.',
                'price' => 59.99,
                'file_url' => 'https://example.com/files/wp-business-theme.zip',
            ],
            [
                'name' => 'Laravel E-commerce Starter',
                'description' => 'Complete e-commerce solution built with Laravel. Includes cart, checkout, payment integration, and admin panel.',
                'price' => 149.99,
                'file_url' => 'https://example.com/files/laravel-ecommerce.zip',
            ],
            [
                'name' => 'Mobile App Design Kit',
                'description' => 'Modern mobile app design kit for iOS and Android. Contains 50+ screens in Figma format.',
                'price' => 39.99,
                'file_url' => 'https://example.com/files/mobile-design-kit.fig',
            ],
            [
                'name' => 'Vue.js Admin Dashboard',
                'description' => 'Clean and modern admin dashboard built with Vue.js 3 and Tailwind CSS. Fully responsive and customizable.',
                'price' => 69.99,
                'file_url' => 'https://example.com/files/vue-admin.zip',
            ],
            [
                'name' => 'Icon Pack - 1000+ Icons',
                'description' => 'Professional icon pack with over 1000 icons in multiple formats (SVG, PNG, AI). Perfect for any project.',
                'price' => 29.99,
                'file_url' => 'https://example.com/files/icon-pack-1000.zip',
            ],
            [
                'name' => 'Next.js Landing Page Template',
                'description' => 'High-converting landing page template built with Next.js and Tailwind CSS. SEO optimized and fast.',
                'price' => 44.99,
                'file_url' => 'https://example.com/files/nextjs-landing.zip',
            ],
            [
                'name' => 'Angular SaaS Template',
                'description' => 'Complete SaaS application template built with Angular. Includes authentication, billing, and user management.',
                'price' => 129.99,
                'file_url' => 'https://example.com/files/angular-saas.zip',
            ],
            [
                'name' => 'Photography Portfolio Theme',
                'description' => 'Elegant portfolio theme for photographers and creative professionals. Includes gallery and lightbox features.',
                'price' => 49.99,
                'file_url' => 'https://example.com/files/photo-portfolio.zip',
            ],
            [
                'name' => 'Bootstrap 5 Components Library',
                'description' => 'Extended Bootstrap 5 components library with custom designs and additional utilities.',
                'price' => 34.99,
                'file_url' => 'https://example.com/files/bootstrap5-components.zip',
            ],
            [
                'name' => 'REST API Documentation Template',
                'description' => 'Beautiful API documentation template with code examples and interactive testing features.',
                'price' => 24.99,
                'file_url' => 'https://example.com/files/api-docs-template.zip',
            ],
            [
                'name' => 'E-learning Platform Template',
                'description' => 'Complete e-learning platform with course management, video player, and student tracking.',
                'price' => 199.99,
                'file_url' => 'https://example.com/files/elearning-platform.zip',
            ],
            [
                'name' => 'Social Media Dashboard',
                'description' => 'Social media management dashboard with analytics, post scheduling, and multi-account support.',
                'price' => 89.99,
                'file_url' => 'https://example.com/files/social-dashboard.zip',
            ],
            [
                'name' => 'Email Template Pack',
                'description' => 'Professional email templates for marketing and transactional emails. Compatible with all major email clients.',
                'price' => 19.99,
                'file_url' => 'https://example.com/files/email-templates.zip',
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
