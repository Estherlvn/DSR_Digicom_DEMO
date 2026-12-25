<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Models\Project;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProjectFormRequest;


class ProjectController extends Controller
{

    /**
     * Display a listing of the resource.
     */
    public function index()
        {
            return view('admin.projects.index', [
                'projects' => Project::with('client')->orderBy('updated_at', 'desc')->paginate(9)
            ]);
        }


    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
        {
            $project = new Project();
        
            // Si un client_id est passé, on le transmet à la vue
            $assignedClientId = $request->query('client_id');
        
            $clients = User::where('role', 'client')->get();
        
            return view('admin.projects.form', [
                'project' => $project,
                'clients' => $clients,
                'assignedClientId' => $assignedClientId
            ]);
        }


    /**
     * Store a newly created resource in storage.
     */
    public function store(ProjectFormRequest $request)
        {
            $validated = $request->validated();

            // Ajout de l'admin connecté comme créateur du projet
            $validated['created_by'] = auth()->user()->id;

            $project = Project::create($validated);

            // Si un client était sélectionné, rediriger vers sa page
            if (isset($validated['assigned_to'])) {
                return redirect()
                    ->route('admin.clients.show', $validated['assigned_to'])
                    ->with('success', 'Projet créé avec succès et assigné au client.');
            }

            // Sinon, redirection classique vers la liste des projets
            return redirect()
                ->route('admin.projects.index')
                ->with('success', 'Projet créé avec succès.');
        }
    

    /**
     * Display the specified resource.
     */
    public function show(Project $project)
        {
            $project->load(['proposals.candidate']); // On charge aussi le candidat pour l’affichage

            return view('admin.projects.show', [
                'project' => $project,
            ]);
        }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Project $project)
        {
            $clients = User::where('role', 'client')->get();
        
            return view('admin.projects.form', [
                'project' => $project,
                'clients' => $clients,
            ]);
        }
    
    /**
     * Update the specified resource in storage.
     */
    public function update(ProjectFormRequest $request, Project $project)
        {
            $project->update($request->validated());
            return redirect()->route('admin.projects.index')->with('success', 'Projet modifié avec succès');
        }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project)
        {
            $project->delete();
            return redirect()->route('admin.projects.index')->with('success', 'Projet supprimé avec succès');
            
        }


    public function projectsByClient(User $client)
        {
            $projects = $client->projectsAssigned()->with('client')->get();

            return response()->json($projects);
        }

}
