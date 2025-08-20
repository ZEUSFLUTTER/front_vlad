<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;

class PlanningCongeService
{
    protected $baseUrl;
    protected $token;

    public function __construct()
    {
        // Replace with your actual C# API base URL
        $this->baseUrl = 'https://your-api-url.com/api/PlanningConge'; 
        // Retrieve the JWT token from the session or another storage mechanism
        $this->token = Session::get('jwt_token'); 
    }

    private function getClient()
    {
        return Http::withHeaders([
            'Accept' => 'application/json',
            'Authorization' => 'Bearer ' . $this->token,
        ])->baseUrl($this->baseUrl);
    }

    public function getAll()
    {
        // Corresponds to [HttpGet]
        return $this->getClient()->get('')->json();
    }

    public function getById($id)
    {
        // Corresponds to [HttpGet("{id}")]
        return $this->getClient()->get("{$id}")->json();
    }

    public function create(array $data)
    {
        // Corresponds to [HttpPost]
        return $this->getClient()->post('', $data)->json();
    }

    public function update($id, array $data)
    {
        // Corresponds to [HttpPut("{id}")]
        return $this->getClient()->put("{$id}", $data)->json();
    }

    public function planifier(array $data)
    {
        // Corresponds to [HttpPost("planifier")]
        return $this->getClient()->post('planifier', $data)->json();
    }

    public function getByUtilisateur($utilisateurId)
    {
        // Corresponds to [HttpGet("utilisateur/{utilisateurId}")]
        return $this->getClient()->get("utilisateur/{$utilisateurId}")->json();
    }

    public function getSoldeRestant($utilisateurId, $annee)
    {
        // Corresponds to [HttpGet("solde/{utilisateurId}/{annee}")]
        return $this->getClient()->get("solde/{$utilisateurId}/{$annee}")->json();
    }

    public function delete($id)
    {
        // Corresponds to [HttpDelete("{id}")]
        return $this->getClient()->delete("{$id}")->json();
    }
}