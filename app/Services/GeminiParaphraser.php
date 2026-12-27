<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class GeminiParaphraser
{
    private const ENDPOINT = 'https://generativelanguage.googleapis.com/v1beta/models/%s:generateContent';

    public function paraphrase(string $story, string $competition, string $role): string
    {
        $key = config('services.gemini.key');

        if (blank($key)) {
            throw new RuntimeException('Fitur AI belum diaktifkan. Admin perlu mengisi GEMINI_API_KEY di file .env.');
        }

        try {
            $response = Http::timeout(config('services.gemini.timeout'))
                ->withHeaders(['x-goog-api-key' => $key])
                ->post(sprintf(self::ENDPOINT, config('services.gemini.model')), [
                    'systemInstruction' => ['parts' => [['text' => $this->instruction()]]],
                    'contents' => [[
                        'role' => 'user',
                        'parts' => [['text' => "Lomba: {$competition}\nPeran: {$role}\n\nCerita asli:\n{$story}"]],
                    ]],
                    'generationConfig' => ['maxOutputTokens' => 4096],
                ]);
        } catch (ConnectionException) {
            throw new RuntimeException('Tidak bisa terhubung ke layanan AI. Coba lagi beberapa saat lagi.');
        }

        if ($response->status() === 429) {
            throw new RuntimeException('Kuota AI sedang habis. Coba lagi nanti, ceritamu tetap aman tersimpan.');
        }

        $text = trim((string) $response->json('candidates.0.content.parts.0.text'));

        if ($response->failed() || $text === '') {
            throw new RuntimeException('AI gagal merapikan cerita kali ini. Ceritamu tidak berubah, silakan coba lagi.');
        }

        return $text;
    }

    private function instruction(): string
    {
        return <<<'TXT'
        Kamu membantu mahasiswa merapikan cerita pengalaman lomba untuk profil personal branding dan CV.
        Aturan:
        - Tulis ulang dalam Bahasa Indonesia yang rapi, profesional, dan tetap terdengar personal (sudut pandang orang pertama).
        - Jangan menambah fakta, angka, nama, atau pencapaian yang tidak ada di cerita asli.
        - Pertahankan semua fakta penting dari cerita asli.
        - Maksimal 2 paragraf pendek, tanpa judul, tanpa bullet, tanpa markdown.
        - Balas hanya dengan teks hasil parafrase.
        TXT;
    }
}
