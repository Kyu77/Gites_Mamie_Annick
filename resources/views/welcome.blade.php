@extends('layouts.app')

@section('title', 'Nos gîtes')

@section('content')
    {{-- Page style "site gîte" (accueil voyageurs) --}}
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>
    <div class="bg-gradient-to-b from-amber-50/70 via-white to-white">
            {{-- Hero voyageur --}}
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12 pb-8">
                <div class="absolute inset-0 opacity-70 pointer-events-none" style="background-image: radial-gradient(circle at 20% 20%, rgba(245,158,11,0.25), transparent 40%), radial-gradient(circle at 80% 30%, rgba(244,63,94,0.18), transparent 40%), radial-gradient(circle at 50% 90%, rgba(59,130,246,0.12), transparent 35%);">
            </div>

            <div class="relative p-6 md:p-10">
                <div class="flex flex-col lg:flex-row gap-8 lg:items-center lg:justify-between">
                    <div class="max-w-2xl">
                        <h1 class="text-3xl md:text-4xl font-bold text-gray-900 dark:text-white leading-tight">
                            Bienvenue chez nous
                        </h1>
                        <p class="mt-4 text-gray-700 dark:text-gray-300">
                            Découvrez nos gîtes, pensés pour des séjours chaleureux et confortables.
                            Faites votre choix, et profitez d’un moment au calme.
                        </p>
                    </div>

                    <div class="w-full lg:w-[340px]">
                            <div class="bg-white/70 dark:bg-[#161615]/70 backdrop-blur rounded-xl border border-gray-100 dark:border-gray-800 p-4">
                                <div class="flex items-center justify-between gap-4">
                                    <div>
                                        <p class="text-sm text-gray-500 dark:text-gray-400">Gîtes actifs</p>
                                        <p class="text-2xl font-semibold text-gray-900 dark:text-white">{{ $gites->count() }}</p>
                                    </div>
                                    <div class="w-12 h-12 rounded-xl bg-amber-500/15 dark:bg-amber-500/20 flex items-center justify-center">
                                        <svg class="w-6 h-6 text-amber-700 dark:text-amber-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 11l9-8 9 8v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V11z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 22V12h6v10" />
                                        </svg>
                                    </div>
                                </div>

                            @if(!empty($isAdmin) && $isAdmin)
                                <div class="mt-4">
                                    <a href="{{ url('/admin/gites') }}" class="inline-flex items-center justify-center w-full px-4 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold transition">
                                        Gérer les gîtes (admin)
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Emplacements pour belles photos --}}
        <div class="mt-10">
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white">Quelques ambiances</h2>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">Ajoutez vos plus belles photos ici (placeholders).</p>

            <div class="mt-5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach([1,2,3,4,5,6] as $i)
                    <div class="h-44 rounded-2xl overflow-hidden border border-gray-100 dark:border-gray-800 bg-gray-50 dark:bg-gray-900/40 relative">
                        <div class="absolute inset-0 bg-gradient-to-br from-rose-100 via-amber-50 to-indigo-50 dark:from-rose-900/20 dark:via-amber-900/10 dark:to-indigo-900/20"></div>
                        <div class="absolute inset-0 flex items-center justify-center">
                            <div class="text-center">
                                <div class="text-xs font-semibold tracking-wide text-gray-900/70 dark:text-gray-200/70">Photo {{ $i }}</div>
                                <div class="mt-1 text-sm text-gray-600 dark:text-gray-300">(remplacer par une image)</div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Cartes gîtes (lecture seule) --}}
        <div class="mt-10">
            <div class="flex items-end justify-between gap-4">
                <div>
                    <h2 class="text-xl font-semibold text-gray-900 dark:text-white">Nos gîtes</h2>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">Cliquez sur “Détails” pour voir la fiche.</p>
                </div>
            </div>

            @if($gites->count() > 0)
                <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($gites as $gite)
                        @php
                            $photos = is_array($gite->photos) ? $gite->photos : [];
                            $firstPhoto = $photos[0] ?? null;
                            $photoUrl = null;
                            if (is_string($firstPhoto)) {
                                if (str_starts_with($firstPhoto, 'http://') || str_starts_with($firstPhoto, 'https://')) {
                                    $photoUrl = $firstPhoto;
                                } else {
                                    $photoUrl = ltrim($firstPhoto, '/');
                                }
                            }
                        @endphp

                        <div class="group bg-white dark:bg-[#161615] border border-gray-100 dark:border-gray-800 rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition-shadow">
                            <div class="h-48 bg-gradient-to-r from-rose-100 via-amber-50 to-indigo-50 dark:from-rose-950/20 dark:via-amber-950/10 dark:to-indigo-950/20">
                                @if($photoUrl)
                                    <img
                                        src="/{{ $photoUrl }}"
                                        alt="Photo du gîte {{ $gite->nom }}"
                                        class="w-full h-full object-cover"
                                        loading="lazy"
                                    />
                                @else
                                    <div class="w-full h-full flex items-center justify-center">
                                        <div class="text-center">
                                            <div class="w-12 h-12 mx-auto rounded-xl bg-white/70 dark:bg-[#0a0a0a]/60 border border-gray-200 dark:border-gray-700 flex items-center justify-center">
                                                <svg class="w-6 h-6 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4-4 4 4 8-8 2 2" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4h16v16H4z" />
                                                </svg>
                                            </div>
                                            <div class="mt-2 text-sm font-semibold text-gray-600 dark:text-gray-300">Photo à ajouter</div>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <div class="p-5">
                                <h3 class="text-lg font-bold text-gray-900 dark:text-white">
                                    {{ $gite->nom }}
                                </h3>

                                <div class="mt-3 flex flex-wrap gap-2">
                                    <span class="bg-indigo-50 dark:bg-indigo-950/20 text-indigo-700 dark:text-indigo-200 text-xs font-semibold px-2.5 py-1 rounded-full">
                                        {{ number_format((float) $gite->prix_nuit, 0) }}€ / nuit
                                    </span>
                                    <span class="bg-emerald-50 dark:bg-emerald-950/20 text-emerald-700 dark:text-emerald-200 text-xs font-semibold px-2.5 py-1 rounded-full">
                                        {{ $gite->capacite }} pers.
                                    </span>
                                </div>

                                <p class="mt-4 text-sm text-gray-600 dark:text-gray-300 line-clamp-3 leading-relaxed">
                                    {{ $gite->description }}
                                </p>

                                {{-- Statut (lecture seule) --}}
                                <div class="mt-4">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold {{ $gite->is_active ? 'bg-green-50 dark:bg-green-950/20 text-green-800 dark:text-green-200' : 'bg-red-50 dark:bg-red-950/20 text-red-800 dark:text-red-200' }}">
                                        {{ $gite->is_active ? 'Actif' : 'Inactif' }}
                                    </span>
                                </div>

                                <div class="mt-5 flex flex-col gap-2">
                                    <a
                                        href="#"
                                        class="w-full inline-flex items-center justify-center px-4 py-2 rounded-lg bg-gray-100 dark:bg-gray-900/60 text-gray-700 dark:text-gray-200 text-sm font-semibold border border-gray-200 dark:border-gray-700 cursor-not-allowed"
                                        aria-disabled="true"
                                    >
                                        Détails (bientôt)
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="mt-6 rounded-2xl border border-gray-100 dark:border-gray-800 bg-white dark:bg-[#161615] p-10 text-center">
                    <p class="text-gray-700 dark:text-gray-300">Aucun gîte actif pour le moment.</p>
                </div>
            @endif
        </div>

        {{-- Petit pied de page d'ambiance --}}
        <div class="mt-12 text-center">
            <p class="text-sm text-gray-600 dark:text-gray-300">
                Envie de modifier vos gîtes ? <span class="font-semibold text-gray-900 dark:text-white">Seul l’admin</span> peut le faire.
            </p>
        </div>
    </div>
@endsection

