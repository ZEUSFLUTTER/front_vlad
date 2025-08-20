<?php

namespace App\Http\Controllers;

use App\Services\DemandeCongeService;
use Illuminate\Http\Request;

class DemandeCongeController extends Controller
{
    protected $service;

    public function __construct(DemandeCongeService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        $demandes = $this->service->getAll();
        return view('demandes.index', compact('demandes'));
    }

    public function create()
    {
        return view('demandes.create');
    }

    public function store(Request $request)
    {
        // You might need to add validation here
        $this->service->create($request->all());
        return redirect()->route('demandes.index')->with('success', 'Demande de congé créée avec succès!');
    }

    public function destroy($id)
    {
        $this->service->delete($id);
        return redirect()->route('demandes.index')->with('success', 'Demande de congé supprimée avec succès!');
    }
}