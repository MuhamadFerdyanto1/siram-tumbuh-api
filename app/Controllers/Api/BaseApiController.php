<?php

namespace App\Controllers\Api;

use App\Models\UserModel;
use CodeIgniter\RESTful\ResourceController;

class BaseApiController extends ResourceController
{
    protected $format = 'json';

    protected function sendResponse($data = null, $message = 'Success', $code = 200)
    {
        return $this->respond([
            'success' => true,
            'message' => $message,
            'data'    => $data,
            'errors'  => null,
        ], $code);
    }

    protected function sendError($message = 'Error occurred', $code = 400, $errors = null)
    {
        return $this->respond([
            'success' => false,
            'message' => $message,
            'data'    => null,
            'errors'  => $errors,
        ], $code);
    }

    protected function getTokenSecretKey(): string
    {
        return (string) (env('encryption.key') ?: getenv('encryption.key') ?: 'MitraRizkiPontianakSecretKey2026');
    }

    protected function generateSignedToken(array $user): string
    {
        $payload = [
            'uid'  => (int) $user['id'],
            'role' => $user['role'],
            'exp'  => time() + (86400 * 7),
        ];
        $payloadB64 = rtrim(strtr(base64_encode(json_encode($payload)), '+/', '-_'), '=');
        $sig = hash_hmac('sha256', $payloadB64, $this->getTokenSecretKey());
        return $payloadB64 . '.' . $sig;
    }

    protected function resolveAuthenticatedUser(): ?array
    {
        $authHeader = $this->request->getHeaderLine('Authorization');
        $token = '';
        if (preg_match('/Bearer\s+(.+)$/i', $authHeader, $matches)) {
            $token = trim($matches[1]);
        } else {
            $token = trim((string) ($this->request->getGet('token') ?? ''));
        }

        if ($token === '') {
            return null;
        }

        $parts = explode('.', $token);
        if (count($parts) !== 2) {
            return null;
        }

        [$payloadB64, $sig] = $parts;
        $expectedSig = hash_hmac('sha256', $payloadB64, $this->getTokenSecretKey());
        if (!hash_equals($expectedSig, $sig)) {
            return null;
        }

        $payload = json_decode(base64_decode(strtr($payloadB64, '-_', '+/')), true);
        if (!$payload || empty($payload['uid']) || ($payload['exp'] ?? 0) < time()) {
            return null;
        }

        $user = (new UserModel())->find((int) $payload['uid']);
        if (!$user || ($user['status'] ?? '') !== 'active') {
            return null;
        }

        return $user;
    }

    /**
     * Memastikan pemanggil adalah Admin terautentikasi (Bearer Token + role=admin).
     * Mengembalikan array user jika sah, atau null jika ditolak.
     */
    protected function requireAdminUser(): ?array
    {
        $user = $this->resolveAuthenticatedUser();
        if (!$user || ($user['role'] ?? '') !== 'admin') {
            return null;
        }
        return $user;
    }
}
