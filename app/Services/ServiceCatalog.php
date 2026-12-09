<?php

namespace App\Services;

use App\Models\Service;
use Illuminate\Support\Collection;

class ServiceCatalog
{
    /**
     * @return array{services: array{en: array<int, array<string, mixed>>}}
     */
    public function frontendPayload(): array
    {
        $services = Service::query()
            ->active()
            ->ordered()
            ->get();

        if ($services->isEmpty()) {
            return $this->fromJson();
        }

        return $this->toPayload($services);
    }

    /**
     * @param  Collection<int, Service>  $services
     * @return array{services: array{en: array<int, array<string, mixed>>}}
     */
    public function toPayload(Collection $services): array
    {
        return [
            'services' => [
                'en' => $services->map(fn (Service $service): array => $this->serviceEntry($service))->all(),
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function serviceEntry(Service $service): array
    {
        return [
            'key' => $service->key,
            'title' => $service->title,
            'body' => $service->body,
            'page' => $service->page,
            'media' => [
                'video' => $service->video_url,
                'vcis' => $service->comparison_images ?? [],
            ],
            'bookingUrl' => $service->booking_url,
            'cta' => [
                'apply' => $service->cta_apply,
                'learn' => $service->cta_learn,
            ],
        ];
    }

    /**
     * @return array{services: array{en: array<int, array<string, mixed>>}}
     */
    public function fromJson(): array
    {
        $path = resource_path('data/services.json');

        if (! is_file($path)) {
            return ['services' => ['en' => []]];
        }

        $decoded = json_decode((string) file_get_contents($path), true);

        return is_array($decoded) ? $decoded : ['services' => ['en' => []]];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function seedEntries(): array
    {
        $payload = $this->fromJson();

        return array_values($payload['services']['en'] ?? []);
    }
}
