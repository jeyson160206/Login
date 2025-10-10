<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;

class PerfilController extends Controller
{
    /**
     * Show the profile edit form.
     */
    public function edit()
    {
        $user = Auth::user();
        $roles = ['Backoffice', 'Contador', 'Gerencia', 'Jefe Área', 'Admin'];

        // Añadir URL de foto para la vista
        $profile_photo_url = $user->profile_photo_path ? Storage::url($user->profile_photo_path) : null;

        return view('perfil', compact('user', 'roles', 'profile_photo_url'));
    }

    /**
     * Update the authenticated user's profile.
     */
    public function update(Request $request)
    {
        $user = Auth::user();
        $roles = ['Backoffice', 'Contador', 'Gerencia', 'Jefe Área', 'Admin'];

        $validated = $request->validate([
            'username' => ['required', 'string', 'max:255', Rule::unique('users', 'username')->ignore($user->id)],
            'name' => ['required', 'string', 'max:255'],
            'apellidos' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'telefono' => ['nullable', 'string', 'max:25'],
            'role' => ['required', Rule::in($roles)],
            'photo' => ['nullable', 'image', 'max:2048'],
            'current_password' => ['nullable', 'current_password'],
            'password' => ['nullable', 'confirmed', 'min:8'],
        ]);

        // Manejo de foto: borrar anterior y guardar nueva
        if ($request->hasFile('photo')) {
            if ($user->profile_photo_path && Storage::disk('public')->exists($user->profile_photo_path)) {
                Storage::disk('public')->delete($user->profile_photo_path);
            }
            $path = $request->file('photo')->store('profile_photos', 'public');
            $user->profile_photo_path = $path;
        }

        $user->username = $validated['username'];
        $user->name = $validated['name'];
        $user->apellidos = $validated['apellidos'] ?? null;
        $user->email = $validated['email'];
        $user->telefono = $validated['telefono'] ?? null;
        $user->role = $validated['role'];

        if (!empty($validated['password'])) {
            $user->password = bcrypt($validated['password']);
        }

        $user->save();

        return redirect()->route('perfil.edit')->with('status', 'Perfil actualizado correctamente.');
    }
}
