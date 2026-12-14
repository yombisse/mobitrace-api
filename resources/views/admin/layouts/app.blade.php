<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Administration MobiTrace')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 text-slate-800">
    <div class="min-h-screen">
        @if (auth()->check())
            <nav class="bg-slate-900 text-white shadow">
                <div class="mx-auto flex max-w-7xl flex-col gap-3 px-4 py-4 sm:flex-row sm:items-center sm:justify-between">
                    <a href="{{ route('admin.dashboard') }}" class="text-lg font-semibold">MobiTrace Admin</a>
                    <div class="flex flex-wrap items-center gap-3 sm:gap-5">
                        <a href="{{ route('admin.dashboard') }}" class="text-sm hover:text-slate-200">Tableau de bord</a>
                        <a href="{{ route('admin.users.index') }}" class="text-sm hover:text-slate-200">Utilisateurs</a>
                        <form method="POST" action="{{ route('admin.logout') }}">
                            @csrf
                            <button type="submit" class="rounded-lg bg-white/10 px-3 py-2 text-sm hover:bg-white/20">Déconnexion</button>
                        </form>
                    </div>
                </div>
            </nav>
        @endif

        <main class="mx-auto max-w-7xl px-4 py-5 sm:px-6 sm:py-8">
            <div class="mb-5 rounded-lg border px-4 py-3 text-sm {{ config('subscription.enforcement') ? 'border-emerald-200 bg-emerald-50 text-emerald-800' : 'border-amber-300 bg-amber-50 text-amber-900' }}">
                @if (config('subscription.enforcement'))
                    <span class="font-semibold">Mode actif :</span>
                    l’abonnement et la suspension sont appliqués à l’application mobile.
                @else
                    <span class="font-semibold">Mode non bloquant :</span>
                    l'abonnement et la suspension n'affectent pas encore l'application mobile.
                @endif
            </div>

            @if (session('success'))
                <div class="mb-4 rounded border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('temporary_access_code'))
                <section class="mb-5 rounded-xl border-2 border-violet-300 bg-violet-50 p-4 shadow-sm" aria-labelledby="temporary-code-title">
                    <h2 id="temporary-code-title" class="font-semibold text-violet-950">Nouveau code d’accès temporaire</h2>
                    <p class="mt-1 text-sm text-violet-900">Ce code ne sera plus affiché après avoir quitté ou actualisé cette page. Communiquez-le à l’utilisateur de manière sécurisée.</p>
                    <div class="mt-3 flex flex-wrap items-center gap-3">
                        <code data-temporary-access-code class="rounded-lg bg-white px-4 py-2 font-mono text-2xl font-bold tracking-widest text-violet-950">{{ session('temporary_access_code') }}</code>
                        <button type="button" data-copy-temporary-code class="rounded-lg bg-violet-700 px-4 py-2 text-sm font-semibold text-white hover:bg-violet-800">Copier</button>
                        <span data-copy-status class="text-sm text-violet-900" role="status" aria-live="polite"></span>
                    </div>
                </section>
            @endif
            @if ($errors->any())
                <div class="mb-4 rounded border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            @yield('content')
        </main>
    </div>
    <script>
        document.querySelectorAll('form[data-confirm]').forEach((form) => {
            form.addEventListener('submit', (event) => {
                if (!window.confirm(form.dataset.confirm)) {
                    event.preventDefault();
                }
            });
        });

        document.querySelector('[data-copy-temporary-code]')?.addEventListener('click', async (event) => {
            const button = event.currentTarget;
            const code = document.querySelector('[data-temporary-access-code]')?.textContent?.trim();
            const status = document.querySelector('[data-copy-status]');
            if (!code || !status) return;

            try {
                await navigator.clipboard.writeText(code);
                status.textContent = 'Code copié.';
            } catch {
                status.textContent = 'Copie impossible dans ce navigateur.';
            }
        });
    </script>
</body>
</html>
