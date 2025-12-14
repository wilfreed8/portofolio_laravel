<?php

namespace App\Http\Controllers;

use App\Models\chat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;


class ChatController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
       return  $request->user()->chats()->get();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {   
         $request->validate([
        "request" => "required|string",
    ]);

    // Récupération du prompt utilisateur
    $userMessage = $request->input('request');
    // Format messages pour OpenRouter
    $messages = [
        [
            "role" => "user",
            "content" => $userMessage
        ]
    ];

    // Appel API OpenRouter
    $apiResponse = Http::withHeaders([
        'Authorization' => 'Bearer ' . env('OPENROUTER_API_KEY'),
        'Content-Type' => 'application/json',
    ])->post('https://openrouter.ai/api/v1/chat/completions', [
        'model' => 'nex-agi/deepseek-v3.1-nex-n1:free',
        'messages' => $messages
    ]);

    // Gestion erreur API
    if ($apiResponse->failed()) {
        return response()->json([
            'error' => 'Erreur lors de la requête OpenRouter',
            'details' => $apiResponse->json()
        ], 500);
    }

    // Extraction de la réponse IA
    $data = $apiResponse->json();
    $iaResponse = $data["choices"][0]["message"]["content"] ?? "No response";

    // 🔥 Enregistrer dans la base de données
    return $request->user()->chats()->create([
        "request" => $userMessage,
        "response" => $iaResponse,
        "date" => now() 
    ]);

    // Retourner la réponse au frontend
    // return response()->json([
    //     "response" => $iaResponse
    // ], 200);
    }

    /**
     * Display the specified resource.
     */
    public function show(chat $chat)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, chat $chat)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(chat $chat)
    {
        //
    }
}
