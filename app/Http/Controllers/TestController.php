<?php

namespace App\Http\Controllers;

use App\Services\TestService;
use Illuminate\Http\Request;

class TestController extends Controller
{
    protected $testService;

    public function __construct(TestService $testService)
    {
        $this->testService = $testService;
    }

    public function index()
    {
        $result = $this->testService->testConnection();
        // The result will be an array, e.g., ['message' => 'Connection OK']
        // It's a good practice to handle potential API errors here
        
        return view('test.index', compact('result'));
    }
}