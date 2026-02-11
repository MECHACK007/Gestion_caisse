@extends('layouts.app')

@section('title', 'Daily Reports')

@section('content')
    <div class="bg-gray-50 min-h-screen pb-20">
        <header class="bg-white border-b-4 border-teal-500 shadow-sm">
            <div class="max-w-7xl mx-auto px-4 py-4 flex items-center justify-between">
                <a href="{{ route('dashboard') }}"
                    class="flex items-center gap-2 text-gray-700 hover:text-teal-500 transition-colors group">
                    <svg class="transform group-hover:-translate-x-1 transition-transform" width="20" height="20"
                        viewBox="0 0 20 20" fill="none">
                        <path d="M12 5l-5 5 5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" />
                    </svg>
                    <span class="font-medium">Retour aux catalogues</span>
                </a>
                <h1 class="text-2xl font-semibold text-gray-800">Rapport journalier</h1>
                <div class="w-20"></div>
            </div>
        </header>

        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="bg-white rounded-xl shadow-sm p-6 mb-6 flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Date du rapport</p>
                    <p class="text-xl font-medium text-gray-800">
                        {{ \Carbon\Carbon::now()->locale('fr')->translatedFormat('l d F Y') }}
                    </p>
                </div>
                <div class="text-teal-500">
                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2">
                        <rect x="3" y="3" width="18" height="18" rx="2" />
                        <path d="M3 9h18M9 3v4M15 3v4" />
                    </svg>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6 mb-8">
                <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-teal-500">
                    <p class="text-sm text-gray-600 font-medium mb-4">Totale vente</p>
                    <p class="text-3xl font-bold text-gray-800">{{ number_format($totalSales, 2) }} XAF</p>
                    <p class="text-sm text-gray-500">{{ $transactionCount }} transactions</p>
                </div>

                <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-green-500">
                    <p class="text-sm text-gray-600 font-medium mb-4">Cash Payments</p>
                    <p class="text-3xl font-bold text-gray-800">{{ number_format($cashPayments, 2) }} XAF</p>
                </div>

                <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-blue-500">
                    <p class="text-sm text-gray-600 font-medium mb-4">Card Payments</p>
                    <p class="text-3xl font-bold text-gray-800">{{ number_format($cardPayments, 2) }} XAF</p>
                </div>

                <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-purple-500">
                    <p class="text-sm text-gray-600 font-medium mb-4">Mobile Payments</p>
                    <p class="text-3xl font-bold text-gray-800">{{ number_format($mobilePayments, 2) }} XAF</p>
                </div>

                <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-red-500">
                    <p class="text-sm text-gray-600 font-medium mb-4">Annuler</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $canceledCount }}</p>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm p-8 mb-6">
                <h2 class="text-xl font-semibold text-gray-800 mb-6">Historique de transaction</h2>
                @if($sales->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Invoice</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Payment</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($sales as $sale)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $sale->invoice_number }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ number_format($sale->total, 2) }} XAF</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ ucfirst($sale->payment_method) }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $sale->status == 'completed' ? 'bg-green-100 text-green-800' : ($sale->status == 'canceled' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                                                {{ ucfirst($sale->status) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $sale->sale_date->format('d/m/Y H:i') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-gray-500 text-center">Aucune transaction enregistrée aujourd'hui</p>
                @endif
            </div>

            <form action="{{ route('logout') }}" method="POST"
                class="bg-white rounded-xl shadow-sm border-2 border-red-200 p-8">
                @csrf
                <h2 class="text-xl font-semibold text-gray-800 mb-3">Fin de service</h2>
                <p class="text-gray-600 mb-6">Cliquez ci-dessous pour terminer votre service et vous déconnecter.</p>
                <button type="submit"
                    class="w-full bg-red-600 hover:bg-red-700 text-white font-semibold py-4 rounded-xl transition-all flex items-center justify-center gap-3">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9" />
                    </svg>
                    <span>Terminer le service et se déconnecte</span>
                </button>
            </form>
        </main>
    </div>
@endsection
