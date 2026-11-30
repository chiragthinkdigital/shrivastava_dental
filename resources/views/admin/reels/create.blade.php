@extends('layouts.admin', ['title' => 'Add reel'])

@section('content')
    <div class="max-w-2xl">
        <h1 class="text-2xl font-semibold tracking-tight">Add reel</h1>
        <p class="mt-2 text-sm text-stone-600">Upload a portrait thumbnail and paste the Instagram reel URL.</p>

        <div class="mt-8 rounded-2xl border border-stone-200 bg-white p-8 shadow-sm">
            @include('admin.reels.form', [
                'action' => route('admin.reels.store'),
                'reel' => null,
            ])
        </div>
    </div>
@endsection
