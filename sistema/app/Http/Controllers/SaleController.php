<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Medicine;
use App\Models\Sale;
use App\Models\User;
use DomainException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    public function index()
    {
        $sales = Sale::with(['customer', 'user'])->latest()->get();
        return view('management.sales.index', compact('sales'));
    }

    public function create()
    {
        $customers = Customer::all();
        $medicines = Medicine::where('stock', '>', 0)->get();
        return view('management.sales.create', compact('customers', 'medicines'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,idCliente',
            'items' => 'required|array|min:1',
            'items.*.medicine_id' => 'required|integer|exists:medication,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        // Mientras no haya login, la venta se asigna al primer usuario
        $userId = auth()->id() ?? User::first()?->id;

        if (! $userId) {
            return back()->withInput()
                ->with('error', 'Registre un usuario antes de realizar ventas.');
        }

        // Si un medicamento llega en varias filas, se suman sus cantidades
        $quantities = collect($validated['items'])
            ->groupBy('medicine_id')
            ->map(fn ($rows) => $rows->sum('quantity'))
            ->sortKeys();

        try {
            DB::transaction(function () use ($validated, $userId, $quantities) {
                $details = [];
                $total = 0;

                // 1. Verificar stock (lockForUpdate evita vender dos veces la misma unidad)
                foreach ($quantities as $medicineId => $quantity) {
                    $medicine = Medicine::lockForUpdate()->findOrFail($medicineId);

                    if ($medicine->stock < $quantity) {
                        throw new DomainException(
                            "Stock insuficiente para {$medicine->name}. Disponible: {$medicine->stock}."
                        );
                    }

                    // El precio siempre sale de la base de datos, nunca del formulario
                    $subtotal = round($medicine->price * $quantity, 2);
                    $total += $subtotal;
                    $details[] = [$medicine, $quantity, $subtotal];
                }

                // 2. Cabecera
                $sale = Sale::create([
                    'customer_id' => $validated['customer_id'],
                    'user_id' => $userId,
                    'date' => now(),
                    'total' => $total,
                ]);

                // 3. Detalle y descuento de stock
                foreach ($details as [$medicine, $quantity, $subtotal]) {
                    $sale->details()->create([
                        'medication_id' => $medicine->id,
                        'amount' => $quantity,
                        'unit_price' => $medicine->price,
                        'subtotal' => $subtotal,
                    ]);
                    $medicine->decrement('stock', $quantity);
                }
            });
        } catch (DomainException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return to_route('sales.index')
            ->with('ok', 'Venta registrada correctamente.');
    }

    public function show(Sale $sale)
    {
        $sale->load(['customer', 'user', 'details.medicine']);
        return view('management.sales.show', compact('sale'));
    }

    public function destroy(Sale $sale)
    {
        DB::transaction(function () use ($sale) {
            // Se bloquea la venta para que un doble envío no devuelva el stock dos veces
            $sale = Sale::lockForUpdate()->findOrFail($sale->id);

            foreach ($sale->details as $detail) {
                $detail->medicine->increment('stock', $detail->amount);
                $detail->delete();
            }
            $sale->delete();
        });

        return to_route('sales.index')
            ->with('ok', 'Venta anulada y stock restaurado.');
    }
}
