<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-200 mb-4">
                        Bienvenue dans le panneau d'administration
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
<a href="/admin/gites" class="bg-indigo-600 hover:bg-indigo-700 text-white p-6 rounded-lg shadow text-center transition">
                            <h4 class="text-xl font-bold mb-2">Gîtes</h4>
                            <p class="text-indigo-100">Gérer vos gîtes (ajouter, modifier, supprimer)</p>
                        </a>
                        <a href="{{ route('profile.edit') }}" class="bg-gray-600 hover:bg-gray-700 text-white p-6 rounded-lg shadow text-center transition">
                            <h4 class="text-xl font-bold mb-2">Profil</h4>
                            <p class="text-gray-100">Modifier votre profil</p>
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
