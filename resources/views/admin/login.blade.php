@extends('admin.layouts.app')

@section('title', 'Connexion admin')

@section('content')
    <section class="mx-auto mt-8 max-w-md rounded-xl bg-white p-5 shadow-sm sm:mt-16 sm:p-8">
        <h1 class="mb-2 text-2xl font-semibold">Connexion administrateur</h1>
        <p class="mb-6 text-sm text-slate-600">Connectez-vous avec votre téléphone et votre code d’accès.</p>

        <form method="POST" action="{{ route('admin.login.submit') }}" class="space-y-5">
            @csrf
            <div>
                <label for="telephone" class="mb-1 block text-sm font-medium text-slate-800">Téléphone</label>
                <input id="telephone" name="telephone" type="tel" inputmode="tel" autocomplete="username" value="{{ old('telephone') }}" required aria-describedby="telephone-error" class="w-full rounded-lg border border-slate-300 px-3 py-3 focus:border-sky-600 focus:outline-none focus:ring-2 focus:ring-sky-200">
                @error('telephone')
                    <p id="telephone-error" class="mt-1 text-sm text-red-700">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="code" class="mb-1 block text-sm font-medium text-slate-800">Code d’accès</label>
                <input id="code" name="code" type="password" inputmode="numeric" autocomplete="current-password" required aria-describedby="code-error" class="w-full rounded-lg border border-slate-300 px-3 py-3 focus:border-sky-600 focus:outline-none focus:ring-2 focus:ring-sky-200">
                @error('code')
                    <p id="code-error" class="mt-1 text-sm text-red-700">{{ $message }}</p>
                @enderror
            </div>
            <div class="flex items-center gap-2">
                <input id="remember" name="remember" type="checkbox" value="1" class="h-4 w-4 rounded border-slate-300">
                <label for="remember" class="text-sm">Se souvenir de moi</label>
            </div>
            <button type="submit" class="w-full rounded-lg bg-sky-700 px-4 py-3 font-semibold text-white hover:bg-sky-800 focus:outline-none focus:ring-2 focus:ring-sky-400 focus:ring-offset-2">Se connecter</button>
        </form>
    </section>
@endsection
