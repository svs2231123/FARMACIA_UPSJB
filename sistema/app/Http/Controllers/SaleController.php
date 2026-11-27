<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Medicine;
use App\Models\Sale;
use DomainException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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

        // La venta se registra a nombre del usuario que inició sesión
        $userId = Auth::id();

        $quantities = collect($validated['items'])
            ->groupBy('medicine_id')
            ->map(fn ($rows) => $rows->sum('quantity'))
            ->sortKeys();

        try {
            DB::transaction(function () use ($validated, $userId, $quantities) {
                $details = [];
                $total = 0;
                foreach ($quantities as $medicineId => $quantity) {
                    $medicine = Medicine::lockForUpdate()->findOrFail($medicineId);

                    if ($medicine->stock < $quantity) {
                        throw new DomainException(
                            "Stock insuficiente para {$medicine->name}. Disponible: {$medicine->stock}."
                        );
                    }

                    $subtotal = round($medicine->price * $quantity, 2);
                    $total += $subtotal;
                    $details[] = [$medicine, $quantity, $subtotal];
                }

                $sale = Sale::create([
                    'customer_id' => $validated['customer_id'],
                    'user_id' => $userId,
                    'date' => now(),
                    'total' => $total,
                ]);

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
