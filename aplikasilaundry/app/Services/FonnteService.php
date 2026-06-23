<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FonnteService
{
    protected ?string $token;
    protected string $apiUrl = 'https://api.fonnte.com/send';

    public function __construct()
    {
        $this->token = config('services.fonnte.token');
    }

    /**
     * Kirim notifikasi WhatsApp menggunakan Fonnte API.
     *
     * @param string $target Nomor HP tujuan (misal: 08123456789 atau 628123456789)
     * @param string $message Isi pesan WhatsApp
     * @return bool True jika berhasil dikirim, False jika gagal
     */
    public function sendWhatsApp(string $target, string $message): bool
    {
        if (empty($this->token)) {
            Log::warning('Fonnte API Token tidak dikonfigurasi. Pesan tidak dikirim: ' . $message);
            return false;
        }

        if (empty($target)) {
            Log::warning('Target nomor telepon kosong. Pesan tidak dikirim: ' . $message);
            return false;
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => $this->token,
            ])->asForm()->post($this->apiUrl, [
                'target'      => $target,
                'message'     => $message,
                'countryCode' => '62', // Default Indonesia
            ]);

            if ($response->successful()) {
                $data = $response->json();
                if (isset($data['status']) && $data['status'] === true) {
                    Log::info("WhatsApp berhasil dikirim ke {$target} via Fonnte.");
                    return true;
                }
                Log::error("Fonnte API error response untuk {$target}: " . json_encode($data));
                return false;
            }

            Log::error("Gagal terhubung ke Fonnte API untuk {$target}. Status: " . $response->status() . " Body: " . $response->body());
            return false;
        } catch (\Exception $e) {
            Log::error("Exception saat mengirim WhatsApp ke {$target} via Fonnte: " . $e->getMessage());
            return false;
        }
    }
}
