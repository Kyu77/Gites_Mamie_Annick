@extends('layouts.app')

@section('title', 'Modifier ' . $gite->nom)

<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('Modifier le gîte') }} - {{ $gite->nom }}
    </h2>
</x-slot>

<div class="py-12">
    <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <form method="POST" action="{{ route('admin.gites.update', $gite) }}">
                    @csrf
                    @method('PUT')

                    <!-- Nom -->
                    <div>
                        <x-input-label for="nom" :value="'Nom'" />
                        <x-text-input id="nom" class="block mt-1 w-full" type="text" name="nom" value="{{ $gite->nom }}" required autofocus autocomplete="nom" />
                        <x-input-error :messages="$errors->get('nom')" class="mt-2" />
                    </div>

                    <!-- Slug -->
                    <div class="mt-4">
                        <x-input-label for="slug" :value="'Slug'" />
                        <x-text-input id="slug" class="block mt-1 w-full" type="text" name="slug" value="{{ $gite->slug }}" required />
                        <x-input-error :messages="$errors->get('slug')" class="mt-2" />
                    </div>

                    <!-- Description -->
                    <div class="mt-4">
                        <x-input-label for="description" :value="'Description'" />
                        <textarea id="description" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500" name="description" rows="5" required>{{ $gite->description }}</textarea>
                        <x-input-error :messages="$errors->get('description')" class="mt-2" />
                    </div>

                    <!-- Prix nuit -->
                    <div class="mt-4">
                        <x-input-label for="prix_nuit" :value="'Prix par nuit (€)'" />
                        <x-text-input id="prix_nuit" class="block mt-1 w-full" type="number" step="0.01" name="prix_nuit" value="{{ $gite->prix_nuit }}" required />
                        <x-input-error :messages="$errors->get('prix_nuit')" class="mt-2" />
                    </div>

                    <!-- Capacite -->
                    <div class="mt-4">
                        <x-input-label for="capacite" :value="'Capacité (pers.)'" />
                        <x-text-input id="capacite" class="block mt-1 w-full" type="number" name="capacite" value="{{ $gite->capacite }}" required />
                        <x-input-error :messages="$errors->get('capacite')" class="mt-2" />
                    </div>

                    <!-- Lien Abritel -->
                    <div class="mt-4">
                        <x-input-label for="lien_abritel" :value="'Lien Abritel'" />
                        <x-text-input id="lien_abritel" class="block mt-1 w-full" type="url" name="lien_abritel" value="{{ $gite->lien_abritel }}" />
                        <x-input-error :messages="$errors->get('lien_abritel')" class="mt-2" />
                    </div>

                    <!-- Photos -->
                    <div class="mt-4">
                        <x-input-label for="photos" :value="'Photos (JSON array)'" />
                        <textarea id="photos" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500" name="photos" rows="3">{{ old('photos', json_encode($gite->photos ?? [])) }}</textarea>
                        <p class="mt-1 text-sm text-gray-500">Format JSON: ["image1.jpg", "image2.jpg"]</p>
                        <x-input-error :messages="$errors->get('photos')" class="mt-2" />
                    </div>

                    <!-- Is active -->
                    <div class="mt-4">
                        <x-input-label for="is_active" :value="'Actif'" />
                        <input type="checkbox" id="is_active" name="is_active" value="1" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" {{ old('is_active', $gite->is_active) ? 'checked' : '' }}>
                        <x-input-error :messages="$errors->get('is_active')" class="mt-2" />
                    </div>

                    <div class="flex items-center gap-4 mt-8">
                        <x-primary-button>{{ __('Mettre à jour') }}</x-primary-button>
                        <a href="{{ route('admin.gites.index') }}" class="text-gray-600 hover:text-gray-900">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

