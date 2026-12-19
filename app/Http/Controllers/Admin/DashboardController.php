<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\StudentVerification;
use App\Models\Store;
use App\Models\Product;
use App\Models\Order;
use App\Models\Report;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        /*
        |--------------------------------------------------------------------------
        | PERIODE WAKTU
        |--------------------------------------------------------------------------
        */

        $startOfMonth = now()->startOfMonth();
        $endOfMonth = now()->endOfMonth();

        /*
        |--------------------------------------------------------------------------
        | STATISTIK PENGGUNA
        |--------------------------------------------------------------------------
        */

        $totalStudents = User::whereIn('role', ['buyer', 'seller'])
            ->count();

        $newUsersThisMonth = User::whereIn('role', ['buyer', 'seller'])
            ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
            ->count();

        /*
        |--------------------------------------------------------------------------
        | STATISTIK VERIFIKASI
        |--------------------------------------------------------------------------
        */

        $pendingVerifications = StudentVerification::where('status', 'pending')
            ->count();

        $approvedVerifications = StudentVerification::where('status', 'approved')
            ->count();

        $rejectedVerifications = StudentVerification::where('status', 'rejected')
            ->count();

        $recentVerifications = StudentVerification::with([
            'user.studentProfile.studyProgram'
        ])
            ->latest()
            ->take(8)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | STATISTIK TOKO
        |--------------------------------------------------------------------------
        */

        $totalStores = Store::count();

        $activeStores = Store::where('status', 'active')
            ->count();

        $inactiveStores = Store::where('status', 'inactive')
            ->count();

        $suspendedStores = Store::where('status', 'suspended')
            ->count();

        /*
        |--------------------------------------------------------------------------
        | STATISTIK PRODUK
        |--------------------------------------------------------------------------
        */

        $totalProducts = Product::count();

        $publishedProducts = Product::where('status', 'published')
            ->count();

        $pendingProducts = Product::where('status', 'pending')
            ->count();

        $rejectedProducts = Product::where('status', 'rejected')
            ->count();

        $recentProducts = Product::with('store')
            ->where('status', 'pending')
            ->latest()
            ->take(5)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | STATISTIK PESANAN
        |--------------------------------------------------------------------------
        */

        $totalOrders = Order::count();

        $pendingOrders = Order::where('status', 'pending')
            ->count();

        $completedOrders = Order::where('status', 'completed')
            ->count();

        $cancelledOrders = Order::where('status', 'cancelled')
            ->count();

        // Pesanan selesai pada bulan ini
        $completedOrdersThisMonth = Order::where('status', 'completed')
            ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
            ->count();

        // Total omzet dari pesanan yang sudah selesai
        $completedRevenue = Order::where('status', 'completed')
            ->sum('total_amount');

        // Omzet bulan ini dari pesanan yang sudah selesai
        $completedRevenueThisMonth = Order::where('status', 'completed')
            ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
            ->sum('total_amount');

        // Lima pesanan terbaru
        $recentOrders = Order::with(['buyer', 'store'])
            ->latest()
            ->take(5)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | GRAFIK PESANAN 7 HARI TERAKHIR
        |--------------------------------------------------------------------------
        */

        $startDate = now()->subDays(6)->startOfDay();
        $endDate = now()->endOfDay();

        $ordersByDate = Order::query()
            ->whereBetween('created_at', [$startDate, $endDate])
            ->selectRaw('DATE(created_at) as order_date, COUNT(*) as total')
            ->groupBy(DB::raw('DATE(created_at)'))
            ->pluck('total', 'order_date');

        $ordersChart = collect(range(0, 6))->map(function ($day) use ($startDate, $ordersByDate) {
            $date = $startDate->copy()->addDays($day);
            $dateKey = $date->format('Y-m-d');

            return [
                'date' => $dateKey,
                'label' => $date->translatedFormat('D'),
                'total' => (int) ($ordersByDate[$dateKey] ?? 0),
            ];
        });

        /*
        |--------------------------------------------------------------------------
        | GRAFIK PERTUMBUHAN PENGGUNA 6 BULAN TERAKHIR
        |--------------------------------------------------------------------------
        */

        $growthStart = now()->startOfMonth()->subMonths(5);

        $usersByMonth = User::whereIn('role', ['buyer', 'seller'])
            ->where('created_at', '>=', $growthStart)
            ->selectRaw("
                DATE_FORMAT(created_at, '%Y-%m') as user_month,
                COUNT(*) as total
            ")
            ->groupBy('user_month')
            ->pluck('total', 'user_month');

        $userGrowthChart = collect(range(0, 5))->map(function ($month) use ($growthStart, $usersByMonth) {
            $date = $growthStart->copy()->addMonths($month);
            $monthKey = $date->format('Y-m');

            return [
                'month' => $monthKey,
                'label' => $date->translatedFormat('M Y'),
                'total' => (int) ($usersByMonth[$monthKey] ?? 0),
            ];
        });

        /*
        |--------------------------------------------------------------------------
        | STATISTIK LAPORAN
        |--------------------------------------------------------------------------
        */

        $totalReports = Report::count();

        $pendingReports = Report::where('status', 'pending')
            ->count();

        $reviewedReports = Report::where('status', 'reviewed')
            ->count();

        $resolvedReports = Report::where('status', 'resolved')
            ->count();

        $rejectedReports = Report::where('status', 'rejected')
            ->count();

        $recentReports = Report::with('reporter')
            ->latest()
            ->take(5)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | KIRIM DATA KE DASHBOARD
        |--------------------------------------------------------------------------
        */

        return view('admin.dashboard', compact(
            // Pengguna
            'totalStudents',
            'newUsersThisMonth',

            // Verifikasi
            'pendingVerifications',
            'approvedVerifications',
            'rejectedVerifications',
            'recentVerifications',

            // Toko
            'totalStores',
            'activeStores',
            'inactiveStores',
            'suspendedStores',

            // Produk
            'totalProducts',
            'publishedProducts',
            'pendingProducts',
            'rejectedProducts',
            'recentProducts',

            // Pesanan
            'totalOrders',
            'pendingOrders',
            'completedOrders',
            'cancelledOrders',
            'completedOrdersThisMonth',
            'completedRevenue',
            'completedRevenueThisMonth',
            'recentOrders',
            'ordersChart',

            // Pertumbuhan pengguna
            'userGrowthChart',

            // Laporan
            'totalReports',
            'pendingReports',
            'reviewedReports',
            'resolvedReports',
            'rejectedReports',
            'recentReports'
        ));
    }
}
