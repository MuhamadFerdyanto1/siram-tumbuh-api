<?php

namespace App\Controllers\Api;

use App\Models\LandscapeFunctionModel;
use App\Models\LandscapeStyleModel;
use App\Models\RecommendationExplanationModel;
use App\Models\RecommendationInputModel;
use App\Models\RecommendationResultItemModel;
use App\Models\RecommendationResultModel;
use App\Models\RecommendationSessionModel;
use App\Models\SpkConfigurationModel;
use App\Services\Recommendation\EnvironmentalProfileResolver;
use App\Services\Recommendation\RecommendationOrchestrator;

class AdaptiveRecommendationController extends BaseApiController
{
    /**
     * GET /api/recommendations/options
     * Master dinamis untuk progressive form Customer Web & Flutter.
     */
    public function options()
    {
        $db = \Config\Database::connect();

        $styles = (new LandscapeStyleModel())
            ->where('is_active', 1)
            ->orderBy('sort_order', 'ASC')
            ->findAll();

        $functions = (new LandscapeFunctionModel())
            ->where('is_active', 1)
            ->orderBy('sort_order', 'ASC')
            ->findAll();

        $regions = $db->table('environmental_profile_regions r')
            ->select('r.country, r.province, r.city_regency, r.district, p.profile_code, p.profile_name, p.validation_status')
            ->join('environmental_profiles p', 'p.id = r.environmental_profile_id', 'inner')
            ->where('r.is_active', 1)
            ->where('p.deleted_at', null)
            ->where('p.validation_status !=', 'deprecated')
            ->orderBy('p.validation_status', 'DESC')
            ->orderBy('r.city_regency', 'ASC')
            ->get()
            ->getResultArray();

        $config = (new SpkConfigurationModel())->getActiveConfig();

        return $this->sendResponse([
            'styles'           => $styles,
            'functions'        => $functions,
            'regions'          => $regions,
            'plant_categories' => [
                ['code' => 'hias', 'label' => 'Tanaman Hias Daun'],
                ['code' => 'berbunga', 'label' => 'Tanaman Berbunga'],
                ['code' => 'buah', 'label' => 'Tanaman Buah'],
                ['code' => 'herbal', 'label' => 'Tanaman Herbal / Obat'],
                ['code' => 'pangan', 'label' => 'Tanaman Pangan / Sayur'],
                ['code' => 'peneduh', 'label' => 'Tanaman Peneduh'],
                ['code' => 'tahan_kondisi', 'label' => 'Tahan Kering / Kondisi Ekstrem'],
                ['code' => 'groundcover', 'label' => 'Penutup Tanah / Rumput'],
            ],
            'spk_config' => [
                'version_code'             => $config['version_code'],
                'c1_weight'                => (float) $config['c1_weight'],
                'c2_weight'                => (float) $config['c2_weight'],
                'c3_hard_filter_enabled'   => (bool) $config['c3_hard_filter_enabled'],
                'c4_weight'                => (float) $config['c4_weight'],
                'c5_weight'                => (float) $config['c5_weight'],
                'large_scale_threshold_m2' => (float) $config['large_scale_threshold_m2'],
            ],
        ], 'Opsi konsultasi taman adaptif berhasil diambil', 200);
    }

    /**
     * GET /api/recommendations/environmental-profile?country=&province=&city=&district=
     */
    public function environmentalProfile()
    {
        $resolver = new EnvironmentalProfileResolver();
        $result = $resolver->resolve([
            'country'      => (string) ($this->request->getGet('country') ?? 'Indonesia'),
            'province'     => (string) ($this->request->getGet('province') ?? ''),
            'city_regency' => (string) ($this->request->getGet('city') ?? $this->request->getGet('city_regency') ?? ''),
            'district'     => (string) ($this->request->getGet('district') ?? ''),
            'area_type'    => (string) ($this->request->getGet('area_type') ?? 'outdoor'),
        ]);

        return $this->sendResponse($result, 'Status profil lingkungan wilayah berhasil diperiksa', 200);
    }

    /**
     * POST /api/recommendations/evaluate
     */
    public function evaluate()
    {
        $raw  = $this->request->getJSON(true) ?? $this->request->getPost();
        if (!is_array($raw)) {
            $raw = [];
        }

        $authUser     = $this->resolveAuthenticatedUser();
        $orchestrator = new RecommendationOrchestrator();
        $result       = $orchestrator->evaluate($raw, $authUser, true);

        if (!$result['ok']) {
            return $this->sendError($result['message'] ?? 'Validasi gagal', $result['status'] ?? 422, $result['errors'] ?? null);
        }

        return $this->sendResponse($result, $result['summary_reason'] ?? 'Evaluasi rekomendasi berhasil', 200);
    }

    /**
     * GET /api/recommendations/sessions/{uuid}
     */
    public function showSession($uuid = null)
    {
        $uuid = trim((string) $uuid);
        if ($uuid === '') {
            return $this->sendError('UUID sesi wajib diisi', 400);
        }

        $session = (new RecommendationSessionModel())->where('session_uuid', $uuid)->first();
        if (!$session) {
            return $this->sendError('Sesi rekomendasi tidak ditemukan', 404);
        }

        // Jika sesi milik user terautentikasi, pastikan hanya pemilik atau admin yang dapat mengakses
        $authUser = $this->resolveAuthenticatedUser();
        if (!empty($session['user_id'])) {
            if (!$authUser || ((int) $authUser['id'] !== (int) $session['user_id'] && ($authUser['role'] ?? '') !== 'admin')) {
                return $this->sendError('Anda tidak memiliki akses ke sesi rekomendasi ini', 403);
            }
        }

        $sid = (int) $session['id'];
        $input = (new RecommendationInputModel())->where('session_id', $sid)->first();
        $results = (new RecommendationResultModel())->where('session_id', $sid)->orderBy('rank_order', 'ASC')->findAll();
        $itemModel = new RecommendationResultItemModel();
        foreach ($results as &$r) {
            $r['items'] = $itemModel->where('result_id', (int) $r['id'])->findAll();
        }
        $explanations = (new RecommendationExplanationModel())->where('session_id', $sid)->orderBy('id', 'ASC')->findAll();

        // Jangan ekspos catatan internal admin ke endpoint publik/pelanggan
        unset($session['admin_review_notes']);

        return $this->sendResponse([
            'session'      => $session,
            'input'        => $input,
            'results'      => $results,
            'explanations' => $explanations,
        ], 'Detail sesi rekomendasi berhasil diambil', 200);
    }
}
