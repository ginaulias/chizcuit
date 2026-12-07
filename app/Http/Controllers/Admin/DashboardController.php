<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalOrders' => Order::count(),
            'newOrders' => Order::where('status', 'Baru')->count(),
            'runningOrders' => Order::whereIn('status', ['Diproses', 'Siap diambil', 'Dikirim'])->count(),
            'revenue' => Order::where('status', 'Selesai')->sum('total'),
            'latestOrders' => Order::with('items')->latest()->take(3)->get(),
        ]);
    }
}
