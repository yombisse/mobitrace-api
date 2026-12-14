@extends('admin.layouts.app')

@section('title', 'Utilisateurs')

@section('content')
    <header class="mb-6">
        <h1 class="text-2xl font-bold text-slate-900 sm:text-3xl">Utilisateurs</h1>
        <p class="mt-1 text-sm text-slate-600">Recherchez un agent et consultez son abonnement ou son activité.</p>
    </header>

    <form method="GET" action="{{ route('admin.users.index') }}" class="mb-5 grid gap-3 rounded-xl border border-slate-200 bg-white p-4 shadow-sm sm:grid-cols-[minmax(0,1fr)_220px_auto]">
        <label class="sr-only" for="user-search">Recherche</label>
        <input id="user-search" type="search" name="search" value="{{ $search }}" placeholder="Nom, téléphone ou code agent" class="min-w-0 rounded-lg border border-slate-300 px-3 py-3 focus:border-sky-600 focus:outline-none focus:ring-2 focus:ring-sky-200">
        <label class="sr-only" for="subscription-status">Statut de l’abonnement</label>
        <select id="subscription-status" name="status" class="rounded-lg border border-slate-300 px-3 py-3 focus:border-sky-600 focus:outline-none focus:ring-2 focus:ring-sky-200">
            <option value="">Tous les statuts</option>
            <option value="actif" @selected($status === 'actif')>Actif</option>
            <option value="expire_bientot" @selected($status === 'expire_bientot')>Expire bientôt</option>
            <option value="expire" @selected($status === 'expire')>Expiré</option>
            <option value="jamais" @selected($status === 'jamais')>Jamais activé</option>
        </select>
        <button type="submit" class="rounded-lg bg-sky-700 px-4 py-3 font-semibold text-white hover:bg-sky-800">Rechercher</button>
    </form>

    <p class="mb-3 text-sm text-slate-600">{{ $users->total() }} utilisateur(s)</p>

    <div class="space-y-3 md:hidden">
        @forelse ($users as $user)
            <article class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <h2 class="truncate font-semibold text-slate-900">{{ $user->name }}</h2>
                        <p class="mt-1 text-sm text-slate-600">{{ $user->telephone }}</p>
                        <p class="text-sm text-slate-600">Code agent : {{ $user->code_agent ?? '—' }}</p>
                    </div>
                    <div class="shrink-0 text-right">
                        <x-admin.status-badge :user="$user" />
                    </div>
                </div>
                <dl class="mt-4 grid grid-cols-2 gap-3 border-t border-slate-100 pt-3 text-sm">
                    <div>
                        <dt class="text-slate-500">Expire le</dt>
                        <dd class="mt-1 font-medium">{{ $user->abonnement_expire_le?->format('d/m/Y') ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-slate-500">Dernière activité</dt>
                        <dd class="mt-1 font-medium">{{ $user->derniere_activite ?? 'Jamais' }}</dd>
                    </div>
                </dl>
                <a href="{{ route('admin.users.show', $user) }}" class="mt-4 inline-flex w-full justify-center rounded-lg border border-sky-700 px-4 py-2.5 font-semibold text-sky-800 hover:bg-sky-50">Ouvrir la fiche</a>
            </article>
        @empty
            <p class="rounded-xl bg-white p-6 text-center text-slate-600 shadow-sm">Aucun utilisateur trouvé.</p>
        @endforelse
    </div>

    <div class="hidden overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm md:block">
        <div class="overflow-x-auto">
            <table class="min-w-full text-left">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-600">
                <tr>
                        <th scope="col" class="px-4 py-3">Agent</th>
                        <th scope="col" class="px-4 py-3">Téléphone</th>
                        <th scope="col" class="px-4 py-3">Abonnement</th>
                        <th scope="col" class="px-4 py-3">Expire le</th>
                        <th scope="col" class="px-4 py-3">Dernière activité</th>
                        <th scope="col" class="px-4 py-3"><span class="sr-only">Action</span></th>
                </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($users as $user)
                        <tr class="align-top">
                            <td class="px-4 py-4">
                                <div class="font-semibold text-slate-900">{{ $user->name }}</div>
                                <div class="mt-1 text-sm text-slate-500">{{ $user->code_agent ?? '—' }}</div>
                            </td>
                            <td class="px-4 py-4">{{ $user->telephone }}</td>
                            <td class="px-4 py-4"><x-admin.status-badge :user="$user" /></td>
                            <td class="px-4 py-4">{{ $user->abonnement_expire_le?->format('d/m/Y') ?? '—' }}</td>
                            <td class="px-4 py-4">{{ $user->derniere_activite ?? 'Jamais' }}</td>
                            <td class="px-4 py-4 text-right">
                                <a href="{{ route('admin.users.show', $user) }}" class="font-semibold text-sky-800 hover:underline">Ouvrir</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-8 text-center text-slate-600">Aucun utilisateur trouvé.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($users->hasPages())
        <nav class="mt-5" aria-label="Pagination des utilisateurs">
            {{ $users->links() }}
        </nav>
    @endif
@endsection
