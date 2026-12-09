@extends('layouts.admin', ['title' => 'Instagram Reels'])

@section('content')
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-sm font-medium text-gold-dark">Homepage content</p>
            <h1 class="mt-2 text-3xl font-semibold tracking-tight text-neutral-900">Instagram reels</h1>
            <p class="mt-2 max-w-2xl text-sm leading-6 text-neutral-600">Manage the reel cards shown on the homepage. You can add new reels, update thumbnails, reorder them, or hide them without deleting.</p>
        </div>
        <a href="{{ route('admin.reels.create') }}"
           class="inline-flex items-center justify-center gap-2 rounded-xl bg-charcoal px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-neutral-800">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-4 w-4" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            Add reel
        </a>
    </div>

    <div class="mt-8 grid gap-4 sm:grid-cols-3">
        <div class="rounded-2xl border border-neutral-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-neutral-500">Total reels</p>
            <p class="mt-3 text-3xl font-semibold tracking-tight text-neutral-900">{{ $reels->count() }}</p>
        </div>
        <div class="rounded-2xl border border-neutral-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-neutral-500">Visible on site</p>
            <p class="mt-3 text-3xl font-semibold tracking-tight text-emerald-700">{{ $reels->where('is_active', true)->count() }}</p>
        </div>
        <div class="rounded-2xl border border-neutral-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-neutral-500">Hidden</p>
            <p class="mt-3 text-3xl font-semibold tracking-tight text-neutral-700">{{ $reels->where('is_active', false)->count() }}</p>
        </div>
    </div>

    <div class="mt-8 overflow-hidden rounded-2xl border border-neutral-200 bg-white shadow-sm">
        <div class="border-b border-neutral-200 px-6 py-4">
            <h2 class="text-base font-semibold text-neutral-900">All reels</h2>
            <p class="mt-1 text-sm text-neutral-500">Lower sort order appears first on the homepage.</p>
        </div>

        @if ($reels->isEmpty())
            <div class="px-6 py-14 text-center">
                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-neutral-100 text-neutral-500">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-6 w-6" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m15.75 10.5 4.72-4.72a.75.75 0 0 1 1.28.53v11.38a.75.75 0 0 1-1.28.53l-4.72-4.72M4.5 18.75h9a2.25 2.25 0 0 0 2.25-2.25v-9A2.25 2.25 0 0 0 13.5 5.25h-9A2.25 2.25 0 0 0 2.25 7.5v9A2.25 2.25 0 0 0 4.5 18.75Z" />
                    </svg>
                </div>
                <h3 class="mt-4 text-sm font-semibold text-neutral-900">No reels yet</h3>
                <p class="mt-2 text-sm text-neutral-500">Add your first Instagram reel to show it on the homepage.</p>
                <a href="{{ route('admin.reels.create') }}" class="mt-6 inline-flex items-center rounded-xl bg-charcoal px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-neutral-800">Add reel</a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-neutral-200 text-left text-sm">
                    <thead class="bg-neutral-50 text-xs font-semibold tracking-wide text-neutral-500 uppercase">
                    <tr>
                        <th class="px-6 py-3">Order</th>
                        <th class="px-6 py-3">Thumbnail</th>
                        <th class="px-6 py-3">Reel</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3 text-right">Actions</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-200 bg-white">
                    @foreach ($reels as $reel)
                        <tr class="align-top">
                            <td class="px-6 py-4 whitespace-nowrap text-neutral-500">
                                <span class="inline-flex min-w-8 items-center justify-center rounded-lg bg-neutral-100 px-2 py-1 text-xs font-semibold text-neutral-700">{{ $reel->sort_order }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <img src="{{ $reel->thumbnail_url }}" alt="{{ $reel->alt_text }}"
                                     class="h-20 w-14 rounded-xl object-cover ring-1 ring-neutral-200">
                            </td>
                            <td class="px-6 py-4">
                                <a href="{{ $reel->url }}" target="_blank" rel="noopener noreferrer"
                                   class="font-medium text-neutral-900 underline decoration-neutral-300 underline-offset-4 hover:text-gold-dark hover:decoration-gold">
                                    {{ \Illuminate\Support\Str::limit($reel->url, 56) }}
                                </a>
                                <p class="mt-2 max-w-md text-xs leading-5 text-neutral-500">{{ $reel->alt_text }}</p>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if ($reel->is_active)
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-medium text-emerald-700 ring-1 ring-emerald-200">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                        Visible
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-neutral-100 px-2.5 py-1 text-xs font-medium text-neutral-600 ring-1 ring-neutral-200">
                                        <span class="h-1.5 w-1.5 rounded-full bg-neutral-400"></span>
                                        Hidden
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.reels.edit', $reel) }}"
                                       class="inline-flex items-center rounded-lg border border-neutral-200 bg-white px-3 py-2 text-sm font-medium text-neutral-700 transition hover:bg-neutral-50 hover:text-neutral-900">
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('admin.reels.destroy', $reel) }}" onsubmit="return confirm('Delete this reel? This cannot be undone.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center rounded-lg px-3 py-2 text-sm font-medium text-red-600 transition hover:bg-red-50 hover:text-red-700">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
