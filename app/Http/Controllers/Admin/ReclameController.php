<?php

namespace App\Http\Controllers\Admin;

use App\Models\Reclame;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class ReclameController extends Controller
{
    /**
     * Affiche toutes les réclames (index)
     */
    public function index()
    {
        $reclames = Reclame::latest()->paginate(12);

        return view('admin.reclames.index', compact('reclames'));
    }

    /**
     * Affiche le formulaire de création
     */
    public function create()
    {
        $reclame = new Reclame();

        return view('admin.reclames.form', compact('reclame'));
    }

    /**
     * Enregistre une nouvelle réclame
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'url' => 'required|url|max:255',
            'tag' => 'nullable|string|max:255',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('reclames', 'public');
        }

        Reclame::create($validated);

        return redirect()->route('admin.reclames.index')->with('success', 'Réclame créée avec succès.');
    }

    /**
     * Affiche une fiche complète
     */
    public function show(Reclame $reclame)
    {
        return view('admin.reclames.show', compact('reclame'));
    }

    /**
     * Affiche le formulaire d’édition
     */
    public function edit(Reclame $reclame)
    {
        return view('admin.reclames.form', compact('reclame'));
    }

    /**
     * Met à jour la réclame
     */
    public function update(Request $request, Reclame $reclame)
    {
        $validated = $request->validate([
            'url' => 'required|url|max:255',
            'tag' => 'nullable|string|max:255',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            // Supprime l’ancienne image
            if ($reclame->image) {
                Storage::disk('public')->delete($reclame->image);
            }
            // Stocke la nouvelle image
            $validated['image'] = $request->file('image')->store('reclames', 'public');
        }

        $reclame->update($validated);

        return redirect()->route('admin.reclames.index')->with('success', 'Réclame mise à jour.');
    }

    /**
     * Supprime une réclame
     */
    public function destroy(Reclame $reclame)
    {
        if ($reclame->image) {
            Storage::disk('public')->delete($reclame->image);
        }

        $reclame->delete();

        return redirect()->route('admin.reclames.index')->with('success', 'Réclame supprimée avec succès.');
    }
}
