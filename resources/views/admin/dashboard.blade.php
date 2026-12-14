@extends('admin.layouts.app')

@section('title', 'Tableau de bord admin')

@section('content')
    <header class="mb-6">
        <h1 class="text-2xl font-bold text-slate-900 sm:text-3xl">Tableau de bord</h1>
        <p class="mt-1 text-sm text-slate-600">Vue d’ensemble des comptes et des abonnements.</p>
    </header>

    <div class="grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-3 xl:grid-cols-5">
        <x-admin.stat-card label="Total utilisateurs" :value="$stats['total_utilisateurs']" />
        <x-admin.stat-card label="Actifs" :value="$stats['utilisateurs_actifs']" />
        <x-admin.stat-card label="Expirés" :value="$stats['utilisateurs_expirés']" />
        <x-admin.stat-card label="Expire sous 7 jours" :value="$stats['utilisateurs_expirent_sous_7_jours']" />
        <x-admin.stat-card label="Nouveaux ce mois" :value="$stats['nouveaux_ce_mois']" />
    </div>

    <section class="mt-6 rounded-xl border border-slate-200 bg-white p-4 shadow-sm sm:mt-8 sm:p-6">
        <div class="mb-4 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-xl font-semibold">À relancer</h2>
                <p class="text-sm text-slate-600">Comptes sans abonnement ou expirant dans les cinq jours.</p>
            </div>
            <a href="{{ route('admin.users.index') }}" class="font-medium text-sky-700 hover:underline">Voir tous les utilisateurs</a>
        </div>
        @if ($stats['a_relancer']->isEmpty())
            <p class="rounded-lg bg-slate-50 p-4 text-sm text-slate-600">Aucune relance nécessaire pour le moment.</p>
        @else
            <ul class="divide-y divide-slate-200">
                @foreach ($stats['a_relancer'] as $user)
                    <li class="flex flex-col gap-3 py-4 sm:flex-row sm:items-center sm:justify-between">
                        <div class="min-w-0">
                            <a href="{{ route('admin.users.show', $user) }}" class="font-semibold text-sky-800 hover:underline">{{ $user->name }}</a>
                            <p class="mt-1 text-sm text-slate-600">{{ $user->telephone }} · {{ $user->code_agent }}</p>
                        </div>
                        <div class="flex flex-wrap items-center gap-2 sm:justify-end">
                            <x-admin.status-badge :user="$user" />
                            @if ($user->abonnement_expire_le)
                                @php($daysRemaining = today()->diffInDays($user->abonnement_expire_le, false))
                                <span class="text-sm text-slate-600">
                                    @if ($daysRemaining < 0)
                                        Expiré depuis {{ abs($daysRemaining) }} j
                                    @else
                                        {{ $daysRemaining }} j restants
                                    @endif
                                </span>
                            @else
                                <span class="text-sm text-slate-600">Aucun abonnement activé</span>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>
@endsection
