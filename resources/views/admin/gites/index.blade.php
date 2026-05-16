@extends('layouts.app')

@section('title', 'Gîtes')

<x-slot name="header">
    <div class="flex justify-between items-center">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Gîtes') }}
        </h2>
        <a href="{{ route('admin.gites.create') }}"
           class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-500 active:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150">
            Ajouter un gîte
        </a>
    </div>
</x-slot>

<div class="py-6">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                @if($gites->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach ($gites as $gite)
                            <div class="bg-white overflow-hidden shadow-md sm:rounded-lg hover:shadow-lg transition-shadow">
                                <div class="p-6">
                                    <!-- Photo placeholder if photos -->
                                    @if($gite->photos && count($gite->photos) > 0)
                                        <div class="mb-4 h-48 bg-gradient-to-r from-blue-400 to-indigo-600 rounded-lg flex items-center justify-center">
                                            <span class="text-white font-semibold text-lg">{{ $gite->photos[0] ?? 'Photo' }}</span>
                                        </div>
                                    @else
                                        <div class="mb-4 h-48 bg-gray-200 rounded-lg flex items-center justify-center">
                                            <svg class="h-12 w-12 text-gray-400 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                        </div>
                                    @endif

                                    <h3 class="text-xl font-bold text-gray-900 mb-2">{{ $gite->nom }}</h3>

                                    <div class="flex flex-wrap gap-2 mb-4">
                                        <span class="bg-indigo-100 text-indigo-800 text-xs font-medium px-2.5 py-0.5 rounded-full">
                                            {{ number_format($gite->prix_nuit, 0) }}€ / nuit
                                        </span>
                                        <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded-full">
                                            {{ $gite->capacite }} pers.
                                        </span>
                                        <span class="px-2.5 py-0.5 inline-flex text-xs leading-5 font-semibold rounded-full {{ $gite->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                            {{ $gite->is_active ? 'Actif' : 'Inactif' }}
                                        </span>
                                    </div>

                                    <p class="text-gray-600 text-sm mb-4 line-clamp-3 leading-relaxed">{{ $gite->description }}</p>

                                    <div class="flex flex-wrap gap-2 pt-4 border-t border-gray-200">
                                        <a href="{{ route('admin.gites.show', $gite) }}" class="w-full bg-indigo-600 hover:bg-red-700 text-white text-xs font-semibold py-2 px-4 rounded-md transition">
                                            Détail
                                        </a>
                                        <a href="{{ route('admin.gites.edit', $gite) }}" class="w-full bg-indigo-600 hover:bg-red-700 text-white text-xs font-semibold py-2 px-4 rounded-md transition">
                                            Modifier
                                        </a>
                                        <form action="{{ route('admin.gites.destroy', $gite) }}" method="POST" class="flex-1" onsubmit="return confirm('Confirmer la suppression de {{ $gite->nom }} ?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white text-xs font-semibold py-2 px-4 rounded-md transition">
                                                Supprimer
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-8 flex justify-center">
                        {{ $gites->links() }}
                    </div>
                @else
                    <div class="text-center py-12">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 0v6m0-6H9m3 3h6m-6 0v6m0-6H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">Aucun gîte</h3>
                        <p class="mt-1 text-sm text-gray-500">Commencez par en ajouter un.</p>
                        <a href="{{ route('admin.gites.create') }}" class="mt-6 bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-md inline-flex items-center font-medium">
                            Ajouter le premier gîte
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

