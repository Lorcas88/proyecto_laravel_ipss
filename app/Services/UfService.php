<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class UfService
{
    public function getUf()
    {
        return Cache::remember('valor_uf', 3600, function () {
            $response = Http::withOptions(['verify' => false])->get('https://mindicador.cl/api/uf');

            if ($response->successful()) {
                return $response->json()['serie'][0]['valor'];
            }

            return null;
        });
    }
}
