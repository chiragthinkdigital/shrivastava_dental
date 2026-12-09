@extends('layouts.admin', ['title' => 'Edit Reel'])

@section('content')
    <div class="mb-8">
        <a href="{{ route('admin.reels.index') }}" class="inline-flex items-center gap-2 text-sm font-medium text-neutral-600 transition hover:text-neutral-900">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-4 w-4" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
            </svg>
            Back to reels
        </a>
        <div class="mt-4">
            <p class="text-sm font-medium text-gold-dark">Instagram reels</p>
            <h1 class="mt-2 text-3xl font-semibold tracking-tight text-neutral-900">Edit reel</h1>
            <p class="mt-2 text-sm leading-6 text-neutral-600">Update the reel link, thumbnail, or visibility. Leave the thumbnail empty to keep the current image.</p>
        </div>
    </div>

    <div class="rounded-2xl border border-neutral-200 bg-white shadow-sm">
        <div class="border-b border-neutral-200 px-6 py-4">
            <h2 class="text-base font-semibold text-neutral-900">Reel details</h2>
            <p class="mt-1 text-sm text-neutral-500">Changes go live on the homepage after saving.</p>
        </div>
        <div class="p-6 sm:p-8">
            @include('admin.reels.form', [
                'action' => route('admin.reels.update', $reel),
                'reel' => $reel,
            ])
        </div>
    </div>
@endsection
