<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="space-y-8">
    @csrf
    @method('PUT')

    <div class="grid gap-8 lg:grid-cols-3">
        <div class="lg:col-span-1">
            <h3 class="text-sm font-semibold text-neutral-900">Service details</h3>
            <p class="mt-2 text-sm leading-6 text-neutral-500">The service name appears on the homepage and in the popup.</p>
        </div>
        <div class="space-y-5 lg:col-span-2">
            <div>
                <label for="title" class="block text-sm font-medium text-neutral-700">Service name <span class="text-red-500">*</span></label>
                <input id="title" name="title" type="text" required maxlength="255"
                       value="{{ old('title', $service->title) }}"
                       class="mt-2 block w-full rounded-xl border border-neutral-300 bg-white px-3.5 py-2.5 text-sm text-neutral-900 shadow-sm outline-none transition placeholder:text-neutral-400 focus:border-gold-dark focus:ring-4 focus:ring-gold/20">
            </div>
        </div>
    </div>

    <div class="border-t border-neutral-200"></div>

    <div class="grid gap-8 lg:grid-cols-3">
        <div class="lg:col-span-1">
            <h3 class="text-sm font-semibold text-neutral-900">Service video</h3>
            <p class="mt-2 text-sm leading-6 text-neutral-500">This video plays inside the service popup when a visitor clicks the service.</p>
        </div>
        <div class="space-y-6 lg:col-span-2">
            <div>
                <p class="block text-sm font-medium text-neutral-700">Current video</p>
                @if ($service->video_url)
                    <div class="mt-3 overflow-hidden rounded-2xl border border-neutral-200 bg-neutral-950">
                        <video class="aspect-video w-full bg-neutral-950" src="{{ $service->video_url }}" controls preload="metadata"></video>
                    </div>
                    <div class="mt-3 flex flex-wrap items-center gap-3 text-sm">
                        <a href="{{ $service->video_url }}" target="_blank" rel="noopener noreferrer" class="font-medium text-gold-dark underline decoration-gold/70 underline-offset-4 hover:text-charcoal">Open video in new tab</a>
                        <span class="text-neutral-300">|</span>
                        <span class="max-w-full truncate text-xs text-neutral-500">{{ $service->video_url }}</span>
                    </div>
                @else
                    <div class="mt-3 rounded-2xl border border-dashed border-neutral-300 bg-neutral-50 px-6 py-10 text-center">
                        <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-white text-neutral-400 ring-1 ring-neutral-200">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-6 w-6" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m15.75 10.5 4.72-4.72a.75.75 0 0 1 1.28.53v11.38a.75.75 0 0 1-1.28.53l-4.72-4.72M4.5 18.75h9a2.25 2.25 0 0 0 2.25-2.25v-9A2.25 2.25 0 0 0 13.5 5.25h-9A2.25 2.25 0 0 0 2.25 7.5v9A2.25 2.25 0 0 0 4.5 18.75Z" />
                            </svg>
                        </div>
                        <p class="mt-4 text-sm font-medium text-neutral-900">No video configured</p>
                        <p class="mt-1 text-sm text-neutral-500">Upload a video below to show it in this service popup.</p>
                    </div>
                @endif
            </div>

            <div>
                <label for="video" class="block text-sm font-medium text-neutral-700">Upload new video</label>
                <input id="video" name="video" type="file" accept="video/mp4,video/webm,video/quicktime,.mp4,.webm,.mov"
                       class="mt-2 block w-full rounded-xl border border-neutral-300 bg-white px-3 py-2.5 text-sm text-neutral-600 file:mr-4 file:rounded-lg file:border-0 file:bg-neutral-900 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white hover:file:bg-neutral-800">
                <p class="mt-2 text-xs text-neutral-500">MP4, WebM, or MOV. Max 50 MB. Leave empty to keep the current video.</p>
            </div>

            @if ($service->video_url)
                <label class="flex items-start gap-3 rounded-xl border border-red-200 bg-red-50/60 px-4 py-3.5 text-sm">
                    <input type="checkbox" name="remove_video" value="1" @checked(old('remove_video'))
                           class="mt-0.5 h-4 w-4 rounded border-neutral-300 text-red-600 focus:ring-red-500/20">
                    <span>
                        <span class="block font-medium text-neutral-900">Remove current video</span>
                        <span class="mt-1 block text-xs leading-5 text-neutral-500">The service will remain visible, but its popup will show no video until you upload a new one.</span>
                    </span>
                </label>
            @endif
        </div>
    </div>

    <div class="border-t border-neutral-200"></div>

    <div class="grid gap-8 lg:grid-cols-3">
        <div class="lg:col-span-1">
            <h3 class="text-sm font-semibold text-neutral-900">Visibility</h3>
            <p class="mt-2 text-sm leading-6 text-neutral-500">Control whether this service appears on the website.</p>
        </div>
        <div class="lg:col-span-2">
            <label class="flex items-start gap-3 rounded-xl border border-neutral-200 bg-neutral-50 px-4 py-3.5 text-sm">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $service->is_active))
                       class="mt-0.5 h-4 w-4 rounded border-neutral-300 text-gold-dark focus:ring-gold/25">
                <span>
                    <span class="block font-medium text-neutral-900">Show on website</span>
                    <span class="mt-1 block text-xs leading-5 text-neutral-500">Turn off to hide this service from the homepage.</span>
                </span>
            </label>
        </div>
    </div>

    <div class="flex flex-col-reverse gap-3 border-t border-neutral-200 pt-6 sm:flex-row sm:items-center sm:justify-end">
        <a href="{{ route('admin.services.index') }}" class="inline-flex items-center justify-center rounded-xl px-4 py-2.5 text-sm font-medium text-neutral-700 transition hover:bg-neutral-100 hover:text-neutral-900">Cancel</a>
        <button type="submit"
                class="inline-flex items-center justify-center rounded-xl bg-charcoal px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-neutral-800 focus:outline-none focus:ring-4 focus:ring-gold/30">
            Save changes
        </button>
    </div>
</form>
