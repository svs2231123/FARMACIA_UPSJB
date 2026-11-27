<?php

namespace App\Http\Controllers;

use App\Exports\ReporteVentasExport;
use App\Models\Category;
use App\Models\Sale;
use App\Models\SaleDetail;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        return view('principal.reports.index', $this->getReportData($request));
    }

    public function exportPdf(Request $request)
    {
        $data = $this->getReportData($request);

        // El subconjunto de fuentes deja el PDF mucho más liviano
        return Pdf::loadView('principal.reports.pdf', $data)
            ->setOption('isFontSubsettingEnabled', true)
            ->download("reporte-ventas-{$data['periodo']}.pdf");
    }

    public function exportExcel(Request $request)
    {
        $data = $this->getReportData($request);

        return Excel::download(new ReporteVentasExport($data), "reporte-ventas-{$data['periodo']}.xlsx");
    }

    // Datos compartidos por la pantalla, el PDF y el Excel
    private function getReportData(Request $request): array
    {
        $request->validate([
            'periodo' => 'nullable|in:diario,semanal,mensual,anual,personalizado',
            'fecha_inicio' => 'nullable|date_format:Y-m-d',
            'fecha_fin' => 'nullable|date_format:Y-m-d',
        ]);

        // Sin periodo: es mensual, salvo que lleguen fechas escritas a mano
        $periodo = $request->input('periodo')
            ?: ($request->anyFilled(['fecha_inicio', 'fecha_fin']) ? 'personalizado' : 'mensual');

        $inicioMes = now()->startOfMonth()->toDateString();
        $hoy = now()->toDateString();

        [$fecha_inicio, $fecha_fin] = match ($periodo) {
            'diario' => [$hoy, $hoy],
            'semanal' => [now()->startOfWeek()->toDateString(), now()->endOfWeek()->toDateString()],
            'mensual' => [$inicioMes, $hoy],
            'anual' => [now()->startOfYear()->toDateString(), $hoy],
            'personalizado' => [
                $request->input('fecha_inicio') ?: $inicioMes,
                $request->input('fecha_fin') ?: $hoy,
            ],
        };

        // Reporte 1: ventas del periodo
        $ventas = Sale::with(['customer', 'user'])
            ->whereBetween(DB::raw('DATE(created_at)'), [$fecha_inicio, $fecha_fin])
            ->latest()
            ->get();

        $totalVendido = $ventas->sum('total');
        $cantidadVentas = $ventas->count();
        $ticketPromedio = $cantidadVentas > 0 ? $totalVendido / $cantidadVentas : 0;

        // Reporte 2: los 5 medicamentos más vendidos del periodo
        $topMedicamentos = SaleDetail::query()
            ->join('medication', 'medication.id', '=', 'sales_detail.medication_id')
            ->join('sales', 'sales.id', '=', 'sales_detail.sale_id')
            ->whereBetween(DB::raw('DATE(sales.created_at)'), [$fecha_inicio, $fecha_fin])
            ->select('sales_detail.medication_id', 'medication.name')
            ->selectRaw('SUM(sales_detail.amount) as total_cantidad')
            ->selectRaw('SUM(sales_detail.subtotal) as total_subtotal')
            ->groupBy('sales_detail.medication_id', 'medication.name')
            ->orderByDesc('total_cantidad')
            ->orderByDesc('total_subtotal')
            ->take(5)
            ->get();

        // Reporte 3: inventario actual por categoría (no depende de las fechas)
        $categorias = Category::withCount('medicines')
            ->withSum('medicines', 'stock')
            ->get();

        return compact(
            'periodo',
            'fecha_inicio',
            'fecha_fin',
            'ventas',
            'totalVendido',
            'cantidadVentas',
            'ticketPromedio',
            'topMedicamentos',
            'categorias'
        );
    }
}
