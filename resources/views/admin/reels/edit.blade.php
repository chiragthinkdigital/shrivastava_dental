@extends('layouts.admin', ['title' => 'Edit reel'])

@section('content')
    <div class="max-w-2xl">
        <h1 class="text-2xl font-semibold tracking-tight">Edit reel</h1>
        <p class="mt-2 text-sm text-stone-600">Leave the thumbnail empty to keep the current image.</p>

        <div class="mt-8 rounded-2xl border border-stone-200 bg-white p-8 shadow-sm">
            @include('admin.reels.form', [
                'action' => route('admin.reels.update', $reel),
                'reel' => $reel,
            ])
        </div>
    </div>
@endsection
