<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class DashboardController extends Controller
{
    public function index()
    {
        $response = Http::get('https://fakestoreapi.com/products');

        if ($response->failed()) {
            abort(500, 'Failed to load dashboard data.');
        }

        $products = $response->json();

        $totalProducts = count($products);
        $totalRevenue = collect($products)->sum('price');
        $averagePrice = $totalProducts > 0 ? $totalRevenue / $totalProducts : 0;

        $categories = collect($products)
            ->groupBy('category')
            ->map(fn ($items) => count($items));

        $topProducts = collect($products)
            ->sortByDesc('rating.rate')
            ->take(5)
            ->values();

        return view('dashboard', [
            'totalProducts' => $totalProducts,
            'totalRevenue' => $totalRevenue,
            'averagePrice' => $averagePrice,
            'categories' => $categories,
            'topProducts' => $topProducts,
        ]);
    }
}