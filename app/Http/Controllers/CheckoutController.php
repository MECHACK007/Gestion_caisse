<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sale;
use App\Models\ProductsModel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Exception;

class CheckoutController extends Controller
{
    public function processCheckout(Request $request)
    {
        $validated = $request->validate([
            'items' => 'required|array|min:1',
            'paymentMethod' => 'required|string',
            'discount' => 'nullable|numeric|min:0|max:100'
        ]);

        try {
            return DB::transaction(function () use ($validated) {
                $subtotal = 0;

                foreach ($validated['items'] as $item) {
                    $product = ProductsModel::where('name', $item['name'])->first();
                    $price = $product ? $product->price : $item['price'];
                    $quantityToSell = $product ? min($product->stock, $item['quantity']) : $item['quantity'];
                    $subtotal += $price * $quantityToSell;

                    if ($product) {
                        $product->decrement('stock', $quantityToSell);
                    }
                }

                // Calculs propres
                $discountAmount = $subtotal * (($validated['discount'] ?? 0) / 100);
                $afterDiscount = $subtotal - $discountAmount;
                $taxAmount = $afterDiscount * 0.20;
                $totalTTC = $afterDiscount + $taxAmount;

                // L'enregistrement qui règle ton erreur
                $sale = Sale::create([
                    'invoice_number' => 'INV-' . strtoupper(uniqid()),
                    'subtotal'       => $subtotal,
                    'tax_amount'     => $taxAmount, // La colonne manquante
                    'total'          => $totalTTC,
                    'payment_method' => $validated['paymentMethod'],
                    'cashier_name'   => Auth::user()->name ?? 'Système',
                    'sale_date'      => now(),
                    'status'         => 'completed'
                ]);

                return response()->json([
                    'success' => true,
                    'invoice' => [
                        'invoice_number' => 'FAC-' . time(),
                        'date' => now(),
                        'items' => $validated['items'],
                        'subtotal' => $subtotal, // à calculer côté PHP
                        'discount' => $validated['discount'] ?? 0,
                        'discountAmount' => $discountAmount,
                        'total' => $totalTTC,
                        'paymentMethod' => $validated['paymentMethod']
                    ]
                ]);
            });
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function cancelSale(Request $request)
    {
        $validated = $request->validate([
            'items' => 'required|array|min:1',
            'discount' => 'nullable|numeric|min:0|max:100'
        ]);

        try {
            return DB::transaction(function () use ($validated) {
                $subtotal = 0;

                foreach ($validated['items'] as $item) {
                    $product = ProductsModel::where('name', $item['name'])->first();
                    $price = $product ? $product->price : $item['price'];
                    $subtotal += $price * $item['quantity'];
                }

                // Calculs pour la vente annulée
                $discountAmount = $subtotal * (($validated['discount'] ?? 0) / 100);
                $afterDiscount = $subtotal - $discountAmount;
                $taxAmount = $afterDiscount * 0.20;
                $totalTTC = $afterDiscount + $taxAmount;

                // Enregistrer la vente annulée
                Sale::create([
                    'invoice_number' => 'CANCEL-' . strtoupper(uniqid()),
                    'subtotal'       => $subtotal,
                    'tax_amount'     => $taxAmount,
                    'total'          => $totalTTC,
                    'payment_method' => null,
                    'cashier_name'   => Auth::user()->name ?? 'Système',
                    'sale_date'      => now(),
                    'status'         => 'canceled'
                ]);

                return response()->json(['success' => true]);
            });
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}
