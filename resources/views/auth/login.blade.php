<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Point of Sale - Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</head>
<body class="min-h-screen bg-gradient-to-br from-teal-50 to-teal-100 flex items-center justify-center p-5" x-data="{ showModal: false }">
    <div class="w-full max-w-md text-center">
        <div class="mb-6">
            <div class="inline-block rounded-2xl shadow-lg">
                <svg width="80" height="80" viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect width="80" height="80" rx="16" fill="#17a2b8"/>
                    <path d="M25 35h30v20c0 2.761-2.239 5-5 5H30c-2.761 0-5-2.239-5-5V35z" fill="white"/>
                    <path d="M25 30c0-2.761 2.239-5 5-5h20c2.761 0 5 2.239 5 5v5H25v-5z" fill="white"/>
                    <rect x="30" y="28" width="20" height="3" rx="1.5" fill="#17a2b8"/>
                </svg>
            </div>
        </div>

        <h1 class="text-3xl font-semibold text-gray-800 mb-2">Point of Sale</h1>
        <p class="text-gray-600 mb-8">Professional POS System</p>

        <div class="bg-white rounded-2xl shadow-xl p-10 mb-6">
            <form method="POST" action="{{ route('login') }}" class="space-y-6">
                @csrf @if ($errors->any())
                    <div class="mb-4 text-sm text-red-600 bg-red-50 p-3 rounded-lg text-left">
                        Identifiants incorrects.
                    </div>
                @endif

                <div class="text-left">
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Adresse e-mail</label>
                    <div class="relative">
                        <svg class="absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400" width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <path d="M3 4h14c1.1 0 2 .9 2 2v8c0 1.1-.9 2-2 2H3c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" stroke="currentColor" stroke-width="1.5" fill="none"/>
                            <path d="M19 6l-9 5-9-5" stroke="currentColor" stroke-width="1.5" fill="none"/>
                        </svg>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="sarah@test.com"
                            required
                            class="w-full pl-12 pr-4 py-3.5 border-2 border-gray-200 rounded-xl text-gray-800 focus:outline-none focus:border-teal-500 focus:ring-4 focus:ring-teal-100 transition-all"
                        >
                    </div>
                </div>

                <div class="text-left">
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Mot de passe</label>
                    <div class="relative">
                        <svg class="absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400" width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <rect x="3" y="9" width="14" height="9" rx="2" stroke="currentColor" stroke-width="1.5" fill="none"/>
                            <path d="M6 9V6c0-2.209 1.791-4 4-4s4 1.791 4 4v3" stroke="currentColor" stroke-width="1.5" fill="none"/>
                        </svg>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="••••••••"
                            required
                            class="w-full pl-12 pr-4 py-3.5 border-2 border-gray-200 rounded-xl text-gray-800 focus:outline-none focus:border-teal-500 focus:ring-4 focus:ring-teal-100 transition-all"
                        >
                    </div>
                </div>

                <div class="flex items-center justify-between text-sm">
                    <label class="flex items-center cursor-pointer">
                        <input
                            type="checkbox"
                            name="remember"
                            id="remember"
                            class="w-4 h-4 text-teal-500 border-gray-300 rounded focus:ring-teal-500 cursor-pointer"
                        >
                        <span class="ml-2 text-gray-700">Se souvenir de moi</span>
                    </label>
                </div>

                <button
                    type="submit"
                    class="w-full bg-teal-500 hover:bg-teal-600 text-white font-semibold py-3.5 rounded-xl transition-all duration-200 hover:shadow-lg hover:-translate-y-0.5 active:translate-y-0"
                >
                    Se connecter
                </button>
            </form>

            <div class="mt-6 text-center text-sm">
                <a href="#" @click.prevent="showModal = true" class="text-teal-500 hover:text-teal-600">Mot de passe oublié ?</a>
                <span class="mx-2 text-gray-400">|</span>
                <a href="#" @click.prevent="showModal = true" class="text-teal-500 hover:text-teal-600">Inscription</a>
            </div>
        </div>

        <p class="text-sm text-gray-600">Système de point de vente sécurisé v2.0</p>
    </div>

    <div x-show="showModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 z-50 overflow-y-auto px-4 py-6 sm:px-0" style="display: none;">
        <div @click="showModal = false" class="fixed inset-0 bg-gray-500 opacity-75"></div>
        <div class="mb-6 bg-white rounded-lg overflow-hidden shadow-xl transform transition-all sm:w-full sm:mx-auto sm:max-w-lg">
            <div class="p-6">
                <h2 class="text-lg font-medium text-gray-900">Action requise</h2>
                <p class="mt-4 text-sm text-gray-600">Pour effectuer cette action, veuillez contacter l'administrateur.</p>
                <div class="mt-6 flex justify-end">
                    <button @click="showModal = false" class="px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600">Fermer</button>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
