<?php
namespace App\Services;

use Illuminate\Support\Facades\Http;

class TestService
{
    protected $baseUrl;

    public function __construct()
    {
        // Replace with your C# API base URL
        $this->baseUrl = 'https://your-api-url.com/api/Test'; 
    }

    public function testConnection()
    {
        // Calls the [HttpGet] endpoint of the TestController
        // The API returns a simple string like "Connection OK" or an error message.
        return Http::get($this->baseUrl)->json();
    }
}