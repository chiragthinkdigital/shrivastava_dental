<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServiceVideosTest extends TestCase
{
    use RefreshDatabase;

    public function test_configured_service_videos_exist_and_are_not_empty(): void
    {
        $videos = [
            'service-temp-general-dentistry.mp4',
            'service-temp-restorative-dentistry.mp4',
            'service-temp-endodontics.mp4',
            'service-temp-cosmetic-dentistry.mp4',
            'service-temp-prosthodontics.mp4',
            'service-temp-dental-implants.mp4',
            'service-temp-orthodontics.mp4',
            'service-temp-oral-maxillofacial-surgery.mp4',
            'service-temp-periodontics.mp4',
        ];

        foreach ($videos as $video) {
            $path = public_path('cms/api/media/file/service-temp/'.$video);

            $this->assertFileExists($path);
            $this->assertGreaterThan(0, filesize($path));
        }
    }
}
