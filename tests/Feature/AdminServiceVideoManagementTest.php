<?php

namespace Tests\Feature;

use App\Models\Service;
use App\Models\User;
use Database\Seeders\ServiceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminServiceVideoManagementTest extends TestCase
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
        $this->get(route('admin.services.index'))->assertRedirect(route('login'));
    }

    public function test_non_admin_users_cannot_manage_services(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get(route('admin.services.index'))->assertForbidden();
    }

    public function test_admin_can_view_services_list(): void
    {
        $this->seed(ServiceSeeder::class);

        $response = $this->actingAs($this->adminUser())->get(route('admin.services.index'));

        $response->assertOk();
        $response->assertSee('General Dentistry');
    }

    public function test_admin_can_upload_a_service_video(): void
    {
        Storage::fake('public');
        $service = Service::factory()->create(['key' => 'general-dentistry', 'title' => 'General Dentistry']);

        $this->actingAs($this->adminUser())->put(route('admin.services.update', $service), [
            'title' => 'General Dentistry',
            'video' => UploadedFile::fake()->create('general.mp4', 1024, 'video/mp4'),
            'is_active' => 1,
        ])->assertRedirect(route('admin.services.index'));

        $service->refresh();

        $this->assertNotNull($service->video_path);
        $this->assertTrue($service->is_active);
        Storage::disk('public')->assertExists($service->video_path);
    }

    public function test_admin_can_replace_a_service_video(): void
    {
        Storage::fake('public');
        $service = Service::factory()->create([
            'key' => 'general-dentistry',
            'title' => 'General Dentistry',
            'video_path' => 'services/old.mp4',
        ]);
        Storage::disk('public')->put('services/old.mp4', 'old-video');

        $this->actingAs($this->adminUser())->put(route('admin.services.update', $service), [
            'title' => 'General Dentistry',
            'video' => UploadedFile::fake()->create('new.mp4', 1024, 'video/mp4'),
            'is_active' => 1,
        ])->assertRedirect(route('admin.services.index'));

        $service->refresh();

        $this->assertSame('General Dentistry', $service->title);
        Storage::disk('public')->assertMissing('services/old.mp4');
        Storage::disk('public')->assertExists($service->video_path);
    }

    public function test_admin_can_remove_a_service_video(): void
    {
        Storage::fake('public');
        $service = Service::factory()->create([
            'key' => 'general-dentistry',
            'title' => 'General Dentistry',
            'video_path' => 'services/remove-me.mp4',
        ]);
        Storage::disk('public')->put('services/remove-me.mp4', 'video');

        $this->actingAs($this->adminUser())->put(route('admin.services.update', $service), [
            'title' => 'General Dentistry',
            'remove_video' => 1,
            'is_active' => 1,
        ])->assertRedirect(route('admin.services.index'));

        $service->refresh();

        $this->assertNull($service->video_path);
        Storage::disk('public')->assertMissing('services/remove-me.mp4');
    }

    public function test_service_video_must_be_a_valid_video_file(): void
    {
        $service = Service::factory()->create(['key' => 'general-dentistry', 'title' => 'General Dentistry']);

        $this->actingAs($this->adminUser())->put(route('admin.services.update', $service), [
            'title' => 'General Dentistry',
            'video' => UploadedFile::fake()->create('notes.txt', 10, 'text/plain'),
            'is_active' => 1,
        ])->assertSessionHasErrors(['video']);
    }

    public function test_homepage_receives_services_payload(): void
    {
        $this->seed(ServiceSeeder::class);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertViewHas('servicesPayload', function (array $payload): bool {
            return data_get($payload, 'services.en.0.key') === 'general-dentistry'
                && str_contains((string) data_get($payload, 'services.en.0.media.video'), 'service-temp-general-dentistry.mp4');
        });
    }
}
