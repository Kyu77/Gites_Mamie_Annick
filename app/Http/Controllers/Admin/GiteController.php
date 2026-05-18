<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gite;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class GiteController extends Controller
{
    /**
     * Display a listing of gites.
     */
    public function index(): View
    {
        $gites = Gite::paginate(10);

        return view('admin.gites.index', compact('gites'));
    }

    /**
     * Show the form for editing the specified gite.
     */
    public function edit(Gite $gite): View
    {
        return view('admin.gites.edit', compact('gite'));
    }

    /**
     * Update the specified gite in storage.
     */
public function update(Request $request, Gite $gite): RedirectResponse
{
    $files = $request->file('photos');

    $uploadedPaths = \App\Support\GitePhotoUploader::store($files);

    $existing = $gite->photos ?? [];

    $gite->update([
        'photos' => array_merge($existing, $uploadedPaths),
    ]);

    return redirect()->route('admin.gites.index')
        ->with('success', 'Gîte mis à jour avec succès.');
}
     
    /**
     * Show the form for creating a new gite.
     */
    public function create(): View
    {
        return view('admin.gites.create');
    }

    /**
     * Store a newly created gite in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:gites,slug',
            'description' => 'required|string',
            'prix_nuit' => 'required|numeric|min:0',
            'capacite' => 'required|integer|min:1',
            'lien_abritel' => 'nullable|url',

            // Upload images
            'photos' => 'nullable',
            'photos.*' => 'image|mimes:jpeg,jpg,png,webp,gif|max:5120',

            'is_active' => 'boolean',
        ]);

        $files = $request->file('photos', []);

$uploadedPaths = [];

if (!empty($files)) {
    $uploadedPaths = \App\Support\GitePhotoUploader::store($files);
}

        $validated['photos'] = array_values($uploadedPaths);

        Gite::create($validated);


        return redirect()->route('admin.gites.index')
            ->with('success', 'Gîte créé avec succès.');
    }

    /**
     * Remove the specified gite from storage.
     */
    public function destroy(Gite $gite): RedirectResponse
    {
        $gite->delete();

        return redirect()->route('admin.gites.index')
            ->with('success', 'Gîte supprimé avec succès.');
    }

    /**
     * Display the specified gite.
     */
    public function show(Gite $gite): View
    {
        return view('admin.gites.show', compact('gite'));
    }
}
