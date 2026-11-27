<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

// Cada usuario gestiona únicamente su propia cuenta
class ProfileController extends Controller
{
    // Ficha de solo lectura con la actividad propia
    public function show()
    {
        return view('profile.show', [
            'user' => Auth::user(),
            'cantidadVentas' => Sale::where('user_id', Auth::id())->count(),
            'totalRecaudado' => Sale::where('user_id', Auth::id())->sum('total'),
        ]);
    }

    public function preferences()
    {
        return view('profile.preferences', ['user' => Auth::user()]);
    }

    public function updatePreferences(Request $request)
    {
        // El rol no se valida aquí: nadie puede cambiárselo desde su perfil
        $validated = $request->validate([
            'name' => 'required|max:255',
            'dni' => [
                'required',
                'digits:8',
                Rule::unique('users', 'dni')->ignore(Auth::id()),
            ],
            'phone' => 'nullable|max:15',
            'tuition' => 'nullable|max:20',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore(Auth::id()),
            ],
        ]);

        Auth::user()->update($validated);

        return to_route('profile.preferences')
            ->with('ok', 'Perfil actualizado correctamente.');
    }

    public function editPassword()
    {
        return view('profile.password');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|current_password',
            'password' => 'required|min:8|confirmed',
        ]);

        Auth::user()->update(['password' => bcrypt($request->password)]);

        return to_route('profile.password')
            ->with('ok', 'Contraseña actualizada correctamente.');
    }
}
