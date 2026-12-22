<?php

use CodeIgniter\Config\Factories;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;

/**
 * Fase 7 & 8: API Contract, Flutter Backward-Compatibility, RBAC, and Ownership Security Tests.
 * Runs against the real MySQL `siram_tumbuh` database (default group) and cleans up synthetic rows in tearDown().
 *
 * @internal
 */
final class AdaptiveApiSecurityTest extends CIUnitTestCase
{
    use FeatureTestTrait;

    private \CodeIgniter\Database\BaseConnection $conn;
    private string $apiKey = 'MitraRizkiSecureApiKey2026';
    private array $createdUserIds = [];
    private array $createdRequestIds = [];
    private array $createdSessionUuids = [];

    protected function setUp(): void
    {
        parent::setUp();

        // Point CI4 Database config (both default & tests group) to MySQL `siram_tumbuh` for real API feature tests
        $dbConfig = config(\Config\Database::class);
        $dbConfig->tests = $dbConfig->default;
        $dbConfig->defaultGroup = 'default';
        $instancesProp = new \ReflectionProperty(\CodeIgniter\Database\Config::class, 'instances');
        $instancesProp->setValue(null, []);

        $this->conn   = \Config\Database::connect('default');
        $this->apiKey = (string) (env('SIRAM_API_KEY') ?: 'MitraRizkiSecureApiKey2026');
    }

    protected function tearDown(): void
    {
        if (!empty($this->createdRequestIds)) {
            $this->conn->table('custom_request_status_histories')
                ->whereIn('custom_request_id', $this->createdRequestIds)
                ->delete();
            $this->conn->table('custom_landscape_requests')
                ->whereIn('id', $this->createdRequestIds)
                ->delete();
        }

        if (!empty($this->createdSessionUuids)) {
            $rows = $this->conn->table('recommendation_sessions')
                ->select('id')
                ->whereIn('session_uuid', $this->createdSessionUuids)
                ->get()
                ->getResultArray();
            $sids = array_column($rows, 'id');
            if (!empty($sids)) {
                $resRows = $this->conn->table('recommendation_results')
                    ->select('id')
                    ->whereIn('session_id', $sids)
                    ->get()
                    ->getResultArray();
                $rids = array_column($resRows, 'id');
                if (!empty($rids)) {
                    $this->conn->table('recommendation_result_items')->whereIn('result_id', $rids)->delete();
                }
                $this->conn->table('recommendation_results')->whereIn('session_id', $sids)->delete();
                $this->conn->table('recommendation_explanations')->whereIn('session_id', $sids)->delete();
                $this->conn->table('recommendation_inputs')->whereIn('session_id', $sids)->delete();
                $this->conn->table('recommendation_sessions')->whereIn('id', $sids)->delete();
            }
        }

        if (!empty($this->createdUserIds)) {
            $this->conn->table('users')->whereIn('id', $this->createdUserIds)->delete();
        }

        parent::tearDown();
    }

    private function createTestUser(string $role, string $suffix): array
    {
        $email = "test_{$role}_{$suffix}_" . bin2hex(random_bytes(3)) . '@siram-test.local';
        $this->conn->table('users')->insert([
            'name'          => 'Test ' . ucfirst($role) . ' ' . $suffix,
            'email'         => $email,
            'password_hash' => password_hash('Secret123!', PASSWORD_BCRYPT),
            'phone'         => '081200000001',
            'role'       => $role,
            'status'     => 'active',
            'created_at' => date('Y-m-d H:i:s'),
        ]);
        $id = (int) $this->conn->insertID();
        $this->createdUserIds[] = $id;

        return [
            'id'    => $id,
            'email' => $email,
            'role'  => $role,
            'token' => $this->signToken($id, $role),
        ];
    }

    private function signToken(int $uid, string $role): string
    {
        $secret  = (string) (env('encryption.key') ?: getenv('encryption.key') ?: 'MitraRizkiPontianakSecretKey2026');
        $payload = [
            'uid'  => $uid,
            'role' => $role,
            'exp'  => time() + 3600,
        ];
        $payloadB64 = rtrim(strtr(base64_encode(json_encode($payload)), '+/', '-_'), '=');
        $sig        = hash_hmac('sha256', $payloadB64, $secret);
        return $payloadB64 . '.' . $sig;
    }

    public function testApiRejectsMissingApiKey(): void
    {
        $res = $this->get('/api/recommendations/options');
        $res->assertStatus(401);
    }

    public function testFlutterLegacySpkThemesAndCriteriaRemainUnbroken(): void
    {
        $themesRes = $this->withHeaders(['X-API-KEY' => $this->apiKey])->get('/api/spk/themes');
        $themesRes->assertStatus(200);
        $themesJson = json_decode($themesRes->getJSON(), true);
        $this->assertTrue($themesJson['success']);
        $this->assertCount(7, $themesJson['data'], '7 tema katalog existing wajib tetap utuh');

        $critRes = $this->withHeaders(['X-API-KEY' => $this->apiKey])->get('/api/spk/criteria');
        $critRes->assertStatus(200);
        $critJson = json_decode($critRes->getJSON(), true);
        $this->assertTrue($critJson['success']);
        $this->assertNotEmpty($critJson['data']['criteria']);
    }

    public function testFlutterLegacyCalculateSawPreservesAllExpectedContractFields(): void
    {
        $res = $this->withHeaders(['X-API-KEY' => $this->apiKey])
            ->withBodyFormat('json')
            ->post('/api/spk/calculate-saw', [
                'luas_m2'           => 20,
                'bidang'            => 'horizontal',
                'anggaran_maksimal' => 15000000,
                'preferences'       => [1 => 5, 2 => 3, 5 => 'F1'],
            ]);

        $res->assertStatus(200);
        $json = json_decode($res->getJSON(), true);
        $this->assertTrue($json['success']);
        $this->assertTrue($json['data']['has_eligible']);
        $this->assertNotEmpty($json['data']['recommendations']);

        $top = $json['data']['recommendations'][0];
        // Field yang dipakai Flutter consultation_chat_screen.dart
        foreach (['kode_alternatif', 'tema_rekomendasi', 'deskripsi', 'match_percentage', 'estimasi_range', 'rincian_biaya', 'detail_material'] as $key) {
            $this->assertArrayHasKey($key, $top, "Field Flutter legacy '{$key}' harus tetap tersedia");
        }

        // Field filtered_out yang dipakai Flutter
        $this->assertNotEmpty($json['data']['filtered_out']);
        $fo = $json['data']['filtered_out'][0];
        foreach (['kode', 'tema', 'estimasi_rab', 'status', 'alasan_filter'] as $key) {
            $this->assertArrayHasKey($key, $fo, "Field filtered_out '{$key}' harus tetap tersedia");
        }
    }

    public function testAdaptiveOptionsAndEnvironmentalProfileDoNotAssumePontianak(): void
    {
        $optRes = $this->withHeaders(['X-API-KEY' => $this->apiKey])->get('/api/recommendations/options');
        $optRes->assertStatus(200);
        $optJson = json_decode($optRes->getJSON(), true);
        $this->assertTrue($optJson['success']);
        $this->assertSame(25.0, (float) $optJson['data']['spk_config']['c1_weight']);
        $this->assertSame(30.0, (float) $optJson['data']['spk_config']['c2_weight']);
        $this->assertSame(20.0, (float) $optJson['data']['spk_config']['c4_weight']);
        $this->assertSame(25.0, (float) $optJson['data']['spk_config']['c5_weight']);
        $this->assertTrue($optJson['data']['spk_config']['c3_hard_filter_enabled']);

        // Pontianak -> verified_profile
        $ptkRes = $this->withHeaders(['X-API-KEY' => $this->apiKey])
            ->get('/api/recommendations/environmental-profile?country=Indonesia&province=Kalimantan+Barat&city=Kota+Pontianak');
        $ptkRes->assertStatus(200);
        $ptkJson = json_decode($ptkRes->getJSON(), true);
        $this->assertSame('verified_profile', $ptkJson['data']['profile_resolution_status']);
        $this->assertNotEmpty($ptkJson['data']['profile']);

        // Wilayah luar Kalbar -> unknown_region (TIDAK boleh fallback ke Pontianak)
        $bdgRes = $this->withHeaders(['X-API-KEY' => $this->apiKey])
            ->get('/api/recommendations/environmental-profile?country=Indonesia&province=Jawa+Barat&city=Kota+Bandung');
        $bdgRes->assertStatus(200);
        $bdgJson = json_decode($bdgRes->getJSON(), true);
        $this->assertSame('unknown_region', $bdgJson['data']['profile_resolution_status']);
        $this->assertNull($bdgJson['data']['profile']);
    }

    public function testAdaptiveEvaluateAndSessionDetailHideInternalAdminNotes(): void
    {
        $evalRes = $this->withHeaders(['X-API-KEY' => $this->apiKey])
            ->withBodyFormat('json')
            ->post('/api/recommendations/evaluate', [
                'country'               => 'Indonesia',
                'province'              => 'Kalimantan Barat',
                'city_regency'          => 'Kota Pontianak',
                'area_type'             => 'outdoor',
                'orientation'           => 'horizontal',
                'area_m2'               => 20,
                'budget_max'            => 15000000,
                'primary_function_code' => 'FN_ESTETIKA',
                'light_level'           => 5,
                'maintenance_score'     => 3,
            ]);

        $evalRes->assertStatus(200);
        $evalJson = json_decode($evalRes->getJSON(), true);
        $this->assertTrue($evalJson['success']);
        $uuid = $evalJson['data']['session_uuid'] ?? null;
        $this->assertNotEmpty($uuid);
        $this->createdSessionUuids[] = $uuid;

        $sessRes = $this->withHeaders(['X-API-KEY' => $this->apiKey])
            ->get('/api/recommendations/sessions/' . $uuid);
        $sessRes->assertStatus(200);
        $sessJson = json_decode($sessRes->getJSON(), true);
        $this->assertArrayNotHasKey('admin_notes', $sessJson['data']['session']);
    }

    public function testAdminEndpointsEnforceStrictRbac(): void
    {
        $client = $this->createTestUser('client', 'rbac');
        $admin  = $this->createTestUser('admin', 'rbac');

        $endpoints = [
            '/api/admin/environmental-profiles',
            '/api/admin/landscape-catalog',
            '/api/admin/recommendations',
            '/api/admin/custom-requests',
        ];

        foreach ($endpoints as $uri) {
            // 1. Tanpa Bearer token -> 403
            $unauth = $this->withHeaders(['X-API-KEY' => $this->apiKey])->get($uri);
            $unauth->assertStatus(403, "Endpoint {$uri} wajib menolak request tanpa Bearer token");

            // 2. Bearer token client -> 403
            $asClient = $this->withHeaders([
                'X-API-KEY'     => $this->apiKey,
                'Authorization' => 'Bearer ' . $client['token'],
            ])->get($uri);
            $asClient->assertStatus(403, "Endpoint {$uri} wajib menolak user role=client");

            // 3. Bearer token admin -> 200
            $asAdmin = $this->withHeaders([
                'X-API-KEY'     => $this->apiKey,
                'Authorization' => 'Bearer ' . $admin['token'],
            ])->get($uri);
            $asAdmin->assertStatus(200, "Endpoint {$uri} harus dapat diakses oleh role=admin");
        }
    }

    public function testCustomRequestOwnershipProtectionAndNoInternalLeak(): void
    {
        $clientA = $this->createTestUser('client', 'ownerA');
        $clientB = $this->createTestUser('client', 'otherB');

        // 1. /custom-requests/mine tanpa token -> 401
        $this->withHeaders(['X-API-KEY' => $this->apiKey])
            ->get('/api/custom-requests/mine')
            ->assertStatus(401);

        // 2. Client A mengajukan custom request
        $createRes = $this->withHeaders([
            'X-API-KEY'     => $this->apiKey,
            'Authorization' => 'Bearer ' . $clientA['token'],
        ])->withBodyFormat('json')->post('/api/custom-requests', [
            'customer_name'         => 'Client A',
            'customer_email'        => $clientA['email'],
            'location_city'         => 'Kota Bandung',
            'area_type'             => 'outdoor',
            'orientation'           => 'horizontal',
            'area_m2'               => 50,
            'budget_max'            => 4000000,
            'primary_function_code' => 'FN_ESTETIKA',
            'unmet_reason_code'     => 'budget_below_minimum',
            'customer_notes'        => 'Butuh pengerjaan bertahap.',
        ]);

        $createRes->assertStatus(201);
        $created = json_decode($createRes->getJSON(), true);
        $reqId   = (int) ($created['data']['id'] ?? 0);
        $this->assertGreaterThan(0, $reqId);
        $this->createdRequestIds[] = $reqId;

        // Sisipkan admin_notes & internal_note langsung di DB untuk verifikasi tidak pernah bocor ke client
        $this->conn->table('custom_landscape_requests')
            ->where('id', $reqId)
            ->update(['admin_notes' => 'CONFIDENTIAL_ADMIN_INTERNAL_NOTE']);

        // 3. Client B TIDAK BOLEH melihat atau membalas milik Client A -> 403
        $this->withHeaders([
            'X-API-KEY'     => $this->apiKey,
            'Authorization' => 'Bearer ' . $clientB['token'],
        ])->get('/api/custom-requests/' . $reqId)->assertStatus(403);

        $this->withHeaders([
            'X-API-KEY'     => $this->apiKey,
            'Authorization' => 'Bearer ' . $clientB['token'],
        ])->withBodyFormat('json')->post('/api/custom-requests/' . $reqId . '/reply-info', [
            'message' => 'Percobaan penyusupan',
        ])->assertStatus(403);

        // 4. Client A dapat mengakses miliknya sendiri, tanpa kebocoran admin_notes
        $ownRes = $this->withHeaders([
            'X-API-KEY'     => $this->apiKey,
            'Authorization' => 'Bearer ' . $clientA['token'],
        ])->get('/api/custom-requests/' . $reqId);

        $ownRes->assertStatus(200);
        $ownJson = json_decode($ownRes->getJSON(), true);
        $this->assertArrayNotHasKey('admin_notes', $ownJson['data']);
        $this->assertStringNotContainsString('CONFIDENTIAL_ADMIN_INTERNAL_NOTE', $ownRes->getJSON());
    }
}
