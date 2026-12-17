<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class ApiAuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $uri = $request->getUri()->getPath();
        if (strpos($uri, 'api/midtrans/notification') !== false || strpos($uri, 'api/uploads') !== false) {
            return;
        }

        $expectedKey = (string) (env('SIRAM_API_KEY') ?: 'MitraRizkiSecureApiKey2026');
        $apiKey      = (string) ($request->getHeaderLine('X-API-KEY') ?: ($request->getGet('api_key') ?? ''));

        if ($apiKey === '' || !hash_equals($expectedKey, $apiKey)) {
            $response = service('response');
            $response->setStatusCode(401);
            $response->setJSON([
                'success' => false,
                'message' => 'Unauthorized: API Key tidak valid atau tidak disediakan.',
                'data'    => null,
                'errors'  => null,
            ]);
            return $response;
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
