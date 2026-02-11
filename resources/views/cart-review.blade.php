@extends('layouts.app')

@section('title', 'Révision du Panier')

@section('content')
<div class="min-h-screen bg-gray-100">
    <div class="bg-white border-b-4 border-teal-500 shadow-sm">
        <div class="max-w-[1400px] mx-auto px-6 py-6 flex items-center justify-between">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-2 text-gray-700 hover:text-teal-600 font-medium transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                Retour au Catalogue
            </a>
            <h1 class="text-2xl font-bold text-gray-800">Validation de la Vente</h1>
            <div class="w-32"></div>
        </div>
    </div>

    <div class="max-w-[1400px] mx-auto px-6 py-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2">
                <div class="bg-white rounded-2xl shadow-sm p-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-6 border-b pb-4">Articles (<span id="itemsCount">0</span>)</h2>
                    <div id="cartItemsList" class="space-y-4"></div>
                    <div id="emptyCart" class="hidden text-center py-12">
                        <svg class="w-24 h-24 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        <p class="text-gray-500 text-lg mb-4">Votre panier est vide</p>
                        <a href="{{ route('dashboard') }}" class="inline-block px-6 py-3 bg-teal-500 text-white font-semibold rounded-lg hover:bg-teal-600 transition-colors">Commencer les achats</a>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl shadow-sm border-2 border-teal-500 p-6 sticky top-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-6">Résumé de la transaction</h2>
                    <div class="space-y-4">
                        <div class="flex justify-between text-gray-700">
                            <span>Sous-total HT :</span>
                            <span class="font-semibold" id="subtotalHT">0 XAF</span>
                        </div>
                        <div class="border-t pt-4">
                            <label class="block text-gray-700 mb-2 font-medium">Remise (%)</label>
                            <input type="number" id="discountInput" min="0" max="100" value="0" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 outline-none" oninput="updateTotals()">
                        </div>
                        <div class="flex justify-between text-gray-700 italic">
                            <span>Après remise :</span>
                            <span class="font-semibold" id="afterDiscount">0 XAF</span>
                        </div>
                        <div class="flex justify-between text-gray-700 pb-4">
                            <span>TVA (20%) :</span>
                            <span class="font-semibold" id="tax">0 XAF</span>
                        </div>
                        <div class="border-t pt-4 flex justify-between text-xl font-bold">
                            <span class="text-gray-800">TOTAL TTC :</span>
                            <span class="text-teal-600" id="grandTotal">0 XAF</span>
                        </div>
                    </div>
                    <div class="mt-6 space-y-3">
                        <button id="validatePaymentBtn" onclick="openPaymentModal()" class="w-full py-4 bg-teal-500 hover:bg-teal-600 text-white font-bold rounded-xl transition-all shadow-md flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                            Valider le Paiement
                        </button>
                        <button onclick="cancelSale()" class="w-full py-4 bg-white text-red-600 font-bold rounded-xl border-2 border-red-100 hover:bg-red-50 transition-all flex items-center justify-center gap-2">
                            Annuler la vente
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="paymentModal" class="fixed inset-0 bg-black/50 hidden z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full overflow-hidden">
        <div class="bg-teal-500 text-white p-6 flex justify-between">
            <h2 class="text-xl font-bold">Méthode de Paiement</h2>
            <button onclick="closePaymentModal()">&times;</button>
        </div>
        <div class="p-6">
            <div class="bg-gray-50 rounded-xl p-4 mb-6 text-center">
                <p class="text-sm text-gray-600">Montant à encaisser</p>
                <p class="text-3xl font-bold text-teal-600" id="modalTotal">0 XAF</p>
            </div>
            <div class="space-y-3">
                <button onclick="selectPaymentMethod('cash')" class="payment-option w-full p-4 border-2 border-gray-200 rounded-xl hover:border-teal-500 transition-all flex items-center gap-4">
                    <span class="font-semibold text-gray-800">Espèces</span>
                </button>
                <button onclick="selectPaymentMethod('card')" class="payment-option w-full p-4 border-2 border-gray-200 rounded-xl hover:border-teal-500 transition-all flex items-center gap-4">
                    <span class="font-semibold text-gray-800">Carte Bancaire</span>
                </button>
                <button onclick="selectPaymentMethod('mobile')" class="payment-option w-full p-4 border-2 border-gray-200 rounded-xl hover:border-teal-500 transition-all flex items-center gap-4">
                    <span class="font-semibold text-gray-800">Mobile Money (Airtel/MTN)</span>
                </button>
            </div>
            <button id="confirmPaymentBtn" onclick="confirmPayment()" disabled class="w-full mt-6 py-4 bg-gray-300 text-gray-500 font-bold rounded-xl cursor-not-allowed">
                Confirmer l'Encaissement
            </button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    let selectedPaymentMethod = null;

    function renderCart() {
        const cartItemsList = document.getElementById('cartItemsList');
        const itemsCount = document.getElementById('itemsCount');

        if (cart.length === 0) {
            document.getElementById('emptyCart').classList.remove('hidden');
            cartItemsList.innerHTML = '';
            itemsCount.textContent = 0;
            return;
        }

        itemsCount.textContent = cart.length;
        cartItemsList.innerHTML = cart.map(item => `
            <div class="flex items-center gap-6 p-5 bg-gray-50 rounded-xl hover:bg-gray-100 transition-colors">
                <img src="${item.image || '/images/default-product.png'}" class="w-20 h-20 object-cover rounded-lg">
                <div class="flex-1">
                    <h3 class="text-lg font-semibold text-gray-800">${item.name}</h3>
                    <p class="text-gray-600 font-bold text-teal-600">${item.price.toLocaleString()} XAF</p>
                </div>
                <div class="flex items-center gap-3 bg-white rounded-lg px-3 py-2 shadow-sm border">
                    <button onclick="decreaseQuantity(${item.id})" class="text-teal-600 font-bold px-2">-</button>
                    <span class="text-lg font-semibold w-6 text-center">${item.quantity}</span>
                    <button onclick="increaseQuantity(${item.id})" class="text-teal-600 font-bold px-2">+</button>
                </div>
                <p class="text-lg font-bold text-gray-800 w-32 text-right">${(item.price * item.quantity).toLocaleString()} XAF</p>
                <button onclick="removeFromCart(${item.id})" class="text-red-400 hover:text-red-600 ml-4">&times;</button>
            </div>
        `).join('');
        updateTotals();
    }

    function updateTotals() {
        const subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
        const discount = parseFloat(document.getElementById('discountInput').value) || 0;
        const afterDiscount = subtotal * (1 - discount / 100);
        const tax = afterDiscount * 0.20;
        const total = afterDiscount + tax;

        document.getElementById('subtotalHT').textContent = `${subtotal.toLocaleString()} XAF`;
        document.getElementById('afterDiscount').textContent = `${afterDiscount.toLocaleString()} XAF`;
        document.getElementById('tax').textContent = `${tax.toLocaleString()} XAF`;
        document.getElementById('grandTotal').textContent = `${total.toLocaleString()} XAF`;
        document.getElementById('modalTotal').textContent = `${total.toLocaleString()} XAF`;
    }

    function increaseQuantity(id) {
        const item = cart.find(i => i.id === id);
        if (item && item.quantity < item.stock) {
            item.quantity++;
            localStorage.setItem('cart', JSON.stringify(cart));
            renderCart();
        } else if (item) {
            alert('Stock insuffisant pour cet article.');
        }
    }

    function decreaseQuantity(id) {
        const item = cart.find(i => i.id === id);
        if (item && item.quantity > 1) {
            item.quantity--;
        } else {
            cart = cart.filter(i => i.id !== id);
        }
        localStorage.setItem('cart', JSON.stringify(cart));
        renderCart();
    }

    function removeFromCart(id) {
        cart = cart.filter(item => item.id !== id);
        localStorage.setItem('cart', JSON.stringify(cart));
        renderCart();
    }

    function openPaymentModal() {
        if (cart.length === 0) return alert('Panier vide');
        document.getElementById('paymentModal').classList.remove('hidden');
    }

    function closePaymentModal() {
        document.getElementById('paymentModal').classList.add('hidden');
    }

    function selectPaymentMethod(method) {
        selectedPaymentMethod = method;
        document.querySelectorAll('.payment-option').forEach(opt => opt.classList.remove('border-teal-500', 'bg-teal-50'));
        event.currentTarget.classList.add('border-teal-500', 'bg-teal-50');
        const btn = document.getElementById('confirmPaymentBtn');
        btn.disabled = false;
        btn.classList.replace('bg-gray-300', 'bg-teal-500');
        btn.classList.replace('text-gray-500', 'text-white');
        btn.classList.replace('cursor-not-allowed', 'cursor-pointer');
    }

    async function confirmPayment() {
        const btn = document.getElementById('confirmPaymentBtn');
        const originalText = btn.textContent;
        btn.disabled = true;
        btn.textContent = "Veuillez patienter...";

        try {
            const response = await fetch("{{ route('checkout.process') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({
                    items: cart,
                    paymentMethod: selectedPaymentMethod,
                    discount: parseFloat(document.getElementById('discountInput').value) || 0
                })
            });

            const result = await response.json();

            if (result.success) {
                // IMPORTANT: On stocke la réponse complète du serveur
                localStorage.setItem('invoiceData', JSON.stringify(result.invoice));
                localStorage.removeItem('cart');
                window.location.href = '{{ route("invoice") }}';
            } else {
                alert(result.message);
                btn.disabled = false;
                btn.textContent = originalText;
            }
        } catch (error) {
            alert("Erreur réseau");
            btn.disabled = false;
            btn.textContent = originalText;
        }
    }

    function cancelSale() {
        if (confirm('Êtes-vous sûr de vouloir annuler cette vente ? Cette action sera enregistrée dans le rapport journalier.')) {
            // Create a canceled sale entry
            fetch("{{ route('checkout.cancel') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({
                    items: cart,
                    discount: parseFloat(document.getElementById('discountInput').value) || 0
                })
            }).then(response => response.json()).then(result => {
                if (result.success) {
                    localStorage.removeItem('cart');
                    window.location.href = '{{ route("dashboard") }}';
                } else {
                    alert('Erreur lors de l\'annulation: ' + result.message);
                }
            }).catch(error => {
                alert('Erreur réseau lors de l\'annulation');
            });
        }
    }

    document.addEventListener('DOMContentLoaded', renderCart);
</script>
@endpush
