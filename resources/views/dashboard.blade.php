@extends('layouts.app')

@section('title', 'Catalogue Produits')

@section('content')

    <x-header />

    <main class="max-w-[1600px] mx-auto px-6 py-8 pb-32">
        <div class="bg-white rounded-2xl shadow-sm p-4 mb-6">
            <div class="relative">
                <input type="text" id="productSearch" placeholder="Rechercher un produit..."
                    class="w-full pl-12 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-teal-500 text-gray-700">
                <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" fill="none"
                    stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm p-5 mb-6">
            <div class="flex items-center gap-4 overflow-x-auto pb-2">
                <span class="text-sm font-semibold text-gray-600 whitespace-nowrap border-r pr-4 mr-2">Catégories:</span>

                @php
                    // Définition des filtres en Français
                    // Note: la clé (ex: 'drinks') doit correspondre à ce que tu as en BDD
                    $myFilters = [
                        'all'    => 'Tous',
                        'drinks' => 'Boissons',
                        'snacks' => 'Snacks',
                        'food'   => 'Repas',
                        'other'  => 'Autres'
                    ];
                @endphp

                @foreach ($myFilters as $key => $label)
                    <button class="category-btn {{ $key === 'all' ? 'active bg-teal-500 text-white shadow-md' : 'bg-gray-100 text-gray-700' }} px-6 py-2 rounded-xl font-medium text-sm transition-all hover:bg-teal-500 hover:text-white whitespace-nowrap"
                        data-category="{{ $key }}">
                        {{ $label }}
                    </button>
                @endforeach
            </div>
        </div>

        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Catalogue des produits</h2>
            <div class="flex items-center gap-2 bg-gray-100 px-4 py-1.5 rounded-full">
                <span id="itemCount" class="font-bold text-teal-600">{{ count($products) }}</span>
                <span id="itemLabel" class="text-sm text-gray-600 font-medium">{{ count($products) > 1 ? 'Articles' : 'Article' }}</span>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6" id="productGrid">
            @foreach ($products as $product)
                @php
                    $id    = data_get($product, 'id');
                    $name  = data_get($product, 'name', 'Produit sans nom');
                    // On s'assure que la catégorie est en minuscule pour le filtre JS
                    $cat   = strtolower(data_get($product, 'category', 'other'));
                    $price = data_get($product, 'price', 0);
                    $stock = data_get($product, 'stock', 0);
                    $img   = data_get($product, 'image_url', 'https://via.placeholder.com/400x300?text=Image+Indisponible');
                @endphp

                <div class="product-card bg-white rounded-2xl overflow-hidden shadow-sm border border-gray-100 transition-all hover:shadow-lg hover:-translate-y-1"
                    data-category="{{ $cat }}"
                    data-name="{{ strtolower($name) }}">

                    <div class="relative h-64 bg-gray-50 overflow-hidden">
                        @if ($stock <= 0)
                            <div class="absolute inset-0 bg-black/60 flex items-center justify-center z-10">
                                <p class="text-white text-xl font-bold tracking-widest uppercase">Rupture</p>
                            </div>
                        @endif
                        <img src="{{ $img }}" alt="{{ $name }}" class="w-full h-full object-cover {{ $stock <= 0 ? 'opacity-40' : '' }}">
                    </div>

                    <div class="p-5">
                        <h3 class="text-base font-semibold text-gray-800 mb-3 h-12 overflow-hidden">{{ $name }}</h3>
                        <div class="flex items-end justify-between mb-4">
                            <p class="text-2xl font-bold text-teal-600">{{ number_format($price, 2, ',', ' ') }} XAF</p>
                            <p class="text-xs text-gray-400 uppercase font-bold">Stock:
                                <span class="{{ $stock <= 3 ? 'text-red-500' : 'text-gray-800' }}">{{ $stock }}</span>
                            </p>
                        </div>

                        <button onclick="addToCart({{ $id }}, '{{ addslashes($name) }}', {{ $price }}, {{ $stock }}, '{{ $img }}')"
                            class="w-full py-3 bg-teal-500 text-white font-bold rounded-xl hover:bg-teal-600 transition-all disabled:bg-gray-200 disabled:text-gray-400"
                            {{ $stock <= 0 ? 'disabled' : '' }}>
                            {{ $stock <= 0 ? 'Indisponible' : 'Ajouter au panier' }}
                        </button>
                    </div>
                </div>
            @endforeach
        </div>

        <div id="emptyState" class="hidden text-center py-24 bg-white rounded-3xl shadow-sm border border-dashed border-gray-200">
            <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <h3 class="text-xl font-bold text-gray-500">Aucun produit trouvé</h3>
            <p class="text-gray-400">Essayez une autre recherche ou changez de catégorie.</p>
        </div>
    </main>

    <div id="cartButton" class="fixed bottom-8 right-8 z-50 hidden">
        <button onclick="window.location.href='{{ route('cart.review') }}'"
            class="bg-teal-600 hover:bg-teal-700 text-white font-bold px-8 py-4 rounded-full shadow-2xl transition-all flex items-center gap-3">
            <div class="relative">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                </svg>
                <span id="cartCountBadge" class="absolute -top-3 -right-3 bg-red-500 text-white text-[10px] font-bold w-5 h-5 rounded-full flex items-center justify-center border-2 border-teal-600">0</span>
            </div>
            <span>Voir mon panier</span>
        </button>
    </div>
@endsection

@push('scripts')
<script>
    let cart = JSON.parse(localStorage.getItem('cart')) || [];

    function updateCartDisplay() {
        const cartCount = cart.reduce((sum, item) => sum + item.quantity, 0);
        const btn = document.getElementById('cartButton');
        const badge = document.getElementById('cartCountBadge');

        if (badge) badge.textContent = cartCount;

        if (cartCount > 0) {
            btn.classList.remove('hidden');
            btn.classList.add('flex');
        } else {
            btn.classList.add('hidden');
        }
    }

    function addToCart(id, name, price, maxStock, image) {
        let item = cart.find(i => i.id === id);
        if (item) {
            if (item.quantity < maxStock) {
                item.quantity++;
            } else {
                alert("Stock maximum atteint !");
                return;
            }
        } else {
            cart.push({ id, name, price, quantity: 1, maxStock, image });
        }
        localStorage.setItem('cart', JSON.stringify(cart));
        updateCartDisplay();
    }

    // --- FILTRAGE UNIFIÉ ---
    function filterProducts() {
        const term = document.getElementById('productSearch').value.toLowerCase().trim();
        const activeBtn = document.querySelector('.category-btn.active');
        const selectedCat = activeBtn ? activeBtn.getAttribute('data-category') : 'all';

        const cards = document.querySelectorAll('.product-card');
        let visibleCount = 0;

        cards.forEach(card => {
            const cardName = card.getAttribute('data-name');
            const cardCat = card.getAttribute('data-category');

            const matchSearch = cardName.includes(term);
            const matchCat = (selectedCat === 'all' || cardCat === selectedCat);

            if (matchSearch && matchCat) {
                card.style.display = 'block';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });

        // Mise à jour de l'interface
        document.getElementById('itemCount').textContent = visibleCount;
        document.getElementById('itemLabel').textContent = visibleCount > 1 ? 'Articles' : 'Article';

        const grid = document.getElementById('productGrid');
        const empty = document.getElementById('emptyState');

        if (visibleCount === 0) {
            grid.classList.add('hidden');
            empty.classList.remove('hidden');
        } else {
            grid.classList.remove('hidden');
            grid.classList.add('grid');
            empty.classList.add('hidden');
        }
    }

    // Événements
    document.querySelectorAll('.category-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.category-btn').forEach(b => {
                b.classList.remove('active', 'bg-teal-500', 'text-white', 'shadow-md');
                b.classList.add('bg-gray-100', 'text-gray-700');
            });
            this.classList.add('active', 'bg-teal-500', 'text-white', 'shadow-md');
            this.classList.remove('bg-gray-100', 'text-gray-700');
            filterProducts();
        });
    });

    document.getElementById('productSearch').addEventListener('input', filterProducts);

    // Initialisation
    updateCartDisplay();
</script>
@endpush
