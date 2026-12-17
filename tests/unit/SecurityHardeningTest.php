<?php

use App\Controllers\Api\Upload;
use App\Models\AuditLogModel;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class SecurityHardeningTest extends CIUnitTestCase
{
    public function testUploadWhitelistBlocksExecutableExtensions(): void
    {
        $ref  = new ReflectionClass(Upload::class);
        $exts = $ref->getConstant('ALLOWED_EXTENSIONS');

        $this->assertIsArray($exts);
        foreach (['php', 'phtml', 'exe', 'sh', 'js', 'html', 'svg'] as $dangerous) {
            $this->assertNotContains($dangerous, $exts);
        }
        $this->assertContains('jpg', $exts);
        $this->assertContains('png', $exts);
        $this->assertContains('pdf', $exts);
    }

    public function testAuditLogModelDefinesRequiredSecurityFields(): void
    {
        $model  = new AuditLogModel();
        $ref    = new ReflectionProperty($model, 'allowedFields');
        $fields = $ref->getValue($model);

        foreach (['action', 'entity_type', 'entity_id', 'ip_address', 'metadata', 'created_at'] as $col) {
            $this->assertContains($col, $fields);
        }
    }
}
