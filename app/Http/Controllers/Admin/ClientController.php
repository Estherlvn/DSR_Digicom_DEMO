<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;

use App\Models\Proposal;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\Admin\ClientFormRequest;

class ClientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $clients = User::where('role', 'client')->get();

        return view('admin.clients.index', [
            'clients' => $clients,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $client = new User(); // ici, on va devoir créer un nouveau User avec le role 'client'

        return view('admin.clients.form', compact('client'));
    }
    

    /**
     * Store a newly created resource in storage.
     */
    public function store(ClientFormRequest $request)
    {
        $validated = $request->validated();

        $validated['role'] = 'client';
        $validated['password'] = bcrypt($validated['password']);

        // Gestion du champ 'banner'
        if ($request->hasFile('banner')) {
            $validated['banner'] = $request->file('banner')->store('banners', 'public');
        } else {
            $validated['banner'] = 'banners/default.png'; // image par défaut
        }

        User::create($validated);

        return redirect()->route('admin.clients.index')->with('success', 'Nouveau Client créé avec succès.');
    }

    

    /**
     * Display the specified resource.
     */
    public function show(User $client)
    {
        $client->load([
            'projectsAssigned',
            'proposalsReviewed.project',
            'proposalsReviewed.submittedBy',
            'proposalsReviewed.reviewedBy',
            'proposalsReviewed.candidate',
        ]);

        $proposals = Proposal::where('reviewed_by', $client->id)
        ->orderByDesc('proposalDate')
        ->get();
    
        return view('admin.clients.show', [
            'client' => $client,
            'proposals' => $client->proposalsReviewed, // Pour passer les propositions à la vue
            'proposals' => $proposals
        ]);
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $client)
    {
        return view('admin.clients.form', compact('client'));
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(ClientFormRequest $request, User $client)
    {
        $validated = $request->validated();
    
        // Gestion du champ 'banner'
        if ($request->hasFile('banner')) {
            // Supprimer l’ancienne bannière (sauf si c’est l’image par défaut)
            if ($client->banner && $client->banner !== 'banners/default.png') {
                Storage::disk('public')->delete($client->banner);
            }
    
            // Stocker la nouvelle bannière
            $validated['banner'] = $request->file('banner')->store('banners', 'public');
        }
    
        // Si aucun fichier n’est uploadé, on garde la bannière actuelle
        $client->update($validated);
    
        return redirect()->route('admin.clients.index')->with('success', 'Client modifié avec succès');
    }
    

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $client)
    {
        // Supprimer la bannière sauf si c’est l’image par défaut
        if ($client->banner && $client->banner !== 'banners/default.png') {
            Storage::disk('public')->delete($client->banner);
        }
    
        $client->delete();
    
        return redirect()->route('admin.clients.index')->with('success', 'Le Client a bien été supprimé.');
    }
    

}



