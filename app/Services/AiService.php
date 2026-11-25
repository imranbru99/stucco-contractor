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
            'q' => 'how long cure dry time brown coat finish',
            'a' => 'Traditional cement brown coats typically need several days of curing before finish (weather dependent). Acrylic finishes cure faster — often ready for light weather exposure within 24–48 hours. SierraCast schedules coats around Phoenix heat and monsoon humidity.',
        ],
        [
            'q' => 'stucco cost price estimate square foot',
            'a' => 'Most Phoenix Valley residential stucco projects run about $8–$18 per sq ft installed depending on system (repair vs full 3-coat), access, and texture. Remediations are quoted after inspection. Request a free site visit for an exact scope.',
        ],
        [
            'q' => 'three coat traditional acrylic finish systems',
            'a' => 'We install traditional three-coat cementitious stucco and acrylic finish systems over approved bases. Traditional offers mass and durability; acrylics offer flexibility and color range for desert temperature swings.',
        ],
        [
            'q' => 'crack repair peeling water intrusion moisture',
            'a' => 'Cracks and peeling often trace to movement, failed flashings, or irrigation splash-back. SierraCast diagnoses the wall assembly first, then stitches, keys, and texture-matches repairs — we do not just skim over wet sheathing.',
        ],
        [
            'q' => 'warranty maintenance clean color coat',
            'a' => 'Residential workmanship warranties typically cover finish failures from improper application for 5 years. Keep sprinklers off walls, clear weep screeds, and use breathable color coats — avoid film-forming house paint on stucco.',
        ],
        [
            'q' => 'new construction builder remodel commercial',
            'a' => 'We serve custom homes, production builders, and light commercial façades across Phoenix, Scottsdale, Mesa, and the East Valley. Jobs are sequenced with framers, roofers, and window crews.',
        ],
        [
            'q' => 'schedule appointment quote contact',
            'a' => 'Call or text (480) 555-0194, use the contact form, or WhatsApp us. Site visits for Phoenix, Scottsdale, Mesa, and East Valley cities are usually available within 2–3 business days.',
        ],
        [
            'q' => 'monsoon hail dust uv fade',
            'a' => 'Arizona UV fades unfinished cement and cheap paints. We specify UV-stable color coats and keep drainage paths open so monsoon water sheds instead of sitting behind the finish.',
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
            'blog' => "Write a concise SEO blog post outline and intro for a stucco contractor about: {$prompt}",
            'description' => "Write a compelling product/service description for stucco work: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for a stucco contractor SME ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this stucco operations issue with clear steps: {$prompt}",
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

        return 'Thanks for reaching SierraCast Stucco Co. We install traditional and acrylic stucco across the Phoenix Valley. Ask about 3-coat systems, crack repair, color coats, pricing, or scheduling—or call (480) 555-0194 for a free site visit.';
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
                        'content' => 'You are the SierraCast Stucco Co. assistant for a Phoenix, AZ stucco contractor. Be concise, practical, and focused on traditional 3-coat, acrylic finishes, repairs, and color coats. Never invent illegal claims.',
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
                            ['text' => "You are SierraCast Stucco Co. assistant (Phoenix Valley stucco). Answer briefly:\n{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}
