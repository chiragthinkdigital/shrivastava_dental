@extends('layouts.admin', ['title' => 'Sign in'])

@section('content')
    <div class="mx-auto max-w-md">
        <div class="rounded-2xl border border-stone-200 bg-white p-8 shadow-sm">
            <h1 class="text-2xl font-semibold tracking-tight">Admin sign in</h1>
            <p class="mt-2 text-sm text-stone-600">Manage the Instagram reels shown on the homepage.</p>

            <form method="POST" action="{{ route('login.store') }}" class="mt-8 space-y-5">
                @csrf

                <div class="space-y-2">
                    <label for="email" class="block text-sm font-medium text-stone-700">Email</label>
                    <input id="email" name="email" type="email" autocomplete="username" required
                           value="{{ old('email') }}"
                           class="w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm outline-none transition focus:border-stone-900 focus:ring-2 focus:ring-stone-900/10">
                </div>

                <div class="space-y-2">
                    <label for="password" class="block text-sm font-medium text-stone-700">Password</label>
                    <input id="password" name="password" type="password" autocomplete="current-password" required
                           class="w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm outline-none transition focus:border-stone-900 focus:ring-2 focus:ring-stone-900/10">
                </div>

                <button type="submit"
                        class="w-full rounded-lg bg-stone-900 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-stone-800">
                    Sign in
                </button>
            </form>
        </div>
    </div>
@endsection
