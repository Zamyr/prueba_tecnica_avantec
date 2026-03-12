<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Exception;

class ExternalApiService
{
    public function getRandomData(): string
    {
        $response = Http::get('https://jsonplaceholder.typicode.com/posts/' . rand(1, 100));

        if ($response->failed()) {
            throw new Exception("Error al consultar la API externa");
        }

        return $response->json()['title'];
    }
}