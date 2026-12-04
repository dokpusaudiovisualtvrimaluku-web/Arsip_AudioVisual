<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AiPunditController extends Controller
{
    public function ask(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'query' => ['required', 'string', 'max:1000'],
        ]);

        $apiKey = (string) config('services.gemini.api_key');

        if ($apiKey === '') {
            return response()->json([
                'success' => false,
                'message' => 'Kunci API Gemini belum dikonfigurasi pada file .env (GEMINI_API_KEY).',
            ], 503);
        }

        $systemPrompt = 'Kamu adalah "AI Pundit Dokpus Audio Visual TVRI Maluku", asisten AI resmi dari LPP TVRI Stasiun Maluku. '
            . 'Fokus utamamu adalah menjawab pertanyaan seputar arsip audio visual, sejarah sepak bola dan olahraga lokal di Provinsi Maluku, '
            . 'klub amatir/profesional daerah (seperti PSA Ambon, Nusantara Raya Tual, Persemalra, dll), turnamen lokal (Liga Desa, Piala Gubernur), '
            . 'serta legenda pemain dari Indonesia Timur (seperti Ramang, Rochy Putiray, Alfin Tuasalamony, dll). '
            . 'Gunakan gaya bahasa komentator bola lokal yang semangat, asik, informatif, dan sisipkan sedikit sapaan khas Maluku jika relevan (misal: "Bung!", "Nyong"). '
            . 'Selalu dorong pengguna untuk menonton arsip tayangannya (kategori Program, Berita, KMB, Promo) di portal Dokpus Audio Visual TVRI Maluku ini.';

        $url = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash-preview-09-2025:generateContent?key=' . urlencode($apiKey);

        try {
            $response = Http::timeout(20)->post($url, [
                'contents' => [
                    ['parts' => [['text' => $validated['query']]]],
                ],
                'systemInstruction' => [
                    'parts' => [['text' => $systemPrompt]],
                ],
                'tools' => [
                    ['google_search' => new \stdClass()],
                ],
            ]);

            if ($response->successful()) {
                $text = data_get($response->json(), 'candidates.0.content.parts.0.text');
                if ($text) {
                    return response()->json([
                        'success' => true,
                        'text' => $text,
                    ]);
                }
            }
        } catch (\Throwable) {
            // Fall through to error response
        }

        return response()->json([
            'success' => false,
            'message' => 'Gagal menghubungi layanan AI.',
        ], 502);
    }
}
