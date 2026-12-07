<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    /** Laporan keuangan bulanan: hanya pesanan Selesai. */
    public function index(Request $request)
    {
        // Format bulan: YYYY-MM, default bulan berjalan.
        $month = $request->query('month', now()->format('Y-m'));
        [$year, $mon] = array_map('intval', explode('-', $month));

        $orders = Order::where('status', 'Selesai')
            ->whereYear('created_at', $year)
            ->whereMonth('created_at', $mon)
            ->orderBy('created_at')
            ->get();

        $months = collect(range(0, 11))->map(fn ($i) => now()->subMonths($i)->format('Y-m'));
        return view('admin.reports.index', [
            'month' => $month,
            'months' => $months,
            'orders' => $orders,
            'recent' => $orders->sortByDesc('created_at')->take(3),
            'count' => $orders->count(),
            'sales' => $orders->sum('subtotal'),
            'tax' => $orders->sum('tax'),
            'deliveryFee' => $orders->sum('delivery_fee'),
            'revenue' => $orders->sum('total'),
        ]);
    }

    /** Tampilan print (cetak PDF via dialog print browser). */
    public function print(Request $request)
    {
        $month = $request->query('month', now()->format('Y-m'));
        [$year, $mon] = array_map('intval', explode('-', $month));

        $orders = Order::where('status', 'Selesai')
            ->whereYear('created_at', $year)
            ->whereMonth('created_at', $mon)
            ->orderBy('created_at')->get();

        return view('admin.reports.print', [
            'month' => $month,
            'orders' => $orders,
            'revenue' => $orders->sum('total'),
        ]);
    }

    /** Export CSV (dibuka di Excel). Satu baris per pesanan. */
    public function exportCsv(Request $request): StreamedResponse
    {
        $month = $request->query('month', now()->format('Y-m'));
        [$year, $mon] = array_map('intval', explode('-', $month));

        $orders = Order::where('status', 'Selesai')
            ->whereYear('created_at', $year)
            ->whereMonth('created_at', $mon)
            ->orderBy('created_at')->get();

        $filename = "laporan-chizcuit-{$month}.csv";

        return response()->streamDownload(function () use ($orders, $month) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Laporan Keuangan ChizCuit - '.$month]);
            fputcsv($out, ['Tanggal', 'ID Pesanan', 'Pelanggan', 'Tipe', 'Pembayaran', 'Subtotal', 'Pajak', 'Ongkir', 'Total']);
            foreach ($orders as $o) {
                fputcsv($out, [
                    $o->created_at->format('Y-m-d H:i'), $o->code, $o->customer_name,
                    $o->typeLabel(), $o->payment_method, $o->subtotal, $o->tax, $o->delivery_fee, $o->total,
                ]);
            }
            fputcsv($out, ['TOTAL', '', '', '', '', $orders->sum('subtotal'), $orders->sum('tax'), $orders->sum('delivery_fee'), $orders->sum('total')]);
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv']);
    }
}
