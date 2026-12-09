@extends('layouts.admin', ['title' => 'Edit Service'])

@section('content')
    <div class="mb-8">
        <a href="{{ route('admin.services.index') }}" class="inline-flex items-center gap-2 text-sm font-medium text-neutral-600 transition hover:text-neutral-900">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-4 w-4" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
            </svg>
            Back to services
        </a>
        <div class="mt-4">
            <p class="text-sm font-medium text-gold-dark">Services</p>
            <h1 class="mt-2 text-3xl font-semibold tracking-tight text-neutral-900">Edit service</h1>
            <p class="mt-2 text-sm leading-6 text-neutral-600">Update the service name, replace its video, or remove the current video from the homepage popup.</p>
        </div>
    </div>

    <div class="rounded-2xl border border-neutral-200 bg-white shadow-sm">
        <div class="border-b border-neutral-200 px-6 py-4">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-base font-semibold text-neutral-900">{{ $service->title }}</h2>
                    <p class="mt-1 text-sm text-neutral-500">Key: {{ $service->key }}</p>
                </div>
                @if ($service->is_active)
                    <span class="inline-flex w-fit items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-medium text-emerald-700 ring-1 ring-emerald-200">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                        Visible on site
                    </span>
                @else
                    <span class="inline-flex w-fit items-center gap-1.5 rounded-full bg-neutral-100 px-2.5 py-1 text-xs font-medium text-neutral-600 ring-1 ring-neutral-200">
                        <span class="h-1.5 w-1.5 rounded-full bg-neutral-400"></span>
                        Hidden
                    </span>
                @endif
            </div>
        </div>
        <div class="p-6 sm:p-8">
            @include('admin.services.form', [
                'action' => route('admin.services.update', $service),
                'service' => $service,
            ])
        </div>
    </div>
@endsection
