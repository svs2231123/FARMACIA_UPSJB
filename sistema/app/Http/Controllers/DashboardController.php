<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Medicine;
use App\Models\Sale;
use App\Models\SaleDetail;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // A. KPIs superiores (whereDate compara DATE(created_at))
        $ventasDia = Sale::whereDate('created_at', today())->sum('total');
        $cantidadVentasDia = Sale::whereDate('created_at', today())->count();

        $ventasMes = Sale::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('total');

        $clientesRegistrados = Customer::count();
        $medicamentosStockBajo = Medicine::where('stock', '<=', 10)->count();

        // B1. Ventas de los últimos 7 días
        $totalesPorDia = Sale::selectRaw('DATE(created_at) as dia, SUM(total) as total_dia')
            ->whereBetween('created_at', [now()->subDays(6)->startOfDay(), now()->endOfDay()])
            ->groupBy(DB::raw('DATE(created_at)'))
            ->pluck('total_dia', 'dia');

        $chart7DiasLabels = [];
        $chart7DiasData = [];

        // Se recorren los 7 días para que aparezcan aunque no tengan ventas
        for ($i = 6; $i >= 0; $i--) {
            $fecha = now()->subDays($i);
            $chart7DiasLabels[] = $fecha->format('d/m');
            $chart7DiasData[] = (float) ($totalesPorDia[$fecha->toDateString()] ?? 0);
        }

        // Detalle de las ventas del mes actual, base de los gráficos 2 y 3
        $detallesDelMes = SaleDetail::query()
            ->join('sales', 'sales.id', '=', 'sales_detail.sale_id')
            ->join('medication', 'medication.id', '=', 'sales_detail.medication_id')
            ->whereMonth('sales.created_at', now()->month)
            ->whereYear('sales.created_at', now()->year);

        // B2. Ventas del mes por categoría (en soles)
        $porCategoria = (clone $detallesDelMes)
            ->join('categories', 'categories.id', '=', 'medication.category_id')
            ->selectRaw('categories.name as nombre, SUM(sales_detail.subtotal) as total')
            ->groupBy('categories.name')
            ->orderByDesc('total')
            ->get();

        $chartCategoriasLabels = $porCategoria->pluck('nombre');
        $chartCategoriasData = $porCategoria->map(fn ($fila) => (float) $fila->total);

        // B3. Top 5 medicamentos del mes (en unidades; la columna es amount)
        $topMedicamentos = (clone $detallesDelMes)
            ->selectRaw('medication.name as nombre, SUM(sales_detail.amount) as unidades')
            ->groupBy('medication.name')
            ->orderByDesc('unidades')
            ->limit(5)
            ->get();

        $chartTopMedicamentosLabels = $topMedicamentos->pluck('nombre');
        $chartTopMedicamentosData = $topMedicamentos->map(fn ($fila) => (int) $fila->unidades);

        // Tablas inferiores
        $ultimasVentas = Sale::with(['customer', 'user'])->latest()->take(5)->get();

        $alertasStock = Medicine::with('category')
            ->where('stock', '<=', 10)
            ->orderBy('stock', 'asc')
            ->take(6)
            ->get();

        return view('principal.dashboard.index', compact(
            'ventasDia',
            'cantidadVentasDia',
            'ventasMes',
            'clientesRegistrados',
            'medicamentosStockBajo',
            'chart7DiasLabels',
            'chart7DiasData',
            'chartCategoriasLabels',
            'chartCategoriasData',
            'chartTopMedicamentosLabels',
            'chartTopMedicamentosData',
            'ultimasVentas',
            'alertasStock'
        ));
    }
}
