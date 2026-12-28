<?php

namespace App\Http\Controllers;

use App\Exports\TransactionExport;
use App\Models\Transaction;
use App\Models\Expense;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        [$start_date, $end_date] = $this->resolveDateRange($request);
        $data = $this->getReportData($start_date, $end_date);

        return view('reports.index', $data);
    }

    public function exportPdf(Request $request)
    {
        [$start_date, $end_date] = $this->resolveDateRange($request);
        $data = $this->getReportData($start_date, $end_date);

        $pdf = Pdf::loadView('reports.pdf', $data);
        return $pdf->download('laporan-transaksi-' . $start_date . '-to-' . $end_date . '.pdf');
    }

    public function exportExcel(Request $request)
    {
        [$start_date, $end_date] = $this->resolveDateRange($request);

        return Excel::download(
            new TransactionExport($start_date, $end_date),
            'laporan-transaksi-' . $start_date . '-to-' . $end_date . '.xlsx'
        );
    }

    private function resolveDateRange(Request $request): array
    {
        $validated = $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
        ]);

        return [
            $validated['start_date'] ?? date('Y-m-01'),
            $validated['end_date'] ?? date('Y-m-d'),
        ];
    }

    private function getReportData(string $start_date, string $end_date): array
    {
        $transactions = Transaction::with(['customer', 'user', 'details.service.inventories'])
            ->whereDate('created_at', '>=', $start_date)
            ->whereDate('created_at', '<=', $end_date)
            ->latest()
            ->get();

        $expenses = Expense::whereDate('date', '>=', $start_date)
            ->whereDate('date', '<=', $end_date)
            ->get();

        // Hitung HPP (Harga Pokok Penjualan) / biaya bahan baku terpakai tanpa N+1 query
        $total_material_cost = 0;
        foreach ($transactions as $trx) {
            foreach ($trx->details as $detail) {
                $service = $detail->service;
                if (!$service) {
                    continue;
                }
                foreach ($service->inventories as $inventory) {
                    $usage = $inventory->pivot->usage_qty * $detail->qty;
                    $total_material_cost += $usage * $inventory->unit_price;
                }
            }
        }

        $revenue = $transactions->where('payment_status', 'Lunas')->sum('total_price');
        $total_expenses = $expenses->sum('amount');
        $net_profit = $revenue - $total_expenses - $total_material_cost;

        return compact(
            'transactions',
            'expenses',
            'start_date',
            'end_date',
            'revenue',
            'total_expenses',
            'net_profit',
            'total_material_cost'
        );
    }
}
