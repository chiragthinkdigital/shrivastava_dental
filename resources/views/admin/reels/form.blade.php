<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="space-y-6">
    @csrf
    @if ($reel)
        @method('PUT')
    @endif

    <div class="space-y-2">
        <label for="url" class="block text-sm font-medium text-stone-700">Instagram reel URL</label>
        <input id="url" name="url" type="url" required maxlength="2048"
               value="{{ old('url', $reel?->url) }}"
               placeholder="https://www.instagram.com/reel/..."
               class="w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm outline-none transition focus:border-stone-900 focus:ring-2 focus:ring-stone-900/10">
    </div>

    <div class="space-y-2">
        <label for="alt_text" class="block text-sm font-medium text-stone-700">Alt text</label>
        <input id="alt_text" name="alt_text" type="text" required maxlength="255"
               value="{{ old('alt_text', $reel?->alt_text) }}"
               class="w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm outline-none transition focus:border-stone-900 focus:ring-2 focus:ring-stone-900/10">
    </div>

    <div class="space-y-2">
        <label for="thumbnail" class="block text-sm font-medium text-stone-700">Thumbnail</label>
        @if ($reel)
            <img src="{{ $reel->thumbnail_url }}" alt="{{ $reel->alt_text }}"
                 class="mb-3 h-24 w-20 rounded-lg object-cover ring-1 ring-stone-200">
        @endif
        <input id="thumbnail" name="thumbnail" type="file"
               accept="image/avif,image/jpeg,image/png,image/webp" @if (! $reel) required @endif
               class="block w-full text-sm text-stone-600 file:mr-4 file:rounded-lg file:border-0 file:bg-stone-900 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white hover:file:bg-stone-800">
        <p class="text-xs text-stone-500">AVIF, JPG, PNG, or WEBP up to 4 MB.</p>
    </div>

    <div class="grid gap-6 sm:grid-cols-2">
        <div class="space-y-2">
            <label for="sort_order" class="block text-sm font-medium text-stone-700">Sort order</label>
            <input id="sort_order" name="sort_order" type="number" min="0" max="65535"
                   value="{{ old('sort_order', $reel?->sort_order ?? 0) }}"
                   class="w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm outline-none transition focus:border-stone-900 focus:ring-2 focus:ring-stone-900/10">
            <p class="text-xs text-stone-500">Lower numbers appear first.</p>
        </div>

        <label class="flex items-center gap-3 self-end rounded-lg border border-stone-200 bg-stone-50 px-3 py-2 text-sm">
            <input type="checkbox" name="is_active" value="1"
                   @checked(old('is_active', $reel ? $reel->is_active : true))
                   class="h-4 w-4 rounded border-stone-300 text-stone-900 focus:ring-stone-900/20">
            Show on homepage
        </label>
    </div>

    <div class="flex flex-wrap items-center gap-4 border-t border-stone-200 pt-6">
        <button type="submit"
                class="rounded-lg bg-stone-900 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-stone-800">
            {{ $reel ? 'Save changes' : 'Add reel' }}
        </button>
        <a href="{{ route('admin.reels.index') }}" class="text-sm font-medium text-stone-600 hover:text-stone-900">Cancel</a>
    </div>
</form>
