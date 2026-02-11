public function index()
{
    // On crée une liste manuelle (en dur) pour tester l'affichage
    $products = [
        (object)[
            'id' => 1,
            'name' => 'Jus d\'Orange Frais',
            'category' => 'Boisson',
            'price' => 2.50,
            'stock' => 10,
            'image_url' => 'https://images.unsplash.com/photo-1557800636-894a64c1696f?w=500'
        ],
        (object)[
            'id' => 2,
            'name' => 'Burger Maison',
            'category' => 'Nourriture',
            'price' => 12.00,
            'stock' => 5,
            'image_url' => 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=500'
        ],
        (object)[
            'id' => 3,
            'name' => 'Café Expresso',
            'category' => 'Boisson',
            'price' => 1.50,
            'stock' => 0, // Test rupture
            'image_url' => 'https://images.unsplash.com/photo-1510972527921-ce03766a1cf1?w=500'
        ]
    ];

    return view('dashboard', compact('products'));
}
