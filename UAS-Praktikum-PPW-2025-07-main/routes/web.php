<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'message' => 'REST API Marketplace Produk Digital',
        'description' => 'Tugas Kuliah - Backend Engineering Project',
        'version' => '1.0.0',
        'author' => 'Student Project',
        'documentation' => [
            'file' => 'API_DOCUMENTATION.md',
            'postman' => 'POSTMAN_COLLECTION.md',
        ],
        'features' => [
            'Authentication' => 'Laravel Sanctum (Token-based)',
            'Products Management' => 'CRUD operations for digital products',
            'Orders Management' => 'Create and view orders with automatic price calculation',
        ],
        'endpoints' => [
            'base_url' => url('/api'),
            'authentication' => [
                'POST /api/register' => 'Register new user',
                'POST /api/login' => 'Login and get access token',
                'POST /api/logout' => 'Logout (authenticated)',
            ],
            'products' => [
                'GET /api/products' => 'Get all products (public)',
                'GET /api/products/{id}' => 'Get product by ID (public)',
                'POST /api/products' => 'Create product (authenticated)',
                'PUT /api/products/{id}' => 'Update product (authenticated)',
                'DELETE /api/products/{id}' => 'Delete product (authenticated)',
            ],
            'orders' => [
                'GET /api/orders' => 'Get user orders (authenticated)',
                'POST /api/orders' => 'Create new order (authenticated)',
            ],
        ],
        'tech_stack' => [
            'Framework' => 'Laravel ' . app()->version(),
            'Database' => 'MySQL',
            'Authentication' => 'Laravel Sanctum',
            'API Type' => 'RESTful JSON API',
        ],
        'status' => 'Active',
        'database_status' => 'Connected',
    ], 200, [], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
});
