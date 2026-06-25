<?php
// app/Http/Controllers/AdminController.php

namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function index(Request $request)
    {
        // ── Validasi & parsing filter ─────────────────────────────────────────
        $period      = $request->input('period', '30');    // 7 / 30 / 90 / custom
        $startDate   = null;
        $endDate     = null;

        if ($period === 'custom') {
            $startDate  = $request->input('start_date')
                ? now()->parse($request->input('start_date'))->startOfDay()
                : now()->subDays(30)->startOfDay();
            $endDate    = $request->input('end_date')
                ? now()->parse($request->input('end_date'))->endOfDay()
                : now()->endOfDay();
        } else {
            $startDate  = now()->subDays((int) $period)->startOfDay();
            $endDate    = now()->endOfDay();
        }

        $categoryFilter  = $request->input('category_id');
        $statusFilter    = $request->input('status');

        // ── Closure helper: apply filter tanggal & status ke query orders ────
        $applyOrderFilter = function ($query) use ($startDate, $endDate, $statusFilter) {
            $query->whereBetween('orders.created_at', [$startDate, $endDate]);
            if ($statusFilter && $statusFilter !== 'all') {
                $query->where('orders.status', $statusFilter);
            } else {
                $query->whereNotIn('orders.status', ['cancelled']);
            }
        };

        // ── 1. Top 10 produk terlaris ─────────────────────────────────────────
        $topProducts = DB::table('order_items')
            ->join('orders',    'order_items.order_id',    '=', 'orders.id')
            ->join('products',  'order_items.product_id',  '=', 'products.id')
            ->join('categories', 'products.category_id',  '=', 'categories.id')
            ->select(
                'products.id',
                'products.name',
                'products.price',
                'categories.name as category_name',
                DB::raw('SUM(order_items.quantity)            as total_qty'),
                DB::raw('SUM(order_items.subtotal)            as total_revenue'),
                DB::raw('COUNT(DISTINCT order_items.order_id)  as total_orders'),
            )
            ->when($categoryFilter, fn($q) => $q->where('products.category_id', $categoryFilter))
            ->tap($applyOrderFilter)
            ->groupBy('products.id', 'products.name', 'products.price', 'categories.name')
            ->orderByDesc('total_qty')
            ->limit(10)
            ->get();

        // ── 2. Revenue per kategori ───────────────────────────────────────────
        $revenueByCategory = DB::table('order_items')
            ->join('orders',      'order_items.order_id',    '=', 'orders.id')
            ->join('products',    'order_items.product_id',  '=', 'products.id')
            ->join('categories',  'products.category_id',    '=', 'categories.id')
            ->select(
                'categories.id',
                'categories.name as category_name',
                DB::raw('SUM(order_items.subtotal)             as total_revenue'),
                DB::raw('SUM(order_items.quantity)             as total_qty'),
                DB::raw('COUNT(DISTINCT orders.id)             as total_orders'),
            )
            ->tap($applyOrderFilter)
            ->groupBy('categories.id', 'categories.name')
            ->orderByDesc('total_revenue')
            ->get();

        // ── 3. Rating produk ──────────────────────────────────────────────────
        $productRatings = DB::table('products')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->select(
                'products.id',
                'products.name',
                'categories.name as category_name',
                DB::raw('ROUND(AVG(products.rating), 1)  as avg_rating'),
                DB::raw('SUM(products.review_count)      as total_reviews'),
            )
            ->where('products.review_count', '>', 0)
            ->when($categoryFilter, fn($q) => $q->where('products.category_id', $categoryFilter))
            ->groupBy('products.id', 'products.name', 'categories.name')
            ->orderByDesc('avg_rating')
            ->orderByDesc('total_reviews')
            ->limit(10)
            ->get();

        // ── 4. User paling aktif ──────────────────────────────────────────────
        $activeUsers = DB::table('orders')
            ->join('users', 'orders.user_id', '=', 'users.id')
            ->select(
                'users.id',
                'users.name',
                'users.email',
                DB::raw('COUNT(orders.id)         as total_orders'),
                DB::raw('SUM(orders.total)         as total_spent'),
                DB::raw('AVG(orders.total)         as avg_order_value'),
                DB::raw('MAX(orders.created_at)    as last_order_at'),
            )
            ->tap($applyOrderFilter)
            ->groupBy('users.id', 'users.name', 'users.email')
            ->orderByDesc('total_orders')
            ->limit(10)
            ->get();

        // ── 5. Analisis Sentimen Rating ───────────────────────────────────────
        $sentimentRaw = DB::table('reviews')
            ->select(DB::raw('
                CASE
                    WHEN rating >= 4 THEN "positif"
                    WHEN rating = 3  THEN "netral"
                    ELSE "negatif"
                END as sentiment
            '), DB::raw('COUNT(*) as total'))
            ->groupBy('sentiment')
            ->get()
            ->keyBy('sentiment');

        $totalReviews = $sentimentRaw->sum('total');

        $sentiment = [
            'positif' => [
                'total'   => $sentimentRaw->get('positif')->total ?? 0,
                'percent' => $totalReviews > 0
                    ? round((($sentimentRaw->get('positif')->total ?? 0) / $totalReviews) * 100, 1)
                    : 0,
            ],
            'netral' => [
                'total'   => $sentimentRaw->get('netral')->total ?? 0,
                'percent' => $totalReviews > 0
                    ? round((($sentimentRaw->get('netral')->total ?? 0) / $totalReviews) * 100, 1)
                    : 0,
            ],
            'negatif' => [
                'total'   => $sentimentRaw->get('negatif')->total ?? 0,
                'percent' => $totalReviews > 0
                    ? round((($sentimentRaw->get('negatif')->total ?? 0) / $totalReviews) * 100, 1)
                    : 0,
            ],
        ];

        // ── 6. Statistik Kupon ────────────────────────────────────────────────
        $couponStats = DB::table('coupons')->select(
            DB::raw('
                SUM(CASE
                    WHEN (expires_at IS NULL OR expires_at >= NOW())
                    AND (usage_limit IS NULL OR used_count < usage_limit)
                    THEN 1 ELSE 0
                END) as active_count
            '),
            DB::raw('
                SUM(CASE
                    WHEN expires_at < NOW()
                    OR (usage_limit IS NOT NULL AND used_count >= usage_limit)
                    THEN 1 ELSE 0
                END) as expired_count
            '),
            DB::raw('SUM(used_count) as total_usage')
        )->first();

        // ── 7. [BARU] Tren Revenue Harian ────────────────────────────────────
        // Mengikuti filter periode, status, dan kategori (via join product jika ada)
        $revenueByDate = DB::table('orders')
            ->when($categoryFilter, function ($q) use ($categoryFilter) {
                // Jika ada filter kategori, hanya hitung order yang punya item
                // dari kategori tersebut
                $q->whereIn('orders.id', function ($sub) use ($categoryFilter) {
                    $sub->select('order_items.order_id')
                        ->from('order_items')
                        ->join('products', 'order_items.product_id', '=', 'products.id')
                        ->where('products.category_id', $categoryFilter);
                });
            })
            ->tap(function ($q) use ($startDate, $endDate, $statusFilter) {
                // Khusus untuk tren: filter tanggal langsung di orders
                $q->whereBetween('orders.created_at', [$startDate, $endDate]);
                if ($statusFilter && $statusFilter !== 'all') {
                    $q->where('orders.status', $statusFilter);
                } else {
                    $q->whereNotIn('orders.status', ['cancelled']);
                }
            })
            ->select(
                DB::raw('DATE(orders.created_at)    as order_date'),
                DB::raw('SUM(orders.total)           as daily_revenue'),
                DB::raw('COUNT(orders.id)            as daily_orders'),
            )
            ->groupBy('order_date')
            ->orderBy('order_date')
            ->get();

        // ── Summary cards ─────────────────────────────────────────────────────
        $summaryQuery = fn() => DB::table('orders')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->when(
                $statusFilter && $statusFilter !== 'all',
                fn($q) => $q->where('status', $statusFilter),
                fn($q) => $q->whereNotIn('status', ['cancelled'])
            );

        $summary = [
            'total_revenue'   => (clone $summaryQuery())->sum('total'),
            'total_orders'    => (clone $summaryQuery())->count(),
            'total_products'  => DB::table('products')->where('status', 'active')->count(),
            'total_users'     => DB::table('users')
                                    ->whereIn('id', (clone $summaryQuery())->pluck('user_id'))
                                    ->count(),
        ];

        // ── Data untuk dropdown filter ────────────────────────────────────────
        $categories = DB::table('categories')->orderBy('name')->get(['id', 'name']);
        $statuses    = ['pending', 'processing', 'shipped', 'delivered', 'cancelled'];

        return view('admin.dashboard', compact(
            'topProducts', 'revenueByCategory', 'productRatings', 'activeUsers',
            'summary', 'categories', 'statuses',
            'period', 'startDate', 'endDate', 'categoryFilter', 'statusFilter',
            'sentiment', 'couponStats', 'totalReviews',
            'revenueByDate'   // ← BARU
        ));
    }
}
