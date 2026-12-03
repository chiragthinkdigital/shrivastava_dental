<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TeamSectionTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_renders_only_dr_kriti_in_team_section(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('<h3 class="doctor-profile__name">Dr. Kriti Shrivastava</h3>', false);
        $response->assertSee('<p class="doctor-profile__role u-text-body-large">Chief Dental Surgeon</p>', false);
        $this->assertSame(1, substr_count($response->getContent(), '<h3 class="doctor-profile__name">'));
        $response->assertDontSee('Dr. Nikita Desai');
        $response->assertDontSee('Dr. Ayesha Shaikh');
        $response->assertDontSee('Assistant Doctor');
        $response->assertDontSee('Team Member 04');
        $response->assertDontSee('Team Member 05');
        $response->assertDontSee('Team Member 06');
    }

    public function test_team_section_does_not_render_carousel_controls(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertDontSee('image-carousel');
        $response->assertDontSee('carousel-autoplay');
        $response->assertDontSee('Go to slide');
        $this->assertSame(1, substr_count($response->getContent(), '/assets/img/Dr.kriti_shrivastava.jpeg'));
    }
}
