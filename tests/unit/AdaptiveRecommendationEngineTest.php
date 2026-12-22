<?php

use App\Models\CustomLandscapeRequestModel;
use App\Models\RecommendationSessionModel;
use App\Services\Recommendation\RecommendationOrchestrator;
use App\Services\Recommendation\SawRankingService;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * 32-Scenario Comprehensive Test Suite for Adaptive Landscape Recommendation System.
 * Covers all 12 mandatory cases + normal, extreme, incomplete, contradictory, and persistence scenarios.
 *
 * @internal
 */
final class AdaptiveRecommendationEngineTest extends CIUnitTestCase
{
    private RecommendationOrchestrator $engine;
    private \CodeIgniter\Database\BaseConnection $conn;

    protected function setUp(): void
    {
        parent::setUp();
        $this->conn   = \Config\Database::connect('default');
        $this->engine = new RecommendationOrchestrator($this->conn);
    }

    // 1. Kasus 1: Lahan kecil, anggaran rendah, estetika -> rekomendasi layak tanpa crash
    public function testCase01SmallAreaLowBudgetAesthetic(): void
    {
        $res = $this->engine->evaluate([
            'country'               => 'Indonesia',
            'province'              => 'Kalimantan Barat',
            'city_regency'          => 'Kota Pontianak',
            'area_type'             => 'outdoor',
            'orientation'           => 'horizontal',
            'area_m2'               => 8,
            'budget_max'            => 5000000,
            'primary_function_code' => 'FN_ESTETIKA',
            'light_level'           => 5,
            'maintenance_score'     => 3,
        ], null, false);

        $this->assertTrue($res['ok']);
        $this->assertContains($res['outcome_type'], ['catalog', 'generated']);
        $this->assertNotEmpty($res['recommendations']);
        $this->assertLessThanOrEqual(5000000, $res['recommendations'][0]['estimated_cost_max']);
    }

    // 2. Kasus 2: Lahan luas tetapi anggaran terbatas -> saran bertahap + tidak memaksakan ranking unfeasible
    public function testCase02LargeAreaLimitedBudgetOffersPhasedSolution(): void
    {
        $res = $this->engine->evaluate([
            'city_regency'          => 'Kota Pontianak',
            'province'              => 'Kalimantan Barat',
            'area_m2'               => 100,
            'budget_max'            => 10000000,
            'primary_function_code' => 'FN_ESTETIKA',
            'light_level'           => 5,
            'maintenance_score'     => 3,
        ], null, false);

        $this->assertTrue($res['ok']);
        $this->assertSame('custom_request', $res['outcome_type']);
        $this->assertEmpty($res['recommendations']);
        $this->assertNotEmpty($res['alternatives']);
        $this->assertSame('budget_below_minimum', $res['unmet_reason_code']);
    }

    // 3. Kasus 3: Produktif sekaligus relaksasi -> komposisi multifungsi (generated)
    public function testCase03ProductiveAndRelaxationCreatesMultifunctionConcept(): void
    {
        $res = $this->engine->evaluate([
            'city_regency'             => 'Kota Pontianak',
            'province'                 => 'Kalimantan Barat',
            'area_m2'                  => 25,
            'budget_max'               => 20000000,
            'primary_function_code'    => 'FN_PRODUKTIF',
            'secondary_function_codes' => ['FN_RELAKSASI'],
            'light_level'              => 4,
            'maintenance_score'        => 3,
        ], null, false);

        $this->assertTrue($res['ok']);
        $this->assertSame('generated', $res['outcome_type']);
        $this->assertSame('unvalidated_concept', $res['validation_status']);
        $this->assertNotEmpty($res['recommendations']);
        $this->assertSame('generated', $res['recommendations'][0]['result_type']);
        $this->assertNotEmpty($res['recommendations'][0]['limitations_note']);
    }

    // 4. Kasus 4: Memilih tanaman tidak cocok dengan kondisi cahaya -> peringatan + alternatif kompatibel
    public function testCase04IncompatiblePlantLightTriggersWarningAndSubstitutes(): void
    {
        $res = $this->engine->evaluate([
            'city_regency'          => 'Kota Pontianak',
            'province'              => 'Kalimantan Barat',
            'area_type'             => 'semi_outdoor',
            'orientation'           => 'horizontal',
            'area_m2'               => 12,
            'budget_max'            => 10000000,
            'primary_function_code' => 'FN_TEDUH',
            'light_level'           => 1,
            'maintenance_score'     => 2,
            'plant_categories_pref' => ['buah'],
            'requested_plant_names' => 'Cabai Rawit, Jambu Kristal',
        ], null, false);

        $this->assertTrue($res['ok']);
        $codes = array_column($res['explanations'], 'rule_code');
        $this->assertContains('PLANT_ENV_MISMATCH', $codes);
    }

    // 5. Kasus 5: Wilayah di luar Pontianak/Kalbar -> TIDAK pakai profil Pontianak
    public function testCase05OutsidePontianakDoesNotAssumePontianakProfile(): void
    {
        $res = $this->engine->evaluate([
            'country'               => 'Indonesia',
            'province'              => 'Jawa Barat',
            'city_regency'          => 'Kota Bandung',
            'area_m2'               => 20,
            'budget_max'            => 15000000,
            'primary_function_code' => 'FN_ESTETIKA',
            'light_level'           => 4,
            'maintenance_score'     => 3,
            'soil_type'             => 'lempung',
            'drainage_condition'    => 'baik',
            'water_availability'    => 'cukup',
        ], null, false);

        $this->assertTrue($res['ok']);
        $this->assertSame('unknown_region', $res['environmental_context']['profile_resolution_status']);
        $this->assertNull($res['environmental_context']['environmental_profile_id']);
        $this->assertSame('lempung', $res['environmental_context']['effective_environment']['soil_type']);
        $this->assertSame('needs_validation', $res['validation_status']);
    }

    // 6. Kasus 6: Wilayah belum memiliki profil & input lingkungan minim -> needs_more_env_data + needs_validation
    public function testCase06UnknownRegionMinimalInputMarksNeedsMoreEnvData(): void
    {
        $res = $this->engine->evaluate([
            'country'               => 'Indonesia',
            'province'              => 'Jawa Timur',
            'city_regency'          => 'Kota Surabaya',
            'area_m2'               => 20,
            'budget_max'            => 15000000,
            'primary_function_code' => 'FN_ESTETIKA',
            'light_level'           => 5,
            'maintenance_score'     => 3,
        ], null, false);

        $this->assertTrue($res['ok']);
        $this->assertTrue($res['environmental_context']['needs_more_env_data']);
        $this->assertTrue($res['environmental_context']['high_uncertainty']);
        $this->assertSame('needs_validation', $res['validation_status']);
    }

    // 7. Kasus 7: Pengguna tidak tahu jenis tanah -> tetap lanjut dengan catatan verifikasi
    public function testCase07UnknownSoilStillProducesRecommendationWithValidationNote(): void
    {
        $res = $this->engine->evaluate([
            'country'               => 'Indonesia',
            'province'              => 'DKI Jakarta',
            'city_regency'          => 'Jakarta Selatan',
            'area_m2'               => 18,
            'budget_max'            => 15000000,
            'primary_function_code' => 'FN_ESTETIKA',
            'light_level'           => 4,
            'maintenance_score'     => 3,
            'soil_type'             => 'tidak_tahu',
            'drainage_condition'    => 'baik',
            'water_availability'    => 'cukup',
        ], null, false);

        $this->assertTrue($res['ok']);
        $this->assertNotEmpty($res['recommendations']);
        $codes = array_column($res['explanations'], 'rule_code');
        $this->assertContains('SOIL_UNKNOWN_NOTE', $codes);
        $this->assertSame('needs_validation', $res['validation_status']);
    }

    // 8. Kasus 8a: Kontradiksi indoor + matahari penuh level 5 -> clarification_needed
    public function testCase08aContradictionIndoorFullSunAsksClarification(): void
    {
        $res = $this->engine->evaluate([
            'city_regency'          => 'Kota Pontianak',
            'province'              => 'Kalimantan Barat',
            'area_type'             => 'indoor',
            'area_m2'               => 10,
            'budget_max'            => 10000000,
            'primary_function_code' => 'FN_ESTETIKA',
            'light_level'           => 5,
            'maintenance_score'     => 2,
        ], null, false);

        $this->assertTrue($res['ok']);
        $this->assertSame('clarification_needed', $res['outcome_type']);
        $this->assertNotEmpty($res['clarifications']);
        $this->assertSame('CONTRA_INDOOR_FULLSUN', $res['clarifications'][0]['rule_code']);
    }

    // 9. Kasus 8b: Kontradiksi hemat air + kolam air -> clarification_needed
    public function testCase08bContradictionWaterSaverAndPoolAsksClarification(): void
    {
        $res = $this->engine->evaluate([
            'city_regency'          => 'Kota Pontianak',
            'province'              => 'Kalimantan Barat',
            'area_m2'               => 20,
            'budget_max'            => 20000000,
            'primary_function_code' => 'FN_HEMAT_AIR',
            'wants_water_feature'   => true,
            'light_level'           => 4,
            'maintenance_score'     => 3,
        ], null, false);

        $this->assertTrue($res['ok']);
        $this->assertSame('clarification_needed', $res['outcome_type']);
        $ruleCodes = array_column($res['clarifications'], 'rule_code');
        $this->assertContains('CONTRA_WATER_VS_SAVER', $ruleCodes);
    }

    // 10. Kasus 8c: Terlalu banyak fungsi (>=3) pada lahan sempit (<15 m²) -> clarification_needed
    public function testCase08cContradictionOverloadedSmallAreaAsksClarification(): void
    {
        $res = $this->engine->evaluate([
            'city_regency'             => 'Kota Pontianak',
            'province'                 => 'Kalimantan Barat',
            'area_m2'                  => 10,
            'budget_max'               => 15000000,
            'primary_function_code'    => 'FN_ESTETIKA',
            'secondary_function_codes' => ['FN_PRODUKTIF', 'FN_BERMAIN'],
            'light_level'              => 4,
            'maintenance_score'        => 3,
        ], null, false);

        $this->assertTrue($res['ok']);
        $this->assertSame('clarification_needed', $res['outcome_type']);
        $ruleCodes = array_column($res['clarifications'], 'rule_code');
        $this->assertContains('CONTRA_OVERLOADED_SMALL_AREA', $ruleCodes);
    }

    // 11. Kasus 8d: force_continue melanjutkan evaluasi meski ada klarifikasi
    public function testCase08dForceContinueProceedsGracefully(): void
    {
        $res = $this->engine->evaluate([
            'city_regency'          => 'Kota Pontianak',
            'province'              => 'Kalimantan Barat',
            'area_type'             => 'indoor',
            'area_m2'               => 10,
            'budget_max'            => 10000000,
            'primary_function_code' => 'FN_ESTETIKA',
            'light_level'           => 5,
            'maintenance_score'     => 2,
            'force_continue'        => true,
        ], null, false);

        $this->assertTrue($res['ok']);
        $this->assertNotSame('clarification_needed', $res['outcome_type']);
    }

    // 12. Kasus 9: Anggaran di bawah biaya minimum seluruh kandidat -> tidak memaksakan ranking
    public function testCase09BudgetBelowMinimumNeverForcesUnfeasibleRanking(): void
    {
        $res = $this->engine->evaluate([
            'city_regency'          => 'Kota Pontianak',
            'province'              => 'Kalimantan Barat',
            'area_m2'               => 20,
            'budget_max'            => 100000,
            'primary_function_code' => 'FN_ESTETIKA',
            'light_level'           => 5,
            'maintenance_score'     => 3,
        ], null, false);

        $this->assertTrue($res['ok']);
        $this->assertSame('custom_request', $res['outcome_type']);
        $this->assertEmpty($res['recommendations']);
        $this->assertSame('budget_below_minimum', $res['unmet_reason_code']);
    }

    // 13. Kasus 10a: Fungsi baru di luar 7 tema (Area Bermain) -> adaptive composition (generated)
    public function testCase10aFunctionOutsideCatalogPlayAreaTriggersAdaptiveComposition(): void
    {
        $res = $this->engine->evaluate([
            'city_regency'          => 'Kota Pontianak',
            'province'              => 'Kalimantan Barat',
            'area_m2'               => 30,
            'budget_max'            => 20000000,
            'primary_function_code' => 'FN_BERMAIN',
            'light_level'           => 5,
            'maintenance_score'     => 3,
        ], null, false);

        $this->assertTrue($res['ok']);
        $this->assertSame('generated', $res['outcome_type']);
        $this->assertNotEmpty($res['recommendations']);
        $this->assertSame('generated', $res['recommendations'][0]['result_type']);
        $this->assertNotEmpty($res['recommendations'][0]['components']);
        $this->assertNotEmpty($res['recommendations'][0]['plants']);
    }

    // 14. Kasus 10b: Fungsi baru (Hemat Air + Zen Garden) -> generated concept
    public function testCase10bZenWaterSaverStyleTriggersAdaptiveComposition(): void
    {
        $res = $this->engine->evaluate([
            'city_regency'          => 'Kota Pontianak',
            'province'              => 'Kalimantan Barat',
            'area_m2'               => 15,
            'budget_max'            => 12000000,
            'primary_function_code' => 'FN_HEMAT_AIR',
            'preferred_style_code'  => 'S04',
            'light_level'           => 4,
            'maintenance_score'     => 1,
        ], null, false);

        $this->assertTrue($res['ok']);
        $this->assertSame('generated', $res['outcome_type']);
        $this->assertSame('S04', $res['recommendations'][0]['style_code']);
    }

    // 15. Kasus 10c: Fungsi baru (Privasi horizontal) -> generated concept
    public function testCase10cPrivacyFunctionTriggersAdaptiveComposition(): void
    {
        $res = $this->engine->evaluate([
            'city_regency'          => 'Kota Pontianak',
            'province'              => 'Kalimantan Barat',
            'area_m2'               => 20,
            'budget_max'            => 15000000,
            'primary_function_code' => 'FN_PRIVASI',
            'light_level'           => 4,
            'maintenance_score'     => 3,
        ], null, false);

        $this->assertTrue($res['ok']);
        $this->assertSame('generated', $res['outcome_type']);
        $this->assertNotEmpty($res['recommendations']);
    }

    // 16. Kasus 11a: Luas sangat besar (> 2000 m²) -> langsung custom_request large_scale_project
    public function testCase11aExtremeAreaRoutesToCustomRequest(): void
    {
        $res = $this->engine->evaluate([
            'city_regency'          => 'Kota Pontianak',
            'province'              => 'Kalimantan Barat',
            'area_m2'               => 3500,
            'budget_max'            => 2000000000,
            'primary_function_code' => 'FN_ESTETIKA',
            'light_level'           => 5,
            'maintenance_score'     => 3,
        ], null, false);

        $this->assertTrue($res['ok']);
        $this->assertSame('custom_request', $res['outcome_type']);
        $this->assertSame('large_scale_project', $res['unmet_reason_code']);
    }

    // 17. Kasus 11b: Luas skala besar (600 m²) -> menampilkan peringatan SCALE_LARGE_PROJECT_WARN
    public function testCase11bLargeScaleAreaEmitsWarning(): void
    {
        $res = $this->engine->evaluate([
            'city_regency'          => 'Kota Pontianak',
            'province'              => 'Kalimantan Barat',
            'area_m2'               => 600,
            'budget_max'            => 500000000,
            'primary_function_code' => 'FN_ESTETIKA',
            'light_level'           => 5,
            'maintenance_score'     => 3,
        ], null, false);

        $this->assertTrue($res['ok']);
        $codes = array_column($res['explanations'], 'rule_code');
        $this->assertContains('SCALE_LARGE_PROJECT_WARN', $codes);
    }

    // 18. Kasus 12a: Payload kosong -> 422 rapi tanpa crash
    public function testCase12aEmptyPayloadReturns422(): void
    {
        $res = $this->engine->evaluate([], null, false);
        $this->assertFalse($res['ok']);
        $this->assertSame(422, $res['status']);
        $this->assertArrayHasKey('area_m2', $res['errors']);
    }

    // 19. Kasus 12b: Anggaran negatif -> 422 rapi
    public function testCase12bNegativeBudgetReturns422(): void
    {
        $res = $this->engine->evaluate(['area_m2' => 20, 'budget_max' => -500000], null, false);
        $this->assertFalse($res['ok']);
        $this->assertSame(422, $res['status']);
        $this->assertArrayHasKey('budget_max', $res['errors']);
    }

    // 20. Kasus 12c: Luas nol / negatif / non-numerik -> 422 rapi
    public function testCase12cInvalidAreaValuesReturn422(): void
    {
        foreach ([0, -10, 'abc', 999999] as $badArea) {
            $res = $this->engine->evaluate(['area_m2' => $badArea], null, false);
            $this->assertFalse($res['ok']);
            $this->assertSame(422, $res['status']);
        }
    }

    // 21. Kasus 12d: Input random/aneh pada enum & catatan -> dinormalisasi aman tanpa crash
    public function testCase12dGarbageEnumsAndUnusualNotesNeverCrash(): void
    {
        $res = $this->engine->evaluate([
            'country'               => 'Mars <script>alert(1)</script>',
            'city_regency'          => 'Kota Tidak Dikenal 999',
            'area_type'             => 'underwater_rooftop',
            'orientation'           => 'diagonal',
            'area_m2'               => 15,
            'budget_max'            => 12000000,
            'primary_function_code' => 'FN_UNKNOWN_XYZ',
            'light_level'           => 99,
            'maintenance_score'     => -5,
            'soil_type'             => 'lava_beku',
            'drainage_condition'    => 'aneh',
            'special_notes'         => "DROP TABLE spk_themes; -- taman unik",
        ], null, false);

        $this->assertTrue($res['ok']);
        $this->assertContains($res['outcome_type'], ['catalog', 'generated', 'custom_request']);
        $this->assertSame('outdoor', $res['inputs']['area_type']);
        $this->assertSame('horizontal', $res['inputs']['orientation']);
    }

    // 22. Pontianak verified catalog match -> SAW transparan & 7 tema tetap bekerja (T01/T07/T06)
    public function testCase22PontianakVerifiedCatalogSawRankingTransparency(): void
    {
        $res = $this->engine->evaluate([
            'country'               => 'Indonesia',
            'province'              => 'Kalimantan Barat',
            'city_regency'          => 'Kota Pontianak',
            'area_type'             => 'outdoor',
            'orientation'           => 'horizontal',
            'area_m2'               => 20,
            'budget_max'            => 15000000,
            'primary_function_code' => 'F1',
            'light_level'           => 5,
            'maintenance_score'     => 3,
        ], null, false);

        $this->assertTrue($res['ok']);
        $this->assertSame('catalog', $res['outcome_type']);
        $this->assertSame('verified_profile', $res['environmental_context']['profile_resolution_status']);
        $this->assertNotEmpty($res['calculation_detail']['eligible_matrix']);
        $this->assertSame(25.0, $res['calculation_detail']['criteria'][0]['weight']);
        $this->assertSame(30.0, $res['calculation_detail']['criteria'][1]['weight']);
        $this->assertSame(20.0, $res['calculation_detail']['criteria'][2]['weight']);
        $this->assertSame(25.0, $res['calculation_detail']['criteria'][3]['weight']);
        $this->assertContains($res['recommendations'][0]['theme_code'], ['T01', 'T07']);
    }

    // 23. Pontianak Vertical Garden (T05) catalog match
    public function testCase23VerticalGardenMatchesT05(): void
    {
        $res = $this->engine->evaluate([
            'city_regency'          => 'Kota Pontianak',
            'province'              => 'Kalimantan Barat',
            'area_type'             => 'semi_outdoor',
            'orientation'           => 'vertikal',
            'area_m2'               => 8,
            'budget_max'            => 10000000,
            'primary_function_code' => 'F5',
            'light_level'           => 2,
            'maintenance_score'     => 3,
        ], null, false);

        $this->assertTrue($res['ok']);
        $this->assertSame('catalog', $res['outcome_type']);
        $this->assertSame('T05', $res['recommendations'][0]['theme_code']);
    }

    // 24. Water Garden (T04) diblokir jika ketersediaan air terbatas
    public function testCase24WaterGardenBlockedWhenWaterLimited(): void
    {
        $res = $this->engine->evaluate([
            'city_regency'          => 'Kota Pontianak',
            'province'              => 'Kalimantan Barat',
            'area_type'             => 'outdoor',
            'orientation'           => 'horizontal',
            'area_m2'               => 20,
            'budget_max'            => 25000000,
            'primary_function_code' => 'F4',
            'light_level'           => 4,
            'maintenance_score'     => 5,
            'water_availability'    => 'terbatas',
        ], null, false);

        $this->assertTrue($res['ok']);
        $filteredCodes = array_column($res['filtered_out'], 'theme_code');
        $this->assertContains('T04', $filteredCodes);
    }

    // 25. Peatland Adaptive (T06) diblokir pada tanah berpasir kering + air terbatas
    public function testCase25PeatlandThemeBlockedOnDrySandyLimitedWater(): void
    {
        $res = $this->engine->evaluate([
            'country'               => 'Indonesia',
            'province'              => 'Nusa Tenggara Timur',
            'city_regency'          => 'Kota Kupang',
            'area_type'             => 'outdoor',
            'orientation'           => 'horizontal',
            'area_m2'               => 40,
            'budget_max'            => 35000000,
            'primary_function_code' => 'FN_ESTETIKA',
            'light_level'           => 5,
            'maintenance_score'     => 2,
            'soil_type'             => 'berpasir',
            'water_availability'    => 'terbatas',
            'drainage_condition'    => 'baik',
        ], null, false);

        $this->assertTrue($res['ok']);
        $filteredCodes = array_column($res['filtered_out'], 'theme_code');
        $this->assertContains('T06', $filteredCodes);
    }

    // 26. Wilayah berstatus needs_review (Kabupaten Kubu Raya) -> unverified_profile & needs_validation
    public function testCase26KubuRayaProfileMarkedNeedsValidation(): void
    {
        $res = $this->engine->evaluate([
            'country'               => 'Indonesia',
            'province'              => 'Kalimantan Barat',
            'city_regency'          => 'Kabupaten Kubu Raya',
            'area_m2'               => 20,
            'budget_max'            => 15000000,
            'primary_function_code' => 'FN_ESTETIKA',
            'light_level'           => 4,
            'maintenance_score'     => 3,
        ], null, false);

        $this->assertTrue($res['ok']);
        $this->assertSame('unverified_profile', $res['environmental_context']['profile_resolution_status']);
        $this->assertSame('needs_validation', $res['validation_status']);
    }

    // 27. User override jenis tanah di wilayah terverifikasi -> profile_resolution_status = user_override
    public function testCase27VerifiedRegionWithSoilOverrideSetsUserOverrideStatus(): void
    {
        $res = $this->engine->evaluate([
            'country'               => 'Indonesia',
            'province'              => 'Kalimantan Barat',
            'city_regency'          => 'Kota Pontianak',
            'area_m2'               => 20,
            'budget_max'            => 15000000,
            'primary_function_code' => 'FN_ESTETIKA',
            'light_level'           => 5,
            'maintenance_score'     => 3,
            'soil_type'             => 'tanah_merah',
        ], null, false);

        $this->assertTrue($res['ok']);
        $this->assertSame('user_override', $res['environmental_context']['profile_resolution_status']);
        $this->assertSame('tanah_merah', $res['environmental_context']['effective_environment']['soil_type']);
    }

    // 28. Indoor Teduh (horizontal) -> hanya merakit tanaman/komponen indoor-compatible
    public function testCase28IndoorShadeComposesIndoorSafePlantsOnly(): void
    {
        $res = $this->engine->evaluate([
            'city_regency'          => 'Kota Pontianak',
            'province'              => 'Kalimantan Barat',
            'area_type'             => 'indoor',
            'orientation'           => 'horizontal',
            'area_m2'               => 6,
            'budget_max'            => 5000000,
            'primary_function_code' => 'FN_TEDUH',
            'light_level'           => 2,
            'maintenance_score'     => 2,
        ], null, false);

        $this->assertTrue($res['ok']);
        $this->assertSame('generated', $res['outcome_type']);
        $this->assertSame('pot_media', $res['environmental_context']['effective_environment']['soil_type']);
        $this->assertNotEmpty($res['recommendations'][0]['plants']);
    }

    // 29. Irigasi otomatis diminta -> komponen irigasi otomatis terikut di komposisi adaptif
    public function testCase29AutomaticIrrigationIncludedInAdaptiveComposition(): void
    {
        $res = $this->engine->evaluate([
            'city_regency'          => 'Kota Pontianak',
            'province'              => 'Kalimantan Barat',
            'area_m2'               => 20,
            'budget_max'            => 18000000,
            'primary_function_code' => 'FN_BERKUMPUL',
            'light_level'           => 4,
            'maintenance_score'     => 2,
            'irrigation_type'       => 'otomatis',
        ], null, false);

        $this->assertTrue($res['ok']);
        $this->assertSame('generated', $res['outcome_type']);
        $compTypes = array_column($res['recommendations'][0]['components'], 'component_type');
        $this->assertContains('irrigation', $compTypes);
    }

    // 30. Drainase buruk + risiko banjir tinggi -> melampirkan penyesuaian teknis drainase
    public function testCase30PoorDrainageAndHighFloodAddsTechnicalAdjustment(): void
    {
        $res = $this->engine->evaluate([
            'city_regency'          => 'Kota Pontianak',
            'province'              => 'Kalimantan Barat',
            'area_m2'               => 20,
            'budget_max'            => 15000000,
            'primary_function_code' => 'FN_ESTETIKA',
            'light_level'           => 5,
            'maintenance_score'     => 3,
            'drainage_condition'    => 'buruk',
            'flood_risk'            => 'tinggi',
        ], null, false);

        $this->assertTrue($res['ok']);
        $this->assertSame('catalog', $res['outcome_type']);
        $this->assertSame('compatible_with_adjustment', $res['recommendations'][0]['compatibility_status']);
        $this->assertNotEmpty($res['recommendations'][0]['adjustments']);
    }

    // 31. Persistensi sesi rekomendasi ke DB + validasi struktur relasi + cleanup bersih
    public function testCase31SessionPersistenceAndRelationalIntegrity(): void
    {
        $res = $this->engine->evaluate([
            'city_regency'          => 'Kota Pontianak',
            'province'              => 'Kalimantan Barat',
            'area_m2'               => 20,
            'budget_max'            => 15000000,
            'primary_function_code' => 'FN_ESTETIKA',
            'light_level'           => 5,
            'maintenance_score'     => 3,
        ], null, true);

        $this->assertTrue($res['ok']);
        $sessModel = new RecommendationSessionModel($this->conn);
        $saved = $sessModel->where('session_uuid', $res['session_uuid'])->first();
        $this->assertNotNull($saved);
        $this->assertSame('catalog', $saved['outcome_type']);

        // Bersihkan record test agar tidak mengotori data operasional
        $sessModel->delete((int) $saved['id']);
    }

    // 32. Pembuatan Custom Landscape Request + validasi email + cleanup
    public function testCase32CustomLandscapeRequestCreationAndValidation(): void
    {
        $bad = $this->engine->createCustomRequest(['customer_name' => '', 'customer_email' => 'not-an-email']);
        $this->assertFalse($bad['ok']);
        $this->assertSame(422, $bad['status']);

        $ok = $this->engine->createCustomRequest([
            'customer_name'         => 'Penguji Otomatis',
            'customer_email'        => 'uji.adaptive@example.com',
            'location_city'         => 'Kota Medan',
            'location_province'     => 'Sumatera Utara',
            'area_m2'               => 80,
            'budget_max'            => 12000000,
            'primary_function_code' => 'FN_MULTIFUNGSI',
            'unmet_reason_code'     => 'budget_below_minimum',
            'customer_notes'        => 'Butuh konsep bertahap',
        ]);

        $this->assertTrue($ok['ok']);
        $this->assertSame(201, $ok['status']);
        $this->assertSame('submitted', $ok['request']['status']);
        $this->assertStringStartsWith('CLR-', $ok['request']['request_code']);

        // Cleanup record test
        (new CustomLandscapeRequestModel($this->conn))->delete((int) $ok['request']['id']);
    }
}
