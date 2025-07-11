<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;
use App\Models\ChatMessage;
use OpenAI\Laravel\Facades\OpenAI;
use Exception;
use Illuminate\Support\Facades\Log;

class AITripPlannerController extends Controller
{
    /**
     * Display the AI planner chat interface.
     */
    public function show(): View
    {
        $messages = Auth::user()->chatMessages()->latest()->take(20)->get()->reverse();
        return view('ai.planner', compact('messages'));
    }

    /**
     * Generate a trip plan using the AI service.
     */
    public function generate(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'prompt' => 'required|string|max:4000',
        ]);

        $user = Auth::user();

        // Save the user's message
        $userMessage = $user->chatMessages()->create([
            'message' => $validated['prompt'],
            'sender' => 'user',
        ]);

        try {
            // Fetch the last 10 messages to provide context
            $history = $user->chatMessages()->latest()->take(10)->get()->reverse();

            $messages = $history->map(function ($msg) {
                return ['role' => $msg->sender === 'user' ? 'user' : 'assistant', 'content' => $msg->message];
            })->values()->all();

            // Prepend a system message to define the AI's role
            array_unshift($messages, [
                'role' => 'system',
                'content' => 'You are "GoLocal Explorer", a friendly and expert travel assistant. Your current location is Fes, Morocco. Provide helpful, structured, and inspiring travel advice. Format your responses nicely using Markdown. You can use headings, bold text, and lists.'
            ]);

            $response = OpenAI::chat()->create([
                'model' => 'gpt-4o',
                'messages' => $messages,
            ]);

            $aiResponseText = $response->choices[0]->message->content;

            // Save the AI's response
            $aiMessage = $user->chatMessages()->create([
                'message' => $aiResponseText,
                'sender' => 'ai',
            ]);

            return response()->json([
                'userMessage' => $userMessage,
                'aiMessage' => $aiMessage,
            ]);

        } catch (Exception $e) {
            Log::error('OpenAI API Error: ' . $e->getMessage());
            return response()->json(['error' => 'The AI assistant is currently unavailable. Please try again later.'], 503);
        }
    }
}
