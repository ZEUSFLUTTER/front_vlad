<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DemandeCongeController;
use App\Http\Controllers\MailController;
use App\Http\Controllers\PlanningCongeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RappelController;
use App\Http\Controllers\StatistiquesController;
use App\Http\Controllers\TestController;
use App\Http\Controllers\UtilisateurController;
use App\Http\Controllers\ValidationController;
use App\Http\Controllers\AuthController;

// La page d'accueil ne nécessite pas d'authentification
Route::get('/', function () {
    return view('welcome');
});

// Routes accessibles uniquement aux utilisateurs NON connectés
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Route accessible uniquement aux utilisateurs connectés pour se déconnecter
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Route de test (généralement non protégée)
Route::get('/test-connection', [TestController::class, 'index'])->name('test.connection');

// Toutes les routes à l'intérieur de ce groupe nécessitent une authentification
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Routes de Demandes de Congé
    Route::resource('demandes', DemandeCongeController::class);

    // Routes de Rappels
    Route::resource('rappels', RappelController::class);

    // Routes de Planning
    Route::get('/planning', [PlanningCongeController::class, 'index'])->name('planning.index');
    Route::get('/planning/{id}', [PlanningCongeController::class, 'show'])->name('planning.show');
    Route::post('/planning', [PlanningCongeController::class, 'store'])->name('planning.store');
    Route::get('/planning/solde/{annee}', [PlanningCongeController::class, 'solde'])->name('planning.solde');

    // Routes de Mail
    Route::get('/send-email', [MailController::class, 'showForm'])->name('email.form');
    Route::post('/send-email', [MailController::class, 'sendEmail'])->name('email.send');

    // Routes d'Utilisateurs et Subordonnés
    Route::get('/utilisateurs/{id}/subordonnes', [UtilisateurController::class, 'subordonnes'])->name('utilisateurs.subordonnes');

    // Routes de Statistiques et Utilisateurs, accessibles uniquement à l'Admin
    Route::middleware('role:Admin')->group(function () {
        Route::get('/statistiques', [StatistiquesController::class, 'index'])->name('statistiques.index');
        Route::get('/statistiques/solde', [StatistiquesController::class, 'showSolde'])->name('statistiques.solde');
        Route::get('/statistiques/export', [StatistiquesController::class, 'exportPdf'])->name('statistiques.export');
        Route::resource('utilisateurs', UtilisateurController::class);
    });

    // Routes de Validation (rôles spécifiques)
    Route::get('/validations/aujourdhui', [ValidationController::class, 'aujourdhui'])->name('validations.aujourdhui');
    Route::post('/validations/traiter', [ValidationController::class, 'traiter'])->name('validations.traiter');
    Route::resource('validations', ValidationController::class);

    // Routes qui étaient en double, corrigées
    // (J'ai fusionné les routes de connexion et d'inscription avec le groupe 'guest' et 'auth')
    // Les routes en double pour les utilisateurs sont maintenant dans le groupe 'auth'
});
