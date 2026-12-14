@props(['user'])

@php
    $status = $user->abonnement_statut;
    $classes = match ($status) {
        'Actif' => 'bg-emerald-100 text-emerald-800',
        'Expire bientôt' => 'bg-amber-100 text-amber-800',
        'Expiré' => 'bg-red-100 text-red-800',
        default => 'bg-slate-100 text-slate-700',
    };
@endphp

<span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $classes }}">
    {{ $status }}
</span>

@if ($user->est_suspendu)
    <span class="mt-1 inline-flex rounded-full bg-red-100 px-2.5 py-1 text-xs font-semibold text-red-800">
        Suspendu
    </span>
@endif
