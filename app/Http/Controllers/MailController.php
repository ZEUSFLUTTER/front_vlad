<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class MailController extends Controller
{
    // Method to display the form
    public function showForm()
    {
        return view('email.form');
    }

    // Method to send the email via the C# API
    public function sendEmail(Request $request)
    {
        // Define the API endpoint URL
        $apiUrl = 'https://your-api-url.com/api/MailTest/send-test'; // Replace with your actual API URL

        try {
            // Make the POST request to the C# API endpoint
            $response = Http::post($apiUrl);

            // Check if the request was successful
            if ($response->successful()) {
                return redirect()->back()->with('success', 'Email envoyé avec succès!');
            } else {
                return redirect()->back()->with('error', 'Échec de l\'envoi de l\'email. Code d\'erreur: ' . $response->status());
            }
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Une erreur est survenue: ' . $e->getMessage());
        }
    }
}