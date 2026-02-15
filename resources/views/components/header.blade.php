<!-- resources/views/components/header.blade.php -->
<header class="bg-white border-b border-gray-200 shadow-sm sticky top-0 z-40">
    <div class="max-w-[1600px] mx-auto px-6 py-4">
        <div class="flex items-center justify-between">
            <!-- Logo & Title -->
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 bg-teal-500 rounded-xl flex items-center justify-center shadow-md">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z">
                        </path>
                    </svg>
                </div>
                <div>
                    <h1 class="text-xl font-bold text-gray-800">Gestion de Caisse</h1>
                    <p class="text-sm text-gray-500">Point de vente</p>
                </div>
            </div>

            <!-- User Info & Actions -->
            <div class="flex items-center gap-6">
                <!-- User Info -->
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-teal-100 rounded-full flex items-center justify-center">
                        <svg class="w-6 h-6 text-teal-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"
                                clip-rule="evenodd"></path>
                        </svg>
                    </div>
                    <div class="text-sm">
                        <p class="text-gray-500">Cassier</p>
                        <p class="font-semibold text-gray-800">{{ Auth::user()->name}}</p>
                    </div>
                </div>

                <!-- Menu Button -->
                <a href="{{ route('reports.daily') }}"
                    class="p-2 hover:bg-teal-50 hover:text-teal-600 rounded-lg transition-all duration-200 flex items-center justify-center"
                    title="Rapport jounalier">
                    <svg class="w-7 h-7 text-gray-600 hover:text-teal-600" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </a>

                <!-- Logout Button -->
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit"
                        class="flex items-center gap-2 px-4 py-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                            </path>
                        </svg>
                        <span class="font-semibold">Logout</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>
