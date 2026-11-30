<?php

namespace Database\Seeders;

use App\Models\InstagramReel;
use Illuminate\Database\Seeder;

class InstagramReelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $reels = [
            [
                'url' => 'https://www.instagram.com/reel/DadSMiAqTdu/?hvrq=MWtkbTVwOW8wYm9zdA==',
                'thumbnail_path' => '/cms/api/media/file/1-680x982.avif',
                'thumbnail_width' => 680,
                'thumbnail_height' => 982,
                'alt_text' => 'Shrivastava Dental Clinic Instagram reel thumbnail 1',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'url' => 'https://www.instagram.com/reel/DMkPSuVTviT/?bqrl=MTFxa2t3anhpbTd3cA==',
                'thumbnail_path' => '/cms/api/media/file/2-680x998.avif',
                'thumbnail_width' => 680,
                'thumbnail_height' => 998,
                'alt_text' => 'Shrivastava Dental Clinic Instagram reel thumbnail 2',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'url' => 'https://www.instagram.com/reel/DKzytrPzlt6/?gwpx=MTRqa3VvY2RldnNjeg==',
                'thumbnail_path' => '/cms/api/media/file/3-680x1015.avif',
                'thumbnail_width' => 680,
                'thumbnail_height' => 1015,
                'alt_text' => 'Shrivastava Dental Clinic Instagram reel thumbnail 3',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'url' => 'https://www.instagram.com/reel/DKPmPvUIMRh/?jplx=MXFpZDlpYjFwOWg5MQ==',
                'thumbnail_path' => '/cms/api/media/file/4-680x998.avif',
                'thumbnail_width' => 680,
                'thumbnail_height' => 998,
                'alt_text' => 'Shrivastava Dental Clinic Instagram reel thumbnail 4',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'url' => 'https://www.instagram.com/reel/DKAGU5_orPA/?dmpr=MXc1emVhNXI1ZXNkdw==',
                'thumbnail_path' => '/cms/api/media/file/6-960x1449.avif',
                'thumbnail_width' => 960,
                'thumbnail_height' => 1449,
                'alt_text' => 'Shrivastava Dental Clinic Instagram reel thumbnail 5',
                'sort_order' => 5,
                'is_active' => true,
            ],
            [
                'url' => 'https://www.instagram.com/reel/DJ9py3voRMy/?cnvx=bmRvcnZvM3cxYTky',
                'thumbnail_path' => '/cms/api/media/file/9-960x1404.avif',
                'thumbnail_width' => 960,
                'thumbnail_height' => 1404,
                'alt_text' => 'Shrivastava Dental Clinic Instagram reel thumbnail 6',
                'sort_order' => 6,
                'is_active' => true,
            ],
        ];

        foreach ($reels as $reel) {
            InstagramReel::firstOrCreate(['url' => $reel['url']], $reel);
        }
    }
}
