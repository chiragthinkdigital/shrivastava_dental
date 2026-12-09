@extends('layouts.admin', ['title' => 'Services'])

@section('content')
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-sm font-medium text-gold-dark">Homepage content</p>
            <h1 class="mt-2 text-3xl font-semibold tracking-tight text-neutral-900">Services</h1>
            <p class="mt-2 max-w-2xl text-sm leading-6 text-neutral-600">Manage the service videos shown in each service popup on the homepage. Upload a new video, replace an existing one, or remove it.</p>
        </div>
    </div>

    <div class="mt-8 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-2xl border border-neutral-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-neutral-500">Total services</p>
            <p class="mt-3 text-3xl font-semibold tracking-tight text-neutral-900">{{ $services->count() }}</p>
        </div>
        <div class="rounded-2xl border border-neutral-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-neutral-500">Visible on site</p>
            <p class="mt-3 text-3xl font-semibold tracking-tight text-emerald-700">{{ $services->where('is_active', true)->count() }}</p>
        </div>
        <div class="rounded-2xl border border-neutral-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-neutral-500">With video</p>
            <p class="mt-3 text-3xl font-semibold tracking-tight text-gold-dark">{{ $services->filter(fn ($service) => filled($service->video_url))->count() }}</p>
        </div>
        <div class="rounded-2xl border border-neutral-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-neutral-500">Missing video</p>
            <p class="mt-3 text-3xl font-semibold tracking-tight text-amber-600">{{ $services->filter(fn ($service) => blank($service->video_url))->count() }}</p>
        </div>
    </div>

    <div class="mt-8 overflow-hidden rounded-2xl border border-neutral-200 bg-white shadow-sm">
        <div class="border-b border-neutral-200 px-6 py-4">
            <h2 class="text-base font-semibold text-neutral-900">All services</h2>
            <p class="mt-1 text-sm text-neutral-500">These are the services shown in the website services section.</p>
        </div>

        @if ($services->isEmpty())
            <div class="px-6 py-14 text-center">
                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-neutral-100 text-neutral-500">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-6 w-6" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 8.25 20.25H6A2.25 2.25 0 0 1 3.75 18v-2.25Z" />
                    </svg>
                </div>
                <h3 class="mt-4 text-sm font-semibold text-neutral-900">No services found</h3>
                <p class="mt-2 text-sm text-neutral-500">Run the database seeder to load the default services.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-neutral-200 text-left text-sm">
                    <thead class="bg-neutral-50 text-xs font-semibold tracking-wide text-neutral-500 uppercase">
                    <tr>
                        <th class="px-6 py-3">Order</th>
                        <th class="px-6 py-3">Service</th>
                        <th class="px-6 py-3">Video</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3 text-right">Actions</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-200 bg-white">
                    @foreach ($services as $service)
                        <tr class="align-top">
                            <td class="px-6 py-4 whitespace-nowrap text-neutral-500">
                                <span class="inline-flex min-w-8 items-center justify-center rounded-lg bg-neutral-100 px-2 py-1 text-xs font-semibold text-neutral-700">{{ $service->sort_order }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <p class="font-medium text-neutral-900">{{ $service->title }}</p>
                                <p class="mt-1 text-xs text-neutral-500">{{ $service->key }}</p>
                            </td>
                            <td class="px-6 py-4">
                                @if ($service->video_url)
                                    <div class="flex items-center gap-3">
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-cream px-2.5 py-1 text-xs font-medium text-gold-dark ring-1 ring-gold/50">
                                            <span class="h-1.5 w-1.5 rounded-full bg-gold"></span>
                                            Video added
                                        </span>
                                        <a href="{{ $service->video_url }}" target="_blank" rel="noopener noreferrer"
                                           class="text-sm font-medium text-neutral-700 underline decoration-neutral-300 underline-offset-4 hover:text-gold-dark">
                                            Preview
                                        </a>
                                    </div>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-2.5 py-1 text-xs font-medium text-amber-700 ring-1 ring-amber-200">
                                        <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                        No video
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if ($service->is_active)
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
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('admin.services.edit', $service) }}"
                                   class="inline-flex items-center rounded-lg border border-neutral-200 bg-white px-3 py-2 text-sm font-medium text-neutral-700 transition hover:bg-neutral-50 hover:text-neutral-900">
                                    Edit
                                </a>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
