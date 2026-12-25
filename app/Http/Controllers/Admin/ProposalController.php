<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Models\Project;
use App\Models\Proposal;
use App\Models\Candidate;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProposalFormRequest;


class ProposalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Proposal::query()->with(['candidate', 'project', 'reviewedBy']);
    
        // Si un filtre est appliqué
        if ($request->filled('status')) {
            $query->where('proposalStatus', $request->status);
        }
    
        // Permet de paginer ET d'ajouter automatiquement tous les paramètres GET actuels (comme status=accepté)
        $proposals = $query->paginate(9)->appends(request()->query());
    
        return view('admin.proposals.index', [
            'proposals' => $proposals,
        ]);
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Création d'une proposition avec la date du jour par défaut
        $proposal = new Proposal(['proposalDate' => now()->format('Y-m-d'),]);

        // Liste des admins et des clients
        $admins = User::where('role', 'admin')->orderBy('name')->get();
        $clients = User::where('role', 'client')->orderBy('name')->get();

        // Tous les candidats disponibles
        $candidates = Candidate::orderBy('profileName')->get();

        // Retourne la vue avec toutes les données nécessaires
        return view('admin.proposals.form', [
            'proposal' => $proposal,
            'admins' => $admins,
            'clients' => $clients,
            'candidates' => $candidates,
            'project' => null, // Important pour éviter les erreurs dans la vue proposals/index, cause: bouton/lien retour
        ]);

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ProposalFormRequest $request)
    {
        // Validation des données du formulaire via le FormRequest
        $validated = $request->validated();

        // Génère un token aléatoire + Hache le token en base de données
        $publicToken = Str::random(40);
        $validated['proposalToken'] = hash('sha256', $publicToken);
    
        // Récupère l'ID de l'admin actuellement connecté via `submitted_by`
        $validated['submitted_by'] = auth()->user()->id;
    
        // Définit le statut par défaut de la proposition comme "en attente"
        $validated['proposalStatus'] = 'en attente';
    
        // Déduit le client examinateur à partir du projet sélectionné
        $validated['reviewed_by'] = Project::find($validated['project_id'])?->assigned_to;
    
        // Création de la proposition en base de données et récupération de l'instance
        $proposal = Proposal::create($validated);
    
        // Redirige vers la page de détail de la proposition nouvellement créée
        // Stocke un lien d'accès public sécurisé dans la session (via token)
        return redirect()->route('admin.proposals.show', $proposal)
        ->with('success', 'Proposition créée avec succès. Veuillez enregistrer le lien de la proposition.')
        ->with('access_link', route('client.proposals.public', $publicToken));
    }
    
    /**
     * Display the specified resource.
     */
    public function show(Proposal $proposal)
    {
        return view('admin.proposals.show', [
            'proposal' => $proposal,
            'accessLink' => session('access_link'), // affiché uniquement après création
        ]);
    }
    

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Proposal $proposal)
    {
        $projects = Project::orderBy('projectName')->get();
        $admins = User::where('role', 'admin')->orderBy('name')->get();
        $clients = User::where('role', 'client')->orderBy('name')->get();
        $candidates = Candidate::orderBy('profileName')->get();

        return view('admin.proposals.form', [
            'proposal' => $proposal,
            'project' => $proposal->project, // projet affiché en lecture seule (la vue attend $project)
            'projects' => $projects,
            'admins' => $admins,
            'clients' => $clients,
            'candidates' => $candidates,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ProposalFormRequest $request, Proposal $proposal)
    {
        $proposal->update($request->validated());
    
        return redirect()->route('admin.proposals.index')->with('success', 'Proposition mise à jour avec succès.');
    }
    
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Proposal $proposal)
    {
        $proposal->delete();

        return redirect()->route('admin.proposals.index')->with('success', 'Proposition supprimée avec succès.');
    }

    // Créer et soumettre une Proposition depuis un Projet
    public function createFromProject(Project $project)
    {
        $proposal = new Proposal([
            'proposalDate' => now()->format('Y-m-d'),
            'project_id' => $project->id,
        ]);
    
        $clients = User::where('role', 'client')->get();
        $candidates = Candidate::orderBy('profileName')->get();
    
        return view('admin.proposals.form', [
            'proposal' => $proposal,
            'project' => $project,
            'clients' => $clients,
            'candidates' => $candidates,
        ]);
    }

    // Afficher les rendez-vous programmés dans le dashboard admin
    // public function appointments()
    // {
    //     $appointments = Proposal::with(['project', 'reviewedBy'])
    //         ->whereNotNull('appointment') 
    //         ->where('proposalStatus', 'accepté')
    //         ->orderBy('appointment', 'asc')
    //         ->get();

    //     return view('admin.proposals.appointments', compact('appointments'));
    // }

}
