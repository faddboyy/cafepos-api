<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LogActivity;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    // 💁 WAITER - Create Order
    public function store(Request $request)
    {
        $request->validate([
            'table_number' => 'required',
            'customer_name' => 'required',
            'items' => 'required|array'
        ]);

        return DB::transaction(function () use ($request) {

            $order = Order::create([
                'order_number' => 'ORD-' . time(),
                'waiters_id' => auth()->id(),
                'table_number' => $request->table_number,
                'customer_name' => $request->customer_name,
                'status' => Order::STATUS_ORDERED,
                'total_price' => 0
            ]);

            $total = 0;

            foreach ($request->items as $item) {

                $menu = Menu::find($item['menu_id']);

                if (!$menu) {
                    return response()->json([
                        'status' => 'error',
                        'message' => "Menu dengan ID {$item['menu_id']} tidak ditemukan"
                    ], 404);
                }

                $subtotal = $menu->price * $item['qty'];

                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_id' => $menu->id,
                    'qty' => $item['qty'],
                    'price' => $menu->price,
                    'subtotal' => $subtotal
                ]);

                $total += $subtotal;
            }

            $order->update(['total_price' => $total]);
            $log = LogActivity::create([
                'user_id' => auth()->id(),
                'activity' => "Membuat order #{$order->order_number} dengan total harga Rp. {$total}"
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Order created',
                'data' => [
                    'order' => $order->load('orderItems.menu'),
                    'log' => $log
                ]
            ], 201);
        });
    }

    // 👨‍🍳 CHEF - update ordered → done
    public function markDone(Order $order)
    {
        if ($order->status !== Order::STATUS_ORDERED) {
            return response()->json(['message' => 'Invalid status'], 400);
        }

        $order->update([
            'status' => Order::STATUS_DONE,
            'chef_id' => auth()->id()
        ]);

        $log = LogActivity::create([
            'user_id' => auth()->id(),
            'activity' => "Memasak order #{$order->order_number} selesai"
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Order marked as done',
            'data' => [
                'log' => $log
            ]
        ]);
    }

    // 💰 CASHIER - update done → paid
    public function markPaid(Order $order)
    {
        if ($order->status !== Order::STATUS_DONE) {
            return response()->json(['message' => 'Order belum selesai dimasak'], 400);
        }

        $order->update([
            'status' => Order::STATUS_PAID,
            'cashier_id' => auth()->id()
        ]);

        $log = LogActivity::create([
            'user_id' => auth()->id(),
            'activity' => "Membayar order #{$order->order_number} dengan total harga Rp. {$order->total_price}"
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Order paid successfully',
            'data' => [
                'log' => $log
            ]
        ]);
    }

    public function searchByOrderNumber(Request $request)
    {
        $search = $request->query('q');
        $status = $request->query('status'); // optional filter

        $query = Order::with(['orderItems.menu', 'waiters']);

        if ($search) {
            $query->where('order_number', 'like', "%{$search}%");
        }

        if ($status) {
            $query->where('status', $status);
        }

        $orders = $query->latest()->limit(10)->get();

        return response()->json([
            'status' => 'success',
            'data' => $orders
        ]);
    }


    // 👑 MANAGER - Laporan dengan filter
    public function report(Request $request)
    {
        $query = Order::with(['cashier', 'waiters', 'chef'])
            ->where('status', Order::STATUS_PAID);

        if ($request->start_date) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->end_date) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        if ($request->staff_name) {
            $name = $request->staff_name;
            $query->where(function ($q) use ($name) {
                $q->whereHas('waiters', fn($sq) => $sq->where('name', 'like', "%$name%"))
                    ->orWhereHas('chef', fn($sq) => $sq->where('name', 'like', "%$name%"))
                    ->orWhereHas('cashier', fn($sq) => $sq->where('name', 'like', "%$name%"));
            });
        }

        $orders = $query->get();

        if ($orders->isEmpty()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Tidak ada data order yang ditemukan untuk filter tersebut.',
                'total_income' => 0,
                'total_orders' => 0,
                'data' => []
            ]);
        }

        return response()->json([
            'status' => 'success',
            'total_income' => $orders->sum('total_price'),
            'total_orders' => $orders->count(),
            'data' => $orders
        ]);
    }
}
