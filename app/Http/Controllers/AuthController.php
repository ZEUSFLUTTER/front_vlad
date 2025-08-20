<?php

namespace App\Http\Controllers;

use App\Services\AuthService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    protected $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Gère la tentative de connexion de l'utilisateur.
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function login(Request $request)
    {
        // 1. Validation des champs de la requête.
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // 2. Appel au service d'authentification.
        $loginResult = $this->authService->login($credentials);

        if ($loginResult['success']) {
            // 3. Redirection si la connexion est réussie vers la page index.blade.php.
            // On utilise la route nommée 'demande.index' pour plus de flexibilité.
            return Redirect::route('demande.index');
        }

        // 4. Si la connexion a échoué, on retourne sur la page précédente
        // avec un message d'erreur plus précis.
        return back()->withErrors(['email' => $loginResult['message']]);
    }

    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email', // Check against your local database if needed
            'motDePasse' => 'required|min:6',
        ]);
        
        $data = [
            'nom' => $request->nom,
            'email' => $request->email,
            'motDePasse' => $request->motDePasse,
            'role' => 'Employe' // Default role
        ];

        if ($this->authService->register($data)) {
            return redirect()->route('login')->with('success', 'Inscription réussie! Veuillez vous connecter.');
        }

        return back()->with('error', 'Échec de l\'inscription. Veuillez réessayer.');
    }
    
    public function logout()
    {
        Session::flush();
        return redirect()->route('login')->with('success', 'Vous êtes déconnecté.');
    }
}
