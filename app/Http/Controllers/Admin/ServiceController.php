<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateServiceRequest;
use App\Models\Service;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ServiceController extends Controller
{
    public function index(): View
    {
        return view('admin.services.index', [
            'services' => Service::query()->ordered()->get(),
        ]);
    }

    public function edit(Service $service): View
    {
        return view('admin.services.edit', [
            'service' => $service,
        ]);
    }

    public function update(UpdateServiceRequest $request, Service $service): RedirectResponse
    {
        $data = $request->validated();

        $data['is_active'] = $request->boolean('is_active');

        if ($request->boolean('remove_video') && ! $request->hasFile('video')) {
            $this->deleteUploadedVideo($service->video_path);
            $data['video_path'] = null;
        }

        if ($request->hasFile('video')) {
            $video = $request->file('video');
            $data['video_path'] = $this->storeVideo($video);
            $this->deleteUploadedVideo($service->video_path);
        }

        unset($data['video'], $data['remove_video']);

        $service->update($data);

        return redirect()->route('admin.services.index')->with('status', 'Service updated.');
    }

    private function storeVideo(UploadedFile $video): string
    {
        return $video->store('services', 'public');
    }

    private function deleteUploadedVideo(?string $path): void
    {
        if (filled($path) && Str::startsWith($path, 'services/')) {
            Storage::disk('public')->delete($path);
        }
    }
}
