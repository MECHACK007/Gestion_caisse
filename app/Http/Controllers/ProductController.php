<?php

namespace App\Http\Controllers;

use App\Models\ProductsModel;
use App\Models\Sale;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = ProductsModel::all();

        return view('dashboard', compact('products'));
    }

    public function cartReview() { return view('cart-review'); }
    public function invoice() { return view('invoice'); }

    public function dailyReports()
    {
        $today = now()->toDateString();
        $sales = Sale::whereDate('sale_date', $today)->get();

        $totalSales = $sales->where('status', '!=', 'canceled')->sum('total');
        $cashPayments = $sales->where('payment_method', 'cash')->where('status', '!=', 'canceled')->sum('total');
        $cardPayments = $sales->where('payment_method', 'card')->where('status', '!=', 'canceled')->sum('total');
        $mobilePayments = $sales->where('payment_method', 'mobile')->where('status', '!=', 'canceled')->sum('total');
        $canceledCount = $sales->where('status', 'canceled')->count();
        $transactionCount = $sales->where('status', '!=', 'canceled')->count();

        return view('reports.daily', compact('totalSales', 'cashPayments', 'cardPayments', 'mobilePayments', 'canceledCount', 'transactionCount', 'sales'));
    }
}
