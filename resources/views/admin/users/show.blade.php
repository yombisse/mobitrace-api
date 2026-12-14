@extends('admin.layouts.app')

@section('title', 'Fiche utilisateur')

@section('content')
    <header class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div class="min-w-0">
            <h1 class="break-words text-2xl font-bold text-slate-900 sm:text-3xl">{{ $user->name }}</h1>
            <p class="mt-1 text-slate-600">{{ $user->telephone }} · {{ $user->code_agent ?? 'Sans code agent' }}</p>
        </div>
        <a href="{{ route('admin.users.index') }}" class="inline-flex justify-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold hover:bg-slate-50">Retour à la liste</a>
    </header>

    <div class="grid gap-5 lg:grid-cols-[minmax(0,1fr)_minmax(20rem,0.8fr)]">
        <section class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6">
            <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                <h2 class="text-lg font-semibold">Informations de l’agent</h2>
                <x-admin.status-badge :user="$user" />
            </div>
            <dl class="divide-y divide-slate-100 text-sm">
                <div class="flex flex-col gap-1 py-3 sm:flex-row sm:justify-between"><dt class="text-slate-500">Email</dt><dd class="break-all font-medium">{{ $user->email ?? '—' }}</dd></div>
                <div class="flex flex-col gap-1 py-3 sm:flex-row sm:justify-between"><dt class="text-slate-500">Code agent</dt><dd class="font-medium">{{ $user->code_agent ?? '—' }}</dd></div>
                <div class="flex flex-col gap-1 py-3 sm:flex-row sm:justify-between"><dt class="text-slate-500">Expiration de l’abonnement</dt><dd class="font-medium">{{ $user->abonnement_expire_le?->format('d/m/Y') ?? 'Jamais activé' }}</dd></div>
                <div class="flex flex-col gap-1 py-3 sm:flex-row sm:justify-between"><dt class="text-slate-500">Inscription</dt><dd class="font-medium">{{ $user->created_at?->format('d/m/Y H:i') ?? '—' }}</dd></div>
                <div class="flex flex-col gap-1 py-3 sm:flex-row sm:justify-between"><dt class="text-slate-500">Dernière activité</dt><dd class="font-medium">{{ $user->derniere_activite ?? 'Jamais' }}</dd></div>
                <div class="flex flex-col gap-1 py-3 sm:flex-row sm:justify-between"><dt class="text-slate-500">Transactions</dt><dd class="font-medium">{{ $user->transactions()->count() }}</dd></div>
                <div class="flex flex-col gap-1 py-3 sm:flex-row sm:justify-between"><dt class="text-slate-500">Clients</dt><dd class="font-medium">{{ $user->clients()->count() }}</dd></div>
            </dl>
        </section>

        <section class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6">
            <h2 class="mb-4 text-lg font-semibold">Actions sur le compte</h2>
            <div class="grid gap-3 sm:grid-cols-2">
                <x-admin.confirm-form :action="route('admin.users.activate', $user)" method="PATCH" confirmation="Activer l’abonnement pour 7 jours ?">
                    <input type="hidden" name="days" value="7">
                    <button type="submit" class="w-full rounded-lg bg-emerald-700 px-3 py-3 text-sm font-semibold text-white hover:bg-emerald-800">Activer · 7 jours</button>
                </x-admin.confirm-form>
                <x-admin.confirm-form :action="route('admin.users.activate', $user)" method="PATCH" confirmation="Activer l’abonnement pour 30 jours ?">
                    <input type="hidden" name="days" value="30">
                    <button type="submit" class="w-full rounded-lg bg-emerald-700 px-3 py-3 text-sm font-semibold text-white hover:bg-emerald-800">Activer · 30 jours</button>
                </x-admin.confirm-form>
                <x-admin.confirm-form :action="route('admin.users.activate', $user)" method="PATCH" confirmation="Activer l’abonnement pour un an ?">
                    <input type="hidden" name="days" value="365">
                    <button type="submit" class="w-full rounded-lg bg-emerald-700 px-3 py-3 text-sm font-semibold text-white hover:bg-emerald-800">Activer · 1 an</button>
                </x-admin.confirm-form>
                <x-admin.confirm-form :action="route('admin.users.extend', $user)" method="PATCH" confirmation="Prolonger l’abonnement avec la durée saisie ?">
                    <div class="flex gap-2">
                        <label class="sr-only" for="extension-days">Durée de prolongation en jours</label>
                        <input id="extension-days" type="number" name="days" value="30" min="1" max="3650" required class="w-24 min-w-0 rounded-lg border border-slate-300 px-3 py-2.5">
                        <button type="submit" class="flex-1 rounded-lg bg-sky-700 px-3 py-2.5 text-sm font-semibold text-white hover:bg-sky-800">Prolonger (jours)</button>
                    </div>
                </x-admin.confirm-form>
                <x-admin.confirm-form :action="route('admin.users.deactivate', $user)" method="PATCH" confirmation="Désactiver cet abonnement ?">
                    <button type="submit" class="w-full rounded-lg bg-amber-700 px-3 py-3 text-sm font-semibold text-white hover:bg-amber-800">Désactiver</button>
                </x-admin.confirm-form>
                @if ($user->est_suspendu)
                    <x-admin.confirm-form :action="route('admin.users.reactivate', $user)" method="PATCH">
                        <button type="submit" class="w-full rounded-lg bg-slate-700 px-3 py-3 text-sm font-semibold text-white hover:bg-slate-800">Réactiver le compte</button>
                    </x-admin.confirm-form>
                @elseif (auth()->id() !== $user->id && ! $user->is_admin)
                    <x-admin.confirm-form :action="route('admin.users.suspend', $user)" method="PATCH" confirmation="Suspendre cet utilisateur ?">
                        <button type="submit" class="w-full rounded-lg bg-red-700 px-3 py-3 text-sm font-semibold text-white hover:bg-red-800">Suspendre le compte</button>
                    </x-admin.confirm-form>
                @endif
                <x-admin.confirm-form :action="route('admin.users.reset-access-code', $user)" confirmation="Réinitialiser le code d’accès ? L’ancien code ne fonctionnera plus.">
                    <button type="submit" class="w-full rounded-lg bg-violet-700 px-3 py-3 text-sm font-semibold text-white hover:bg-violet-800">Réinitialiser le code</button>
                </x-admin.confirm-form>
                @if ($user->trashed())
                    <x-admin.confirm-form :action="route('admin.users.restore', $user)" confirmation="Restaurer ce compte ?">
                        <button type="submit" class="w-full rounded-lg bg-emerald-700 px-3 py-3 text-sm font-semibold text-white hover:bg-emerald-800">Restaurer le compte</button>
                    </x-admin.confirm-form>
                @elseif (auth()->id() !== $user->id && ! $user->is_admin)
                    <x-admin.confirm-form :action="route('admin.users.destroy', $user)" method="DELETE" confirmation="Supprimer ce compte ? Il sera placé dans la corbeille.">
                        <button type="submit" class="w-full rounded-lg bg-red-800 px-3 py-3 text-sm font-semibold text-white hover:bg-red-900">Supprimer le compte</button>
                    </x-admin.confirm-form>
                @endif
            </div>
        </section>
    </div>
@endsection
