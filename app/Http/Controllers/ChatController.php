<?php

namespace App\Http\Controllers;

use App\Models\Intervention;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    /**
     * Récupère les messages d'une intervention.
     */
    public function getMessages($interventionId)
    {
        $intervention = Intervention::findOrFail($interventionId);
        $user = Auth::user();

        // Sécurité : Seuls le client et le remorqueur de cette intervention peuvent voir les messages
        if ($user->id !== $intervention->client_id && $user->id !== $intervention->towing_id) {
            return response()->json(['error' => 'Non autorisé.'], 403);
        }

        $messages = Message::where('intervention_id', $interventionId)
            ->with('sender:id,name,role')
            ->orderBy('created_at', 'asc')
            ->get();

        return response()->json([
            'status' => 'success',
            'messages' => $messages
        ]);
    }

    /**
     * Envoie un message pour une intervention.
     */
    public function sendMessage(Request $request, $interventionId)
    {
        $request->validate([
            'message_content' => 'required|string|max:1000'
        ]);

        $intervention = Intervention::findOrFail($interventionId);
        $user = Auth::user();

        // Sécurité : Seuls le client et le remorqueur de cette intervention peuvent envoyer un message
        if ($user->id !== $intervention->client_id && $user->id !== $intervention->towing_id) {
            return response()->json(['error' => 'Non autorisé.'], 403);
        }

        // Vérifier que l'intervention est bien en cours (pas annulée ou complétée de façon ancienne, bien que le chat puisse rester lisible)
        if ($intervention->status === 'completed' || $intervention->status === 'cancelled') {
            // Optionnel : on autorise quand même à envoyer un dernier message ou on bloque selon le besoin. Laissons libre pour plus de flexibilité mais prévenons.
        }

        $message = Message::create([
            'intervention_id' => $interventionId,
            'sender_id' => $user->id,
            'message_content' => $request->message_content
        ]);

        // Charger la relation de l'expéditeur pour le retour JSON
        $message->load('sender:id,name,role');

        return response()->json([
            'status' => 'success',
            'message' => $message
        ]);
    }
}
