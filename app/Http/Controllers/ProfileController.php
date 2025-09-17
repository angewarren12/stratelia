<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Afficher le profil de l'utilisateur connecté
     */
    public function show()
    {
        $user = Auth::user();
        $user->load('role');
        
        return view('profile.show', compact('user'));
    }

    /**
     * Afficher le formulaire d'édition du profil
     */
    public function edit()
    {
        $user = Auth::user();
        $user->load('role');
        
        return view('profile.edit', compact('user'));
    }

    /**
     * Mettre à jour le profil de l'utilisateur
     */
    public function update(Request $request)
    {
        $user = Auth::user();
        
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'current_password' => ['nullable', 'string'],
            'new_password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required' => 'Le nom est obligatoire.',
            'email.required' => 'L\'email est obligatoire.',
            'email.email' => 'L\'email doit être valide.',
            'email.unique' => 'Cet email est déjà utilisé.',
            'new_password.min' => 'Le nouveau mot de passe doit contenir au moins 8 caractères.',
            'new_password.confirmed' => 'La confirmation du mot de passe ne correspond pas.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            // Vérifier le mot de passe actuel si un nouveau est fourni
            if ($request->filled('new_password')) {
                if (!$request->filled('current_password')) {
                    return redirect()->back()
                        ->withErrors(['current_password' => 'Le mot de passe actuel est requis pour changer le mot de passe.'])
                        ->withInput();
                }

                if (!Hash::check($request->current_password, $user->password)) {
                    return redirect()->back()
                        ->withErrors(['current_password' => 'Le mot de passe actuel est incorrect.'])
                        ->withInput();
                }
            }

            // Mettre à jour les informations de base
            $user->update([
                'name' => $request->name,
                'email' => $request->email,
            ]);

            // Mettre à jour le mot de passe si fourni
            if ($request->filled('new_password')) {
                $user->update([
                    'password' => Hash::make($request->new_password)
                ]);
            }

            return redirect()->route('profile.show')
                ->with('success', 'Profil mis à jour avec succès !');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erreur lors de la mise à jour du profil : ' . $e->getMessage())
                ->withInput();
        }
    }
}

