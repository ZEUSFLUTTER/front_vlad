<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;

/**
 * Service pour gérer l'authentification et l'inscription des utilisateurs
 * en interagissant avec une API externe.
 */
class AuthService
{
    /**
     * @var string Le chemin de base de l'API d'authentification.
     */
    protected $baseUrl;

    /**
     * Constructeur de la classe.
     * Initialise le chemin de base de l'API.
     */
    public function __construct()
    {
        // Remplacez 'your-api-url.com' par l'URL de votre véritable API.
        // Ce chemin mène au contrôleur Auth.
        $this->baseUrl = 'https://your-api-url.com/api/Auth';
    }

    /**
     * Tente de connecter un utilisateur à l'API.
     *
     * @param array $credentials Les informations de connexion (email et mot de passe).
     * @return array Un tableau contenant le statut de la connexion et un message.
     */
    public function login(array $credentials): array
    {
        try {
            // Effectue une requête POST vers le point de terminaison de connexion.
            $response = Http::withoutVerifying()->post("{$this->baseUrl}/login", [
                'userNameOrEmail' => $credentials['email'],
                'password' => $credentials['password'],
            ]);

            // Si la requête a réussi, on vérifie la présence des données essentielles.
            if ($response->successful()) {
                $authResponse = $response->json();
                if (isset($authResponse['accessToken'], $authResponse['userId'], $authResponse['userName'], $authResponse['role'])) {
                    // Stocke les informations de l'utilisateur et le jeton JWT dans la session.
                    Session::put('jwt_token', $authResponse['accessToken']);
                    Session::put('user_id', $authResponse['userId']);
                    Session::put('user_name', $authResponse['userName']);
                    Session::put('user_role', $authResponse['role']);
                    
                    return ['success' => true, 'message' => 'Connexion réussie.'];
                }
            }
            
            // Si la réponse n'est pas réussie, on retourne le message d'erreur de l'API.
            $errorMessage = $response->json()['message'] ?? 'Erreur de connexion. Veuillez réessayer.';
            return ['success' => false, 'message' => $errorMessage];
            
        } catch (\Exception $e) {
            // Enregistre l'erreur dans les logs de Laravel pour le débogage.
            Log::error("Erreur de connexion à l'API : " . $e->getMessage());
            return ['success' => false, 'message' => 'Une erreur inattendue est survenue.'];
        }
    }

    /**
     * Tente d'enregistrer un nouvel utilisateur via l'API.
     *
     * @param array $data Les données de l'utilisateur à enregistrer.
     * @return bool True si l'inscription a réussi, sinon False.
     */
    public function register(array $data): bool
    {
        try {
            $response = Http::withoutVerifying()->post("{$this->baseUrl}/register", [
                'nom' => $data['nom'],
                'email' => $data['email'],
                'motDePasse' => $data['motDePasse'],
                'role' => $data['role'] ?? 'Employe',
            ]);
            
            return $response->successful();
        } catch (\Exception $e) {
            Log::error("Erreur d'inscription à l'API : " . $e->getMessage());
            return false;
        }
    }
}
