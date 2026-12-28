<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Service;
use App\Models\Transaction;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $data = [
            'total_services' => Service::count(),
            'total_customers' => Customer::count(),
            'total_transactions' => Transaction::count(),
            'recent_transactions' => Transaction::with('customer')->latest()->take(5)->get(),
            'revenue' => Transaction::where('payment_status', 'Lunas')->sum('total_price'),
            'total_inventory' => \App\Models\Inventory::count(),
            'low_stock_items' => \App\Models\Inventory::where('stock', '<=', 2)->get(),
        ];

        // Analitik Grafik (7 Hari Terakhir)
        $chart_labels = [];
        $chart_data = [];
        
        for ($i = 6; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-$i days"));
            $chart_labels[] = date('d M', strtotime($date));
            $chart_data[] = Transaction::whereDate('created_at', $date)
                ->where('payment_status', 'Lunas')
                ->sum('total_price');
        }

        $data['chart_labels'] = $chart_labels;
        $data['chart_data'] = $chart_data;

        return view('dashboard', $data);
    }
}
