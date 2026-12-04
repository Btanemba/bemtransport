<?php

namespace Tests\Feature;

use App\Support\ProfilePhoto;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProfilePhotoThumbnailTest extends TestCase
{
    public function test_it_creates_a_resized_webp_thumbnail(): void
    {
        Storage::fake('local');

        $sourceImage = imagecreatetruecolor(800, 600);
        ob_start();
        imagepng($sourceImage);
        $sourceContents = ob_get_clean();
        imagedestroy($sourceImage);

        $originalPath = 'person-photos/test-person.png';
        Storage::disk('local')->put($originalPath, $sourceContents);

        $this->assertTrue(ProfilePhoto::generateThumbnail($originalPath));

        $thumbnailPath = ProfilePhoto::thumbnailPath($originalPath);
        $this->assertTrue(Storage::disk('local')->exists($thumbnailPath));
        $thumbnail = imagecreatefromstring(Storage::disk('local')->get($thumbnailPath));

        $this->assertSame(320, imagesx($thumbnail));
        $this->assertSame(240, imagesy($thumbnail));

        imagedestroy($thumbnail);
    }
}
