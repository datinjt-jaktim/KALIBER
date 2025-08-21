<?php
namespace App\Services;
use Illuminate\Support\Facades\Http;

class WhatsappService
{
    protected $apiUrl = 'https://api.fonnte.com/send';
    protected $token;

    public function __construct()
    {
        $this->token = env('FONNTE_TOKEN');
    }

    public function send($phone, $message)
    {
        if (empty($this->token)) {
            // Token not configured - return fake response for local testing
            return ['ok'=>false,'message'=>'FONNTE_TOKEN not set'];
        }
        $res = Http::withHeaders(['Authorization' => $this->token])
            ->post($this->apiUrl, ['target'=>$phone,'message'=>$message]);
        return $res->json();
    }
}
