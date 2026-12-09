<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="space-y-8">
    @csrf
    @if ($reel)
        @method('PUT')
    @endif

    <div class="grid gap-8 lg:grid-cols-3">
        <div class="lg:col-span-1">
            <h3 class="text-sm font-semibold text-neutral-900">Reel information</h3>
            <p class="mt-2 text-sm leading-6 text-neutral-500">Use the public Instagram reel URL and a short alt text for accessibility.</p>
        </div>
        <div class="space-y-5 lg:col-span-2">
            <div>
                <label for="url" class="block text-sm font-medium text-neutral-700">Instagram reel URL <span class="text-red-500">*</span></label>
                <input id="url" name="url" type="url" required maxlength="2048"
                       value="{{ old('url', $reel?->url) }}"
                       placeholder="https://www.instagram.com/reel/..."
                       class="mt-2 block w-full rounded-xl border border-neutral-300 bg-white px-3.5 py-2.5 text-sm text-neutral-900 shadow-sm outline-none transition placeholder:text-neutral-400 focus:border-gold-dark focus:ring-4 focus:ring-gold/20">
                <p class="mt-2 text-xs text-neutral-500">Paste the full reel link starting with <span class="font-medium text-neutral-600">https://www.instagram.com/reel/</span>.</p>
            </div>

            <div>
                <label for="alt_text" class="block text-sm font-medium text-neutral-700">Alt text <span class="text-red-500">*</span></label>
                <input id="alt_text" name="alt_text" type="text" required maxlength="255"
                       value="{{ old('alt_text', $reel?->alt_text) }}"
                       placeholder="Describe the reel thumbnail"
                       class="mt-2 block w-full rounded-xl border border-neutral-300 bg-white px-3.5 py-2.5 text-sm text-neutral-900 shadow-sm outline-none transition placeholder:text-neutral-400 focus:border-gold-dark focus:ring-4 focus:ring-gold/20">
            </div>
        </div>
    </div>

    <div class="border-t border-neutral-200"></div>

    <div class="grid gap-8 lg:grid-cols-3">
        <div class="lg:col-span-1">
            <h3 class="text-sm font-semibold text-neutral-900">Thumbnail & display</h3>
            <p class="mt-2 text-sm leading-6 text-neutral-500">Upload a portrait image and control where the reel appears.</p>
        </div>
        <div class="space-y-6 lg:col-span-2">
            <div>
                <label for="thumbnail" class="block text-sm font-medium text-neutral-700">Thumbnail image @if (! $reel)<span class="text-red-500">*</span>@endif</label>
                @if ($reel)
                    <div class="mt-3 flex items-start gap-4 rounded-xl border border-neutral-200 bg-neutral-50 p-4">
                        <img src="{{ $reel->thumbnail_url }}" alt="{{ $reel->alt_text }}"
                             class="h-28 w-20 rounded-lg object-cover ring-1 ring-neutral-200">
                        <div class="text-sm text-neutral-600">
                            <p class="font-medium text-neutral-900">Current thumbnail</p>
                            <p class="mt-1">Upload a new file only if you want to replace this image.</p>
                        </div>
                    </div>
                @endif
                <input id="thumbnail" name="thumbnail" type="file"
                       accept="image/avif,image/jpeg,image/png,image/webp" @if (! $reel) required @endif
                       class="mt-3 block w-full rounded-xl border border-neutral-300 bg-white px-3 py-2.5 text-sm text-neutral-600 file:mr-4 file:rounded-lg file:border-0 file:bg-neutral-900 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white hover:file:bg-neutral-800">
                <p class="mt-2 text-xs text-neutral-500">AVIF, JPG, PNG, or WEBP. Max 4 MB.</p>
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="sort_order" class="block text-sm font-medium text-neutral-700">Sort order</label>
                    <input id="sort_order" name="sort_order" type="number" min="0" max="65535"
                           value="{{ old('sort_order', $reel?->sort_order ?? 0) }}"
                           class="mt-2 block w-full rounded-xl border border-neutral-300 bg-white px-3.5 py-2.5 text-sm text-neutral-900 shadow-sm outline-none transition focus:border-gold-dark focus:ring-4 focus:ring-gold/20">
                    <p class="mt-2 text-xs text-neutral-500">Lower numbers appear first.</p>
                </div>

                <div class="flex items-end">
                    <label class="flex w-full items-start gap-3 rounded-xl border border-neutral-200 bg-neutral-50 px-4 py-3.5 text-sm">
                        <input type="checkbox" name="is_active" value="1"
                               @checked(old('is_active', $reel ? $reel->is_active : true))
                               class="mt-0.5 h-4 w-4 rounded border-neutral-300 text-gold-dark focus:ring-gold/25">
                        <span>
                            <span class="block font-medium text-neutral-900">Show on homepage</span>
                            <span class="mt-1 block text-xs leading-5 text-neutral-500">Turn off to hide this reel without deleting it.</span>
                        </span>
                    </label>
                </div>
            </div>
        </div>
    </div>

    <div class="flex flex-col-reverse gap-3 border-t border-neutral-200 pt-6 sm:flex-row sm:items-center sm:justify-end">
        <a href="{{ route('admin.reels.index') }}" class="inline-flex items-center justify-center rounded-xl px-4 py-2.5 text-sm font-medium text-neutral-700 transition hover:bg-neutral-100 hover:text-neutral-900">Cancel</a>
        <button type="submit"
                class="inline-flex items-center justify-center rounded-xl bg-charcoal px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-neutral-800 focus:outline-none focus:ring-4 focus:ring-gold/30">
            {{ $reel ? 'Save changes' : 'Add reel' }}
        </button>
    </div>
</form>
