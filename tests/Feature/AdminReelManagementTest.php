<?php

namespace Tests\Feature;

use App\Models\InstagramReel;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminReelManagementTest extends TestCase
{
    use RefreshDatabase;

    private function adminUser(): User
    {
        $user = User::factory()->create();
        $user->forceFill(['is_admin' => true])->save();

        return $user;
    }

    public function test_guests_are_redirected_to_the_login_page(): void
    {
        $this->get(route('admin.reels.index'))->assertRedirect(route('login'));
    }

    public function test_non_admin_users_cannot_manage_reels(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get(route('admin.reels.index'))->assertForbidden();
        $this->post(route('admin.reels.store'), [])->assertForbidden();
    }

    public function test_admin_can_create_a_reel_with_an_uploaded_thumbnail(): void
    {
        Storage::fake('public');

        $this->actingAs($this->adminUser())->post(route('admin.reels.store'), [
            'url' => 'https://www.instagram.com/reel/ABC123456/?igsh=xyz789',
            'alt_text' => 'New clinic reel',
            'thumbnail' => UploadedFile::fake()->image('reel.jpg', 680, 982),
            'sort_order' => 7,
            'is_active' => 1,
        ])->assertRedirect(route('admin.reels.index'));

        $reel = InstagramReel::where('url', 'https://www.instagram.com/reel/ABC123456/?igsh=xyz789')->firstOrFail();

        $this->assertSame('New clinic reel', $reel->alt_text);
        $this->assertSame(7, $reel->sort_order);
        $this->assertTrue($reel->is_active);
        $this->assertSame(680, $reel->thumbnail_width);
        $this->assertSame(982, $reel->thumbnail_height);
        Storage::disk('public')->assertExists($reel->thumbnail_path);
    }

    public function test_admin_can_update_a_reel_and_replace_its_thumbnail(): void
    {
        Storage::fake('public');

        $reel = InstagramReel::factory()->create([
            'thumbnail_path' => 'instagram-reels/old-thumbnail.jpg',
            'sort_order' => 2,
        ]);
        Storage::disk('public')->put('instagram-reels/old-thumbnail.jpg', 'old-image');

        $this->actingAs($this->adminUser())->put(route('admin.reels.update', $reel), [
            'url' => 'https://www.instagram.com/reel/UPDATED123/?igsh=abc456',
            'alt_text' => 'Updated clinic reel',
            'thumbnail' => UploadedFile::fake()->image('updated.png', 720, 1080),
            'sort_order' => 9,
        ])->assertRedirect(route('admin.reels.index'));

        $reel->refresh();

        $this->assertSame('https://www.instagram.com/reel/UPDATED123/?igsh=abc456', $reel->url);
        $this->assertSame('Updated clinic reel', $reel->alt_text);
        $this->assertSame(9, $reel->sort_order);
        $this->assertFalse($reel->is_active);
        $this->assertSame(720, $reel->thumbnail_width);
        $this->assertSame(1080, $reel->thumbnail_height);
        Storage::disk('public')->assertMissing('instagram-reels/old-thumbnail.jpg');
        Storage::disk('public')->assertExists($reel->thumbnail_path);
    }

    public function test_admin_can_delete_a_reel_and_its_uploaded_thumbnail(): void
    {
        Storage::fake('public');

        $reel = InstagramReel::factory()->create([
            'thumbnail_path' => 'instagram-reels/delete-me.jpg',
        ]);
        Storage::disk('public')->put('instagram-reels/delete-me.jpg', 'image');

        $this->actingAs($this->adminUser())
            ->delete(route('admin.reels.destroy', $reel))
            ->assertRedirect(route('admin.reels.index'));

        $this->assertDatabaseMissing('instagram_reels', ['id' => $reel->id]);
        Storage::disk('public')->assertMissing('instagram-reels/delete-me.jpg');
    }

    public function test_admin_can_open_create_and_edit_forms(): void
    {
        $reel = InstagramReel::factory()->create();

        $this->actingAs($this->adminUser());

        $this->get(route('admin.reels.create'))->assertOk();
        $this->get(route('admin.reels.edit', $reel))->assertOk();
    }

    public function test_reel_form_rejects_invalid_input(): void
    {
        $this->actingAs($this->adminUser())->post(route('admin.reels.store'), [
            'url' => 'https://example.com/reel/ABC123456',
            'alt_text' => 'Invalid reel',
            'sort_order' => 1,
        ])->assertSessionHasErrors(['url', 'thumbnail']);
    }
}
