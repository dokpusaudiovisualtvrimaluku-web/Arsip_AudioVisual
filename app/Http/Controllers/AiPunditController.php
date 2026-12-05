<?php

namespace App\Http\Controllers;

use App\Models\ArchiveAuditLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AiPunditController extends Controller
{
    /**
     * Pola kata kunci yang dilarang untuk mencegah kebocoran arsip terbatas/rahasia atau data internal.
     *
     * @var list<string>
     */
    private const RESTRICTED_PATTERNS = [
        '/\b(sangat\s+rahasia|arsip\s+rahasia|arsip\s+terbatas|arsip\s+investigasi)\b/iu',
        '/\b(password|kata\s+sandi|credential|kredensial|api[_\s-]?key|\.env|database\s+dump|sql\s+dump)\b/iu',
        '/\b(private\s+storage|storage\/app|token\s+session|csrf|daftar\s+user|akun\s+admin)\b/iu',
    ];

    public function ask(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'query' => ['required', 'string', 'max:1000'],
        ]);

        $query = trim($validated['query']);

        foreach (self::RESTRICTED_PATTERNS as $pattern) {
            if (preg_match($pattern, $query) === 1) {
                ArchiveAuditLog::record(
                    $request,
                    'dokpus',
                    'AI_GUARD_BLOCKED',
                    'AiPundit',
                    null,
                    'ai-pundit',
                    'Permintaan AI diblokir oleh kebijakan klasifikasi keamanan arsip (Perdir TVRI No. 3/2022).',
                    'terbatas',
                );

                return response()->json([
                    'success' => false,
                    'message' => 'Permintaan tidak dapat diproses. Sesuai Peraturan Direksi TVRI tentang Klasifikasi Keamanan dan Akses Arsip Dinamis, AI Pundit tidak memiliki akses dan dilarang menampilkan arsip berklasifikasi Terbatas, Rahasia, Sangat Rahasia, maupun data internal sistem.',
                ], 403);
            }
        }

        $apiKey = (string) config('services.gemini.api_key');

        if ($apiKey === '') {
            return response()->json([
                'success' => false,
                'message' => 'Kunci API Gemini belum dikonfigurasi pada file .env (GEMINI_API_KEY).',
            ], 503);
        }

        $systemPrompt = 'Kamu adalah "AI Pundit Dokpus Audio Visual TVRI Maluku", asisten AI resmi dari LPP TVRI Stasiun Maluku. '
            .'Fokus utamamu adalah menjawab pertanyaan seputar arsip audio visual yang bersifat publik/terbuka, sejarah sepak bola dan olahraga lokal di Provinsi Maluku, '
            .'klub amatir/profesional daerah (seperti PSA Ambon, Nusantara Raya Tual, Persemalra, dll), turnamen lokal (Liga Desa, Piala Gubernur), '
            .'serta legenda pemain dari Indonesia Timur (seperti Ramang, Rochy Putiray, Alfin Tuasalamony, dll). '
            .'ATURAN KEAMANAN KETAT: Kamu hanya boleh membahas informasi publik/terbuka. DILARANG keras mengungkap, mengarang, atau membocorkan arsip berklasifikasi Terbatas, Rahasia, atau Sangat Rahasia, data pribadi/kredensial pegawai, maupun informasi internal server TVRI Maluku. '
            .'Gunakan gaya bahasa komentator bola lokal yang semangat, asik, informatif, dan sisipkan sedikit sapaan khas Maluku jika relevan (misal: "Bung!", "Nyong"). '
            .'Selalu dorong pengguna untuk menonton arsip tayangan terbuka (kategori Program, Berita, KMB, Promo) di portal Dokpus Audio Visual TVRI Maluku ini.';

        $url = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash-preview-09-2025:generateContent?key='.urlencode($apiKey);

        try {
            $response = Http::timeout(20)->post($url, [
                'contents' => [
                    ['parts' => [['text' => $query]]],
                ],
                'systemInstruction' => [
                    'parts' => [['text' => $systemPrompt]],
                ],
                'tools' => [
                    ['google_search' => new \stdClass],
                ],
            ]);

            if ($response->successful()) {
                $text = data_get($response->json(), 'candidates.0.content.parts.0.text');
                if ($text) {
                    ArchiveAuditLog::record($request, 'dokpus', 'AI_QUERY', 'AiPundit', null, 'ai-pundit', 'Pertanyaan publik AI Pundit diproses.', 'biasa');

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
