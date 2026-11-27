<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use App\Models\Sale;

class NotificationController extends Controller
{
    public function index()
    {
        // Listas completas (la campana solo muestra las primeras)
        $medicamentos = Medicine::with('category')
            ->where('stock', '<=', 10)
            ->orderBy('stock', 'asc')
            ->get();

        $ventas = Sale::with('customer')
            ->whereDate('created_at', today())
            ->latest()
            ->get();

        return view('principal.notifications.index', compact('medicamentos', 'ventas'));
    }
}
