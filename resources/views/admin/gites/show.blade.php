@extends('layouts.app')

@section('title', 'Gîte - ' . $gite->nom)

<x-slot name="header">
    <div class="flex justify-between items-center">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Gîte : {{ $gite->nom }}
            </h2>
            <p class="text-sm text-gray-600 mt-1">{{ $gite->slug }}</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('admin.gites.edit', $gite) }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500 active:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                Modifier
            </a>
            <a href="{{ route('admin.gites.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-500 active:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150">
                Retour à la liste
            </a>
        </div>
    </div>
</x-slot>

<div class="py-6">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">
            <div class="p-8">
                <!-- Photos -->
                @if($gite->photos && count($gite->photos) > 0)
                    <div class="mb-8">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Photos</h3>
                        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                            @foreach($gite->photos as $photo)
                                <div class="bg-gray-100 rounded-lg p-4 text-center min-h-[150px] flex items-center justify-center">
                                    <span class="text-sm text-gray-500 truncate">{{ $photo }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Description -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                    <div>
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Description</h3>
                        <p class="text-gray-700 leading-relaxed">{{ $gite->description }}</p>
                    </div>
                    <div>
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Détails</h3>
                        <dl class="space-y-4">
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Prix par nuit</dt>
                                <dd class="mt-1 text-sm text-gray-900 font-semibold">{{ number_format($gite->prix_nuit, 2) }} €</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Capacité</dt>
                                <dd class="mt-1 text-sm text-gray-900 font-semibold">{{ $gite->capacite }} personnes</dd>
                            </div>
                            @if($gite->lien_abritel)
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Lien Abritel</dt>
                                <dd class="mt-1">
                                    <a href="{{ $gite->lien_abritel }}" target="_blank" class="text-indigo-600 hover:text-indigo-500 text-sm font-medium underline">{{ $gite->lien_abritel }}</a>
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

                <!-- Slug -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Slug</label>
                    <code class="bg-gray-100 px-3 py-1 rounded text-sm font-mono">{{ $gite->slug }}</code>
                </div>
            </div>
        </div>
    </div>
</div>

