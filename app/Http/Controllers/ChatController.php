<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use Inertia\Inertia;
use Illuminate\Http\Request;
use App\Services\OpenRouterService;

class ChatController extends Controller
{
    public function index(OpenRouterService $openRouter)
    {
        $conversations = Conversation::where('user_id', auth()->id())
            ->latest()
            ->get();

        return Inertia::render('Chat/Index', [
            'conversations' => $conversations,
            'models' => $openRouter->models(),
        ]);
    }

    public function store(Request $request)
    {
        $conversation = Conversation::create([
            'user_id' => auth()->id(),
            'title' => 'Nova conversa',
            'model' => 'openai/gpt-4o-mini',
            'temperature' => 0.70,
            'max_tokens' => 1024,
        ]);

        return redirect()->route('chat.show', $conversation);
    }

    public function show(Conversation $conversation, OpenRouterService $openRouter)
    {
        abort_if(
            $conversation->user_id !== auth()->id(),
            403
        );

        return Inertia::render('Chat/Index', [
            'conversations' => Conversation::where(
                'user_id',
                auth()->id()
            )->latest()->get(),

            'activeConversation' => $conversation->load('messages'),

            'models' => $openRouter->models() ?: [
                [
                    'id' => 'openai/gpt-4o-mini',
                    'name' => 'GPT-4o Mini',
                ],
            ],
        ]);
    }

    public function sendMessage(Request $request, Conversation $conversation, OpenRouterService $openRouter)
    {
        abort_if($conversation->user_id !== auth()->id(), 403);

        $validated = $request->validate([
            'content' => 'required|string|max:5000',
        ]);

        $conversation->messages()->create([
            'role' => 'user',
            'content' => $validated['content'],
            'model' => $conversation->model,
        ]);

        if (
            $conversation->title === 'Nova conversa'
            || empty($conversation->title)
        ) {
            $title = trim($validated['content']);

            $conversation->update([
                'title' => str($title)
                    ->limit(50, '...')
                    ->toString(),
            ]);
        }

        $messages = $conversation->messages()
            ->orderBy('created_at')
            ->get()
            ->map(fn ($message) => [
                'role' => $message->role,
                'content' => $message->content,
            ])
            ->toArray();

        $reply = $openRouter->chat(
            $messages,
            $conversation->model,
            (float) $conversation->temperature,
            (int) $conversation->max_tokens
        );

        $conversation->messages()->create([
            'role' => 'assistant',
            'content' => $reply,
            'model' => $conversation->model,
        ]);

        return redirect()->route('chat.show', $conversation);
    }

    public function updateSettings(Request $request, Conversation $conversation)
    {
        abort_if($conversation->user_id !== auth()->id(), 403);

        $validated = $request->validate([
            'model' => 'required|string|max:255',
            'temperature' => 'required|numeric|min:0|max:2',
            'max_tokens' => 'required|integer|min:1|max:8192',
        ]);

        $conversation->update($validated);

        return redirect()->route('chat.show', $conversation);
    }

    public function destroy(Conversation $conversation)
    {
        abort_if(
            $conversation->user_id !== auth()->id(),
            403
        );

        $conversation->delete();

        return redirect()->route('chat.index');
    }
}
