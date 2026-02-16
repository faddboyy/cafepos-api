<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Menu;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $period = $request->query('period', 'today');

        $startDate = null;
        $endDate   = null;

        switch ($period) {
            case 'today':
                $startDate = Carbon::today();
                $endDate   = Carbon::today()->endOfDay();
                break;

            case 'this_week':
                $startDate = Carbon::now()->startOfWeek();
                $endDate   = Carbon::now()->endOfWeek();
                break;

            case 'this_month':
                $startDate = Carbon::now()->startOfMonth();
                $endDate   = Carbon::now()->endOfMonth();
                break;

            case 'this_year':
                $startDate = Carbon::now()->startOfYear();
                $endDate   = Carbon::now()->endOfYear();
                break;

            case 'custom':
                $request->validate([
                    'start_date' => 'required|date',
                    'end_date'   => 'required|date|after_or_equal:start_date',
                ]);

                $startDate = Carbon::parse($request->start_date)->startOfDay();
                $endDate   = Carbon::parse($request->end_date)->endOfDay();
                break;

            default:
                $startDate = Carbon::today();
                $endDate   = Carbon::today()->endOfDay();
        }

        // =============================
        // FILTERED ORDER QUERY
        // =============================
        $orderQuery = Order::query()
            ->whereBetween('created_at', [$startDate, $endDate]);

        // =============================
        // STATISTICS
        // =============================

        $totalRevenue = (clone $orderQuery)
            ->sum('total_price');

        $totalOrders = (clone $orderQuery)
            ->count();

        $recentOrders = (clone $orderQuery)
            ->latest()
            ->take(10)
            ->get();

        $totalMenus = Menu::count();

        $totalStaff = User::whereIn('role', [
            'waiters',
            'chef',
            'cashier'
        ])->count();

        return response()->json([
            'success' => true,
            'message' => 'Dashboard data retrieved successfully',
            'data' => [
                'filters' => [
                    'period' => $period,
                    'start_date' => $startDate,
                    'end_date' => $endDate,
                ],
                'statistics' => [
                    'total_revenue' => $totalRevenue,
                    'total_orders'  => $totalOrders,
                    'total_menus'   => $totalMenus,
                    'total_staff'   => $totalStaff,
                ],
                'recent_orders' => $recentOrders,
            ]
        ]);
    }
}
