@extends('layouts.admin', ['title' => 'Sign in'])

@section('content')
    <div class="rounded-2xl border border-neutral-200 bg-white p-8 shadow-sm">
        <div class="mb-8">
            <h1 class="text-2xl font-semibold tracking-tight text-neutral-900">Welcome back</h1>
            <p class="mt-2 text-sm leading-6 text-neutral-600">Sign in to manage Instagram reels and service videos on your website.</p>
        </div>

        <form method="POST" action="{{ route('login.store') }}" class="space-y-5">
            @csrf

            <div>
                <label for="email" class="block text-sm font-medium text-neutral-700">Email address</label>
                <input id="email" name="email" type="email" autocomplete="username" required autofocus
                       value="{{ old('email') }}"
                       class="mt-2 block w-full rounded-xl border border-neutral-300 bg-white px-3.5 py-2.5 text-sm text-neutral-900 shadow-sm outline-none transition placeholder:text-neutral-400 focus:border-gold-dark focus:ring-4 focus:ring-gold/20">
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-neutral-700">Password</label>
                <input id="password" name="password" type="password" autocomplete="current-password" required
                       class="mt-2 block w-full rounded-xl border border-neutral-300 bg-white px-3.5 py-2.5 text-sm text-neutral-900 shadow-sm outline-none transition placeholder:text-neutral-400 focus:border-gold-dark focus:ring-4 focus:ring-gold/20">
            </div>

            <button type="submit"
                    class="inline-flex w-full items-center justify-center rounded-xl bg-charcoal px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-neutral-800 focus:outline-none focus:ring-4 focus:ring-gold/30">
                Sign in
            </button>
        </form>
    </div>
@endsection
