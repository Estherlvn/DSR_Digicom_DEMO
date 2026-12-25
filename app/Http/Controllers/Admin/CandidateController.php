<?php

namespace App\Http\Controllers\Admin;

use App\Models\Candidate;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\Admin\CandidateFormRequest;


class CandidateController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
    $candidates = Candidate::latest()->paginate(12);

    return view('admin.candidates.index', compact('candidates'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
    $candidate = new Candidate();

    return view('admin.candidates.form', compact('candidate'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CandidateFormRequest $request)
    {
    $validated = $request->validated();

    // Gestion du fichier PDF (CV)
    if ($request->hasFile('resume')) {
        $validated['resume'] = $request->file('resume')->store('cvs', 'public');
    }

    // Checkbox non cochée = pas envoyée => on s’assure qu’elle existe
    $validated['is_available'] = $request->has('is_available');

    Candidate::create($validated);

    return redirect()->route('admin.candidates.index')->with('success', 'Candidat ajouté avec succès.');
    }  



    /**
     * Display the specified resource.
     */
    public function show(Candidate $candidate)
    {
    return view('admin.candidates.show', compact('candidate'));
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Candidate $candidate)
    {
        return view('admin.candidates.form', compact('candidate'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CandidateFormRequest $request, Candidate $candidate)
    {
    $validated = $request->validated();

    // CV : si un nouveau fichier est uploadé, on le remplace
    if ($request->hasFile('resume')) {
        // Supprime l’ancien fichier s’il existe
        if ($candidate->resume) {
            Storage::disk('public')->delete($candidate->resume);
        }

        // Enregistre le nouveau
        $validated['resume'] = $request->file('resume')->store('cvs', 'public');
    }

    $validated['is_available'] = $request->has('is_available');

    $candidate->update($validated);

    return redirect()->route('admin.candidates.index')->with('success', 'Candidat modifié avec succès.');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Candidate $candidate)
    {
    // Supprimer le fichier CV s'il existe
    if ($candidate->resume) {
        \Storage::disk('public')->delete($candidate->resume);
    }

    $candidate->delete();

    return redirect()->route('admin.candidates.index')->with('success', 'Candidat supprimé avec succès.');
    }  

}
