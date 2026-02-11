@extends('layouts.app')

@section('title', 'Facture Pro Forma')

@section('content')
<div class="min-h-screen bg-gray-100 py-8">
    <div class="max-w-4xl mx-auto px-6">
        <div class="mb-6 flex justify-between items-center no-print">
            <a href="{{ route('dashboard') }}" class="px-6 py-3 bg-gray-600 text-white rounded-lg hover:bg-gray-700">Nouvelle Vente</a>
            <div class="flex gap-3">
                <button onclick="window.print()" class="px-6 py-3 bg-teal-500 text-white rounded-lg flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                    Imprimer
                </button>
                <button onclick="downloadPDF()" class="px-6 py-3 bg-blue-500 text-white rounded-lg flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    PDF
                </button>
            </div>
        </div>

        <div id="invoice" class="bg-white rounded-2xl shadow-lg p-12 border-t-8 border-teal-500">
            <div class="flex justify-between items-start mb-12">
                <div>
                    <h1 class="text-4xl font-black text-teal-600 mb-2">Ges_Caisse</h1>
                    <p class="text-gray-500 uppercase tracking-widest text-sm">Point de Vente Certifié</p>
                    <div class="mt-4 text-gray-600 text-sm">
                        <p>Brazzaville, République du Congo</p>
                        <p>Tél : +242 06 000 00 00</p>
                    </div>
                </div>
                <div class="text-right">
                    <h2 class="text-2xl font-bold text-gray-800">FACTURE</h2>
                    <p class="text-teal-600 font-mono text-lg" id="invoiceNumber">#---</p>
                    <p class="text-gray-500 mt-2" id="invoiceDate">--/--/----</p>
                </div>
            </div>

            <table class="w-full mb-8">
                <thead>
                    <tr class="border-b-2 border-gray-100 text-left text-gray-400 text-xs uppercase tracking-wider">
                        <th class="py-4">Désignation</th>
                        <th class="py-4 text-center">PU</th>
                        <th class="py-4 text-center">Qté</th>
                        <th class="py-4 text-right">Total</th>
                    </tr>
                </thead>
                <tbody id="invoiceItems" class="text-gray-700"></tbody>
            </table>

            <div class="flex justify-end">
                <div class="w-72 space-y-3">
                    <div class="flex justify-between">
                        <span class="text-gray-500">Sous-total HT</span>
                        <span id="invSubtotal" class="font-semibold">0 XAF</span>
                    </div>
                    <div id="discountRow" class="flex justify-between text-red-500 hidden">
                        <span>Remise (<span id="invDiscountPercent">0</span>%)</span>
                        <span id="invDiscount">-0 XAF</span>
                    </div>
                    <div class="flex justify-between text-gray-800 border-t pt-3 text-xl font-black">
                        <span>TOTAL TTC</span>
                        <span id="invGrandTotal" class="text-teal-600">0 XAF</span>
                    </div>
                </div>
            </div>

            <div class="mt-16 pt-8 border-t text-center text-gray-400 text-sm">
                <p>Mode de Paiement : <span id="paymentMethod" class="font-bold text-gray-600 uppercase">---</span></p>
                <p class="mt-4 italic">Merci de votre visite à Ges_Caisse !</p>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<script>
    function generateInvoice() {
        const data = JSON.parse(localStorage.getItem('invoiceData'));
        if (!data) {
            window.location.href = "{{ route('dashboard') }}";
            return;
        }

        document.getElementById('invoiceNumber').textContent = data.invoice_number;
        document.getElementById('invoiceDate').textContent = new Date(data.date).toLocaleDateString('fr-FR', { day: '2-digit', month: 'long', year: 'numeric', hour: '2-digit', minute: '2-digit' });

        const methodMap = { cash: 'Espèces', card: 'Carte Bancaire', mobile: 'Mobile Money' };
        document.getElementById('paymentMethod').textContent = methodMap[data.paymentMethod] || data.paymentMethod;

        const itemsBody = document.getElementById('invoiceItems');
        itemsBody.innerHTML = data.items.map(item => `
            <tr class="border-b border-gray-50">
                <td class="py-4 font-medium">${item.name}</td>
                <td class="py-4 text-center">${item.price.toLocaleString()}</td>
                <td class="py-4 text-center">${item.quantity}</td>
                <td class="py-4 text-right font-bold">${(item.price * item.quantity).toLocaleString()}</td>
            </tr>
        `).join('');

        document.getElementById('invSubtotal').textContent = `${data.subtotal.toLocaleString()} XAF`;
        document.getElementById('invGrandTotal').textContent = `${data.total.toLocaleString()} XAF`;

        if (data.discount > 0) {
            document.getElementById('discountRow').classList.remove('hidden');
            document.getElementById('invDiscountPercent').textContent = data.discount;
            document.getElementById('invDiscount').textContent = `-${data.discountAmount.toLocaleString()} XAF`;
        }
    }

    function downloadPDF() {
        const element = document.getElementById('invoice');
        html2pdf().from(element).set({
            margin: 10,
            filename: `facture_${Date.now()}.pdf`,
            html2canvas: { scale: 2 },
            jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' }
        }).save();
    }

    document.addEventListener('DOMContentLoaded', generateInvoice);
</script>
@endpush
