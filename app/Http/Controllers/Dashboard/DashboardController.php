<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Client;
use App\Models\Product;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'categories' => Category::count(),
            'products' => Product::count(),
            'clients' => Client::count(),
            'users' => User::count(),
            'inventory_value' => Product::selectRaw('SUM(purchasing_price * stock) as total')->value('total') ?? 0,
        ];

        $stats['inventory_value_compact'] = $this->compactMoney((float) $stats['inventory_value']);

        $lowStock = Product::with('category')
            ->where('stock', '<', 5)
            ->orderBy('stock')
            ->limit(5)
            ->get();

        $latestProducts = Product::with('category')
            ->latest()
            ->limit(5)
            ->get();

        $productsPerCategory = Category::withCount('products')->orderByDesc('products_count')->get();

        return view('dashboard.index', compact('stats', 'lowStock', 'latestProducts', 'productsPerCategory'));
    }

    /**
     * Short money label for the dashboard tiles: 1164432 -> "$1.16M".
     * The full amount goes into the tile's title attribute.
     */
    private function compactMoney(float $value): string
    {
        $suffixes = ['', 'K', 'M', 'B'];
        $step = 0;

        while ($step < count($suffixes) - 1 && abs($value) >= 1000 ** ($step + 1)) {
            $step++;
        }

        if ($step === 0) {
            return '$' . number_format($value, 0);
        }

        $short = round($value / 1000 ** $step, 2);

        // 999,999 rounds to 1000.00K: show it as $1M instead.
        if (abs($short) >= 1000 && $step < count($suffixes) - 1) {
            $step++;
            $short = round($value / 1000 ** $step, 2);
        }

        return '$' . rtrim(rtrim(number_format($short, 2, '.', ''), '0'), '.') . $suffixes[$step];
    }
}
