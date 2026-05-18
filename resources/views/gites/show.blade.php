@extends('layouts.app')

@section('title', 'Gîte - ' . $gite->nom)

<x-slot name="header">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">

            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Gîte : {{ $gite->nom }}
                </h2>
                <p class="text-sm text-gray-600 mt-1">{{ $gite->slug }}</p>
            </div>

            <div class="flex gap-2">
                <a href="/" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-500 active:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    Retour
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">
                <div class="p-8">
                    {{-- Photos (si existantes) --}}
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

                    @if($photoUrl)
                        <div class="mb-8 h-72 rounded-xl overflow-hidden bg-gray-100">
                            <img src="/{{ $photoUrl }}" alt="Photo du gîte {{ $gite->nom }}" class="w-full h-full object-cover" loading="lazy" />
                        </div>
                    @endif

                    {{-- Photos supplémentaires --}}
                    @if(count($photos) > 0)
                        <div class="mb-8">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Photos</h3>
                            <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                                @foreach($photos as $photo)
                                    @php
                                        $thumbUrl = null;
                                        if (is_string($photo)) {
                                            if (str_starts_with($photo, 'http://') || str_starts_with($photo, 'https://')) {
                                                $thumbUrl = $photo;
                                            } else {
                                                $thumbUrl = ltrim($photo, '/');
                                            }
                                        }
                                    @endphp
                                    @if($thumbUrl)
                                        <div class="bg-gray-100 rounded-lg overflow-hidden min-h-[120px] flex items-center justify-center">
                                            <img src="/{{ $thumbUrl }}" alt="Photo du gîte" class="w-full h-full object-cover" loading="lazy" />
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div>
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Description</h3>
                            <p class="text-gray-700 leading-relaxed">{{ $gite->description }}</p>
                        </div>

                        <div>
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Détails</h3>

                            <dl class="space-y-4">
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Prix par nuit</dt>
                                    <dd class="mt-1 text-sm text-gray-900 font-semibold">{{ number_format($gite->prix_nuit, 0) }}€</dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Capacité</dt>
                                    <dd class="mt-1 text-sm text-gray-900 font-semibold">{{ $gite->capacite }} personnes</dd>
                                </div>

                                @if($gite->lien_abritel)
                                    <div>
                                        <dt class="text-sm font-medium text-gray-500">Lien Abritel</dt>
                                        <dd class="mt-1">
                                            <a href="{{ $gite->lien_abritel }}" target="_blank" rel="noopener" class="text-indigo-600 hover:text-indigo-500 text-sm font-medium underline">
                                                Voir l’annonce
                                            </a>
                                        </dd>
                                    </div>
                                @endif

                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Statut</dt>
                                    <dd class="mt-1">
                                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full {{ $gite->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                            {{ $gite->is_active ? 'Actif' : 'Inactif' }}
                                        </span>
                                    </dd>
                                </div>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>


