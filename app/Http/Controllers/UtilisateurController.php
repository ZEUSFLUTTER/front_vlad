<?php
namespace App\Http\Controllers;

use App\Services\UtilisateurService;
use Illuminate\Http\Request;

class UtilisateurController extends Controller
{
    protected $utilisateurService;

    public function __construct(UtilisateurService $utilisateurService)
    {
        $this->utilisateurService = $utilisateurService;
    }

    public function index()
    {
        $utilisateurs = $this->utilisateurService->getAll();
        return view('utilisateurs.index', compact('utilisateurs'));
    }

    public function create()
    {
        return view('utilisateurs.create');
    }

    public function store(Request $request)
    {
        // Validate the request data before sending it to the API
        $request->validate([
            'nom' => 'required|string|max:255',
            'email' => 'required|email|unique:utilisateurs,email',
            'motDePasse' => 'required|string|min:6',
        ]);
        
        $this->utilisateurService->create($request->all());
        return redirect()->route('utilisateurs.index')->with('success', 'Utilisateur créé avec succès!');
    }

    public function edit($id)
    {
        $utilisateur = $this->utilisateurService->getById($id);
        if (!$utilisateur) {
            return redirect()->route('utilisateurs.index')->with('error', 'Utilisateur non trouvé.');
        }
        return view('utilisateurs.edit', compact('utilisateur'));
    }

    public function update(Request $request, $id)
    {
        // Validate the request data
        $request->validate([
            'nom' => 'required|string|max:255',
            'email' => 'required|email|unique:utilisateurs,email,' . $id,
        ]);
        
        $this->utilisateurService->update($id, $request->all());
        return redirect()->route('utilisateurs.index')->with('success', 'Utilisateur mis à jour avec succès!');
    }

    public function destroy($id)
    {
        $this->utilisateurService->delete($id);
        return redirect()->route('utilisateurs.index')->with('success', 'Utilisateur supprimé avec succès!');
    }
    
    public function subordonnes($id)
    {
        $subordonnes = $this->utilisateurService->getSubordonnes($id);
        return view('utilisateurs.subordonnes', compact('subordonnes'));
    }
}