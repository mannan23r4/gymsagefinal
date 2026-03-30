<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Web3\Web3;
use Web3\Providers\HttpProvider;
use Web3\RequestManagers\HttpRequestManager;

class WalletConnectController extends Controller
{
    public function connect(Request $request)
    {
        $infuraId = '44eff8c1b80040c68c9c986257c32964';
        $rpcUrl = "https://mainnet.infura.io/v3/{$infuraId}";

        $httpProvider = new HttpProvider(new HttpRequestManager($rpcUrl, 10));
        $web3 = new Web3($httpProvider);

        try {
            $accounts = $web3->eth->getAccounts();
            return response()->json([
                'accounts' => $accounts,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
