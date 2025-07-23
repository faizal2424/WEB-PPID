<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use GuzzleHttp\Client;
use Illuminate\Http\Response;

class ChatbotProxyController extends Controller
{
    public function proxyChat(Request $request)
    {
        try {
            $client = new Client();
            $url_chat = 'https://cerdas.or-g.net/webhook/cerdas-chat';
            $url_web = 'https://arjuna.semarangkab.go.id/n8n/webhook-test/arjuna-chat';
            $res = $client->post($url_chat, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/json',
                ],
                'json' => $request->all(),
                'timeout' => 10,
            ]);

            $body = $res->getBody()->getContents();
            $statusCode = $res->getStatusCode();

            return response($body, $statusCode)
                ->header('Content-Type', 'application/json')
                ->header('Access-Control-Allow-Origin', '*')
                ->header('Access-Control-Allow-Methods', 'POST, OPTIONS')
                ->header('Access-Control-Allow-Headers', 'Content-Type');

        } catch (\Exception $e) {
            return response()->json([
                'error' => true,
                'message' => 'Gagal menghubungi chatbot Cerdas.',
                'details' => $e->getMessage()
            ], 500);
        }
    }
}
