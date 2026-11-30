<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreInstagramReelRequest;
use App\Http\Requests\UpdateInstagramReelRequest;
use App\Models\InstagramReel;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class InstagramReelController extends Controller
{
    public function index(): View
    {
        return view('admin.reels.index', [
            'reels' => InstagramReel::ordered()->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.reels.create');
    }

    public function store(StoreInstagramReelRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $thumbnail = $request->file('thumbnail');

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['thumbnail_path'] = $thumbnail->store('instagram-reels', 'public');
        $data = array_merge($data, $this->thumbnailAttributes($thumbnail));

        InstagramReel::create($data);

        return redirect()->route('admin.reels.index')->with('status', 'Instagram reel added.');
    }

    public function edit(InstagramReel $reel): View
    {
        return view('admin.reels.edit', [
            'reel' => $reel,
        ]);
    }

    public function update(UpdateInstagramReelRequest $request, InstagramReel $reel): RedirectResponse
    {
        $data = $request->validated();

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? $reel->sort_order;

        if ($request->hasFile('thumbnail')) {
            $thumbnail = $request->file('thumbnail');

            $data['thumbnail_path'] = $thumbnail->store('instagram-reels', 'public');
            $data = array_merge($data, $this->thumbnailAttributes($thumbnail));

            $this->deleteUploadedThumbnail($reel->thumbnail_path);
        }

        $reel->update($data);

        return redirect()->route('admin.reels.index')->with('status', 'Instagram reel updated.');
    }

    public function destroy(InstagramReel $reel): RedirectResponse
    {
        $this->deleteUploadedThumbnail($reel->thumbnail_path);

        $reel->delete();

        return redirect()->route('admin.reels.index')->with('status', 'Instagram reel removed.');
    }

    private function thumbnailAttributes(?UploadedFile $file): array
    {
        if (! $file) {
            return [
                'thumbnail_width' => null,
                'thumbnail_height' => null,
            ];
        }

        $filePath = $file->getRealPath();
        $dimensions = $filePath !== false ? getimagesize($filePath) : false;

        return [
            'thumbnail_width' => is_array($dimensions) ? $dimensions[0] : null,
            'thumbnail_height' => is_array($dimensions) ? $dimensions[1] : null,
        ];
    }

    private function deleteUploadedThumbnail(?string $path): void
    {
        if (filled($path) && Str::startsWith($path, 'instagram-reels/')) {
            Storage::disk('public')->delete($path);
        }
    }
}
