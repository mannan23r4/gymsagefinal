<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class CoinController extends Controller
{
    public function coinsdetails()
    {

        $apiKey = "03bfebdf-391f-49fd-879e-9f03820d2e07";
        $url = 'https://pro-api.coinmarketcap.com/v1/cryptocurrency/listings/latest';

        $response = Http::withHeaders([
            'Accepts' => 'application/json',
            'X-CMC_PRO_API_KEY' => $apiKey,
        ])->get($url, [
            'start' => 1,
            'limit' => 100,
            'convert' => 'USD',
        ]);

        return response()->json($response->json());
    }
   
    
}
