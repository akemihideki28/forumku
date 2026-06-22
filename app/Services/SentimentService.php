<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SentimentService
{
    private string $apiKey;
    private string $model   = 'claude-sonnet-4-20250514';
    private int    $timeout = 15;

    private array $badWords = [
        'anjing', 'anjir', 'anying', 'anjrit',
        'bangsat', 'bangke', 'bangkee',
        'bajingan', 'kontol', 'memek', 'pepek', 'titit',
        'ngentot', 'ngewe', 'entot',
        'jancok', 'janc0k', 'dancok', 'diamput',
        'kampret', 'keparat', 'brengsek',
        'tai', 'taik', 'tahi',
        'goblok', 'goblog', 'gb0k', 'g0bl0k',
        'idiot', 'tolol', 'dungu',
        'monyet', 'babi', 'celeng', 'asu',
        'jangkrik', 'sundala',
        'setan', 'iblis', 'laknat',
        'sialan', 'kurang ajar', 'bedebah',
        'pukimak', 'kimak', 'bego',

        // Bahasa Inggris
        'fuck', 'f*ck', 'shit', 'bitch', 'asshole', 'bastard',
        'idiot', 'stupid', 'moron', 'dumbass', 'retard',
        'cunt', 'dick', 'cock', 'pussy',
        'motherfucker', 'mf', 'stfu', 'kys',
        'loser', 'freak', 'ugly',
    ];

    public function __construct()
    {
        $this->apiKey = config('sentiment.api_key');
    }

    public function analyze(string $text): array
    {
        // Lapis 0: komentar pendek tanpa kata kasar → langsung approved
        if (mb_strlen(trim($text)) <= 20 && !$this->containsBadWord($text)) {
            return [
                'sentiment'            => 'positive',
                'status'               => 'approved',
                'message'              => null,
                'contains_profanity'   => false,
                'contains_sarcasm'     => false,
                'contains_bullying'    => false,
                'contains_hate_speech' => false,
                'risk_level'           => 'low',
            ];
        }

        // Lapis 1: filter kata kasar — langsung tolak
        if ($this->containsBadWord($text)) {
            return [
                'sentiment'            => 'negative',
                'status'               => 'rejected',
                'message'              => 'Komentar mengandung kata kasar atau makian.',
                'contains_profanity'   => true,
                'contains_sarcasm'     => false,
                'contains_bullying'    => false,
                'contains_hate_speech' => false,
                'risk_level'           => 'high',
            ];
        }

        // Lapis 2: analisis AI untuk yang lebih kompleks
        try {
            $response = Http::timeout($this->timeout)
                ->withHeaders([
                    'x-api-key'         => $this->apiKey,
                    'anthropic-version' => '2023-06-01',
                    'Content-Type'      => 'application/json',
                ])
                ->post('https://api.anthropic.com/v1/messages', [
                    'model'      => $this->model,
                    'max_tokens' => 300,
                    'system'     => $this->systemPrompt(),
                    'messages'   => [
                        ['role' => 'user', 'content' => "Analisis komentar ini: \"{$text}\""],
                    ],
                ]);

            if ($response->failed()) {
                Log::error('SentimentService gagal', ['status' => $response->status()]);
                return $this->fallback();
            }

            $raw    = $response->json('content.0.text', '{}');
            $clean  = preg_replace('/```json|```/', '', $raw);
            $result = json_decode(trim($clean), true);

            if (!$result || !isset($result['sentiment'])) {
                return $this->fallback();
            }

            return [
                'sentiment'            => $result['sentiment'],
                'status'               => $this->resolveStatus($result['sentiment']),
                'message'              => $this->resolveMessage($result),
                'contains_profanity'   => $result['contains_profanity']   ?? false,
                'contains_sarcasm'     => $result['contains_sarcasm']     ?? false,
                'contains_bullying'    => $result['contains_bullying']    ?? false,
                'contains_hate_speech' => $result['contains_hate_speech'] ?? false,
                'risk_level'           => $result['risk_level']           ?? 'low',
            ];

        } catch (\Throwable $e) {
            Log::error('SentimentService exception', ['msg' => $e->getMessage()]);
            return $this->fallback();
        }
    }

    private function containsBadWord(string $text): bool
    {
        $normalized = mb_strtolower($text);
        $normalized = strtr($normalized, ['0' => 'o', '3' => 'e', '1' => 'i', '4' => 'a', '@' => 'a']);
        $normalized = preg_replace('/(.)\1{2,}/', '$1$1', $normalized);

        foreach ($this->badWords as $word) {
            if (str_contains($normalized, mb_strtolower($word))) {
                return true;
            }
        }

        return false;
    }

    private function resolveStatus(string $sentiment): string
    {
        return match ($sentiment) {
            'negative' => 'rejected',
            'neutral'  => 'review',
            default    => 'approved',
        };
    }

    private function resolveMessage(array $result): string
    {
        if ($result['sentiment'] !== 'negative') return '';
        if (!empty($result['contains_bullying']))    return 'Komentar mengandung perundungan (bullying).';
        if (!empty($result['contains_hate_speech'])) return 'Komentar mengandung ujaran kebencian.';
        if (!empty($result['contains_profanity']))   return 'Komentar mengandung kata kasar atau makian.';
        return 'Komentar tidak dapat dikirim karena mengandung konten negatif.';
    }

    private function fallback(): array
    {
        return [
            'sentiment'            => 'neutral',
            'status'               => 'review',
            'message'              => '',
            'contains_profanity'   => false,
            'contains_sarcasm'     => false,
            'contains_bullying'    => false,
            'contains_hate_speech' => false,
            'risk_level'           => 'low',
        ];
    }

    private function systemPrompt(): string
    {
        return <<<PROMPT
Kamu adalah sistem moderasi komentar forum akademik Indonesia.
Kembalikan HANYA JSON tanpa markdown, tanpa penjelasan.

Format:
{
  "sentiment": "positive" | "negative" | "neutral",
  "contains_profanity": true | false,
  "contains_sarcasm": true | false,
  "contains_bullying": true | false,
  "contains_hate_speech": true | false,
  "risk_level": "low" | "medium" | "high"
}

Aturan:
- positive  : sopan, membangun, suportif, pertanyaan wajar, pujian
- negative  : ancaman, serangan personal, ujaran kebencian, bullying
- neutral   : ambigu, sarkasme halus, tidak jelas maksudnya
PROMPT;
    }
}