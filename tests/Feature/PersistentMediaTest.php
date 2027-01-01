<?php

namespace Tests\Feature;

use App\Support\PersistentMedia;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class PersistentMediaTest extends TestCase
{
    private array $createdPaths = [];

    protected function tearDown(): void
    {
        foreach ($this->createdPaths as $storedPath) {
            PersistentMedia::delete($storedPath);
        }

        parent::tearDown();
    }

    public function test_store_and_serve_persistent_image(): void
    {
        $file = UploadedFile::fake()->image('kop-feb.png', 120, 40);
        $stored = PersistentMedia::storeUploadedFile($file, 'studio/letterheads', 'test_kop_feb.png');
        $this->createdPaths[] = $stored;

        $this->assertStringStartsWith('persistent/studio/letterheads/', $stored);
        $this->assertTrue(PersistentMedia::exists($stored));

        $abs = PersistentMedia::resolveAbsolutePath($stored);
        $this->assertNotNull($abs);
        $this->assertTrue(File::exists($abs));

        $url = PersistentMedia::publicUrl($stored);
        $this->assertNotNull($url);
        $this->assertStringContainsString('/media/persistent/studio/letterheads/test_kop_feb.png', $url);

        $response = $this->get('/media/persistent/studio/letterheads/test_kop_feb.png');
        $response->assertOk();
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
    }

    public function test_clone_and_delete_persistent_media(): void
    {
        $file = UploadedFile::fake()->image('avatar.png', 64, 64);
        $stored = PersistentMedia::storeUploadedFile($file, 'link-hub/avatars', 'test_avatar_src.png');
        $this->createdPaths[] = $stored;

        $cloned = PersistentMedia::cloneFile($stored, 'link-hub/avatars', 'clone_avatar');
        $this->assertNotNull($cloned);
        $this->createdPaths[] = $cloned;

        $this->assertTrue(PersistentMedia::exists($cloned));

        PersistentMedia::delete($cloned);
        $this->assertFalse(PersistentMedia::exists($cloned));
    }

    public function test_blocks_path_traversal_and_disallowed_folders(): void
    {
        $this->assertNull(PersistentMedia::resolveAbsolutePath('persistent/../.env'));
        $this->assertNull(PersistentMedia::resolveAbsolutePath('persistent/private/signatures/secret.png'));
        $this->assertFalse(PersistentMedia::isAllowedRelativePath('private/signatures/secret.png'));
        $this->assertFalse(PersistentMedia::isAllowedRelativePath('studio/letterheads/shell.php'));

        $this->get('/media/persistent/private/signatures/secret.png')->assertNotFound();
        $this->get('/media/persistent/studio/letterheads/../../.env')->assertNotFound();
        $this->get('/media/persistent/studio/letterheads/evil.php')->assertNotFound();
    }
}
