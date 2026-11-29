<?php

namespace App\Services;

use App\Models\ChatLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AiService
{
    /** @var array<int, array{q: string, a: string}> */
    protected array $faq = [
        [
            'q' => 'writing therapy retreat taos chapter desk lodging',
            'a' => 'Margincove runs intake briefs, chapter-match desks, prose itinerary stacks, desk lodging logistics, draft packet routing, and retreat-week support for Taos guests.',
        ],
        [
            'q' => 'intake brief chapter desk draft',
            'a' => 'Margincove stores chapter windows and the first desk hold with the brief.',
        ],
        [
            'q' => 'chapter match desk consult chapter notes',
            'a' => 'Match jobs publish consult times and chapter notes.',
        ],
        [
            'q' => 'prose itinerary protocol schedule backup',
            'a' => 'Prose jobs store protocol notes and schedule backups.',
        ],
        [
            'q' => 'taos arroyo seco ranchos plaza service area',
            'a' => 'We serve Taos, Northern New Mexico, and U.S. writing therapy retreat corridors.',
        ],
        [
            'q' => 'cost price writing therapy retreat estimate',
            'a' => 'Fees depend on nights and chapter depth. Margincove quotes after the intake.',
        ],
        [
            'q' => 'whatsapp margincove retreat status',
            'a' => 'Message Margincove on WhatsApp or call (575) 555-7402 for stay status.',
        ],
    ];

    public function chat(string $message, ?string $sessionId = null): array
    {
        $reply = null;
        $source = 'demo';

        if ($key = config('services.openai.key')) {
            try {
                $reply = $this->callOpenAi($message, $key);
                $source = 'openai';
            } catch (\Throwable) {
                $reply = null;
            }
        }

        if (! $reply && ($gemini = config('services.gemini.key'))) {
            try {
                $reply = $this->callGemini($message, $gemini);
                $source = 'gemini';
            } catch (\Throwable) {
                $reply = null;
            }
        }

        if (! $reply) {
            $reply = $this->demoReply($message);
            $source = 'demo';
        }

        ChatLog::query()->create([
            'session_id' => $sessionId,
            'message' => $message,
            'reply' => $reply,
            'source' => $source,
        ]);

        return ['reply' => $reply, 'source' => $source];
    }

    public function generate(string $type, string $prompt): string
    {
        $message = match ($type) {
            'blog' => "Write a concise blog post outline and intro for a writing therapy retreat about: {$prompt}",
            'description' => "Write a compelling service description for a writing therapy retreat: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for a writing therapy retreat ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this writing therapy retreat operations issue with clear steps: {$prompt}",
            default => $prompt,
        };

        $result = $this->chat($message);

        return $result['reply'];
    }

    protected function demoReply(string $message): string
    {
        $hay = Str::lower($message);
        $best = null;
        $bestScore = 0;

        foreach ($this->faq as $item) {
            $score = 0;
            foreach (explode(' ', $item['q']) as $word) {
                if ($word !== '' && str_contains($hay, $word)) {
                    $score++;
                }
            }
            if ($score > $bestScore) {
                $bestScore = $score;
                $best = $item['a'];
            }
        }

        if ($best && $bestScore > 0) {
            return $best;
        }

        return 'Thanks for reaching Margincove Chapter Desk. We plan Taos writing therapy retreats and desk lodging. Ask about planning - or call (575) 555-7402.';
    }

    protected function callOpenAi(string $message, string $key): string
    {
        $response = Http::withToken($key)
            ->timeout(30)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => config('services.openai.model', 'gpt-4o-mini'),
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You are the Margincove Chapter Desk assistant for a Taos, NM writing therapy retreat. Be concise about intakes, desk lodging, and chapter maps. Never invent medical outcomes, therapy guarantees, or legal advice.',
                    ],
                    ['role' => 'user', 'content' => $message],
                ],
                'temperature' => 0.4,
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'choices.0.message.content', 'Unable to generate a response.');
    }

    protected function callGemini(string $message, string $key): string
    {
        $model = config('services.gemini.model', 'gemini-1.5-flash');
        $response = Http::timeout(30)
            ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$key}", [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => "You are the Margincove Chapter Desk assistant for a Taos, NM writing therapy retreat. Be concise about intakes, desk lodging, and chapter maps. Never invent medical outcomes, therapy guarantees, or legal advice.
{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}
