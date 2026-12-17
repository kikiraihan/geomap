<?php

namespace Tests\Feature;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Features\SupportFileUploads\GenerateSignedUploadUrl;
use Tests\TestCase;

/**
 * Regression test hardening upload Livewire (revisi 2026-12): file PHP ditolak,
 * gambar diterima, dan upload sementara tidak pernah jatuh ke disk publik.
 */
class UploadSecurityTest extends TestCase
{
    private function upload(UploadedFile $file)
    {
        $url = (new GenerateSignedUploadUrl)->forLocal();

        return $this->postJson($url, ['files' => [$file]]);
    }

    public function test_php_and_svg_uploads_are_rejected(): void
    {
        Storage::fake('tmp-for-tests');
        Storage::fake('public');

        $this->upload(UploadedFile::fake()->createWithContent('shell.php', '<?php system($_GET["c"]);'))->assertStatus(422);
        $this->upload(UploadedFile::fake()->createWithContent('shell.phtml', '<?php echo 1;'))->assertStatus(422);
        $this->upload(UploadedFile::fake()->createWithContent('x.svg', '<svg onload="alert(1)"/>'))->assertStatus(422);

        $this->assertEmpty(Storage::disk('public')->allFiles());
        $this->assertEmpty(Storage::disk('tmp-for-tests')->allFiles());
    }

    public function test_images_are_accepted_and_temp_disk_is_private(): void
    {
        // Saat testing Livewire memakai disk khusus `tmp-for-tests`.
        Storage::fake('tmp-for-tests');
        Storage::fake('public');

        $this->upload(UploadedFile::fake()->image('peta.jpg', 40, 30))->assertOk();

        $this->assertNotEmpty(Storage::disk('tmp-for-tests')->allFiles());
        $this->assertEmpty(Storage::disk('public')->allFiles());
        // Di luar test: disk privat `local` (storage/app/private), bukan `public`.
        $this->assertSame('local', config('livewire.temporary_file_upload.disk'));
    }
}
