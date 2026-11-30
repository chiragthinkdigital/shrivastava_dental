@extends('layouts.admin', ['title' => 'Instagram reels'])

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight">Instagram reels</h1>
            <p class="mt-2 text-sm text-stone-600">Add, edit, reorder, and hide reel cards on the homepage.</p>
        </div>
        <a href="{{ route('admin.reels.create') }}"
           class="rounded-lg bg-stone-900 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-stone-800">
            Add reel
        </a>
    </div>

    <div class="mt-8 overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-sm">
        @if ($reels->isEmpty())
            <p class="px-6 py-10 text-center text-sm text-stone-600">No reels yet. Add the first reel to get started.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-4xl text-left text-sm">
                    <thead class="border-b border-stone-200 bg-stone-50 text-xs tracking-wide text-stone-500 uppercase">
                    <tr>
                        <th class="px-6 py-3">Order</th>
                        <th class="px-6 py-3">Thumbnail</th>
                        <th class="px-6 py-3">Reel</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3 text-right">Actions</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200">
                    @foreach ($reels as $reel)
                        <tr>
                            <td class="px-6 py-4 text-stone-500">{{ $reel->sort_order }}</td>
                            <td class="px-6 py-4">
                                <img src="{{ $reel->thumbnail_url }}" alt="{{ $reel->alt_text }}"
                                     class="h-16 w-12 rounded-md object-cover ring-1 ring-stone-200">
                            </td>
                            <td class="px-6 py-4">
                                <a href="{{ $reel->url }}" target="_blank" rel="noopener noreferrer"
                                   class="font-medium text-stone-900 underline decoration-stone-300 underline-offset-4 hover:decoration-stone-900">
                                    {{ \Illuminate\Support\Str::limit($reel->url, 64) }}
                                </a>
                                <p class="mt-1 text-xs text-stone-500">{{ $reel->alt_text }}</p>
                            </td>
                            <td class="px-6 py-4">
                                @if ($reel->is_active)
                                    <span class="inline-flex rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-medium text-emerald-700 ring-1 ring-emerald-200">Visible</span>
                                @else
                                    <span class="inline-flex rounded-full bg-stone-100 px-2.5 py-1 text-xs font-medium text-stone-600 ring-1 ring-stone-200">Hidden</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-4">
                                    <a href="{{ route('admin.reels.edit', $reel) }}" class="font-medium text-stone-700 hover:text-stone-900">Edit</a>
                                    <form method="POST" action="{{ route('admin.reels.destroy', $reel) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="font-medium text-red-600 hover:text-red-800">Delete</button>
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
