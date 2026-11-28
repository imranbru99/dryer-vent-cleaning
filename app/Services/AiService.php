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
            'q' => 'price cost how much estimate quote cleaning',
            'a' => 'Most residential dryer vent cleanings at Ventwright Dryer Care run $149–$279 depending on run length, roof access, and whether a camera inspection is included. Multifamily stacks and long commercial runs are quoted after a site walk across Columbus and Central Ohio.',
        ],
        [
            'q' => 'schedule appointment book visit when available',
            'a' => 'We schedule Mon–Sat. Call (614) 555-0174, use the contact form, or WhatsApp us. Spring and fall slots fill with rental turnovers — request early for Dublin, Westerville, and Upper Arlington.',
        ],
        [
            'q' => 'fire lint risk smell burning hot dryer',
            'a' => 'Lint is highly flammable. Scorched smells, hot exterior caps, or dryers that need 2–3 cycles are warning signs. Clear the trap after every load, keep the transition hose short and smooth, and schedule a full-run cleaning — never ignore a burning odor.',
        ],
        [
            'q' => 'camera inspection video nest crushed duct',
            'a' => 'Camera inspections find crushed ducts, disconnected joints, bird nests, and moisture damage that a brush alone can miss. We provide a written report with stills — useful for home sales and property managers.',
        ],
        [
            'q' => 'how often annual frequency clean',
            'a' => 'Most households benefit from a professional full-run cleaning every 12–18 months — sooner with pets, large families, or long duct runs. Multifamily laundry rooms often need quarterly or semi-annual service.',
        ],
        [
            'q' => 'booster fan long run upstairs',
            'a' => 'If your dryer duct exceeds manufacturer length or turn limits, a booster fan restores safe exhaust. We measure the run, clean first, then size and support install so the dryer does not overheat.',
        ],
        [
            'q' => 'cap bird damper roof wall exterior',
            'a' => 'Stuck dampers and nest-filled caps choke airflow. We fit metal bird-guard terminations, reseal penetrations, and confirm flaps open under dryer pressure so moisture leaves the duct.',
        ],
        [
            'q' => 'clothes wet slow dry time humidity',
            'a' => 'Slow dry times usually mean restricted venting, not a failing dryer. After we clear the run, most customers see shorter cycles. We also check for crushed elbows and vinyl hose that should be replaced with rigid or semi-rigid metal.',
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
            'blog' => "Write a concise SEO blog post outline and intro for a dryer vent cleaning company about: {$prompt}",
            'description' => "Write a compelling product/service description for dryer vent cleaning, inspection, or airflow repair: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for a dryer vent cleaning ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this dryer vent operations issue with clear steps: {$prompt}",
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

        return 'Thanks for reaching Ventwright Dryer Care. We clean, inspect, and restore dryer vent airflow across Columbus and Central Ohio. Ask about pricing, lint fire risk, camera inspections, or booking — or call (614) 555-0174.';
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
                        'content' => 'You are the Ventwright Dryer Care assistant for a Columbus, OH dryer vent cleaning SME (residential cleaning, multifamily stacks, camera inspections, booster fans, exterior caps). Be concise and practical. Never invent illegal claims. Encourage lint trap cleaning and professional service for burning smells or overheating dryers.',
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
                            ['text' => "You are Ventwright Dryer Care assistant (Columbus dryer vent cleaning/inspection). Answer briefly:\n{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}
