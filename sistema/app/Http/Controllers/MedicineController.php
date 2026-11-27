<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Medicine;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class MedicineController extends Controller
{
    public function index(Request $request)
    {
        // Cada when() agrega su condición solo si el filtro llega en la URL
        $medicines = Medicine::with('category')
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->search . '%');
            })
            ->when($request->filled('category_id'), function ($query) use ($request) {
                $query->where('category_id', $request->category_id);
            })
            ->when($request->boolean('low_stock'), function ($query) {
                $query->where('stock', '<=', 10);
            })
            ->when($request->custom_filter === 'sin_stock', function ($query) {
                $query->where('stock', 0);
            })
            ->when($request->custom_filter === 'precio_asc', function ($query) {
                $query->orderBy('price', 'asc');
            })
            ->when($request->custom_filter === 'precio_desc', function ($query) {
                $query->orderBy('price', 'desc');
            })
            ->when($request->custom_filter === 'stock_asc', function ($query) {
                $query->orderBy('stock', 'asc');
            })
            ->get();

        $categories = Category::all();

        return view('management.medicines.index', compact('medicines', 'categories'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('management.medicines.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|max:120|unique:medication,name',
            'price' => 'required|numeric|min:0|max:99999999.99',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('medicines', 'public');
        }

        Medicine::create($validated);

        return to_route('medicines.index')
            ->with('ok', 'Medicamento registrado correctamente.');
    }

    public function edit(Medicine $medicine)
    {
        $categories = Category::all();
        return view('management.medicines.edit', compact('medicine', 'categories'));
    }

    public function update(Request $request, Medicine $medicine)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => [
                'required',
                'max:120',
                Rule::unique('medication', 'name')->ignore($medicine->id),
            ],
            'price' => 'required|numeric|min:0|max:99999999.99',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            // Se borra la imagen anterior antes de guardar la nueva
            if ($medicine->image) {
                Storage::disk('public')->delete($medicine->image);
            }
            $validated['image'] = $request->file('image')->store('medicines', 'public');
        } else {
            // Sin archivo nuevo se conserva la imagen actual
            unset($validated['image']);
        }

        $medicine->update($validated);

        return to_route('medicines.index')
            ->with('ok', 'Medicamento actualizado correctamente.');
    }

    public function destroy(Medicine $medicine)
    {
        if ($medicine->saleDetails()->exists()) {
            return to_route('medicines.index')
                ->with('error', 'No se puede eliminar: tiene ventas asociadas.');
        }

        if ($medicine->image) {
            Storage::disk('public')->delete($medicine->image);
        }

        $medicine->delete();

        return to_route('medicines.index')
            ->with('ok', 'Medicamento eliminado correctamente.');
    }
}
