<?php

use App\Models\Candidate;
use App\Models\Project;
use App\Models\Proposal;
use App\Models\User;

/**
 * Un client ne doit voir et traiter que ses propres propositions (ProposalPolicy).
 */
function proposalFor(User $client, string $status = 'en attente'): Proposal
{
    $admin = User::factory()->create(['role' => 'admin']);

    $project = Project::create([
        'projectName' => 'Projet test',
        'projectDate' => now()->toDateString(),
        'projectDescription' => 'Description',
        'projectStatus' => true,
        'created_by' => $admin->id,
        'assigned_to' => $client->id,
    ]);

    $candidate = Candidate::create([
        'profileName' => 'Candidat T.',
        'profileLocation' => 'Rennes',
        'expertise' => 'Développeur',
        'skill' => 'PHP',
    ]);

    return Proposal::create([
        'project_id' => $project->id,
        'candidate_id' => $candidate->id,
        'submitted_by' => $admin->id,
        'reviewed_by' => $client->id,
        'need' => 'Développeur',
        'proposalDate' => now()->toDateString(),
        'proposalStatus' => $status,
        'proposalToken' => hash('sha256', 'token-test'),
    ]);
}

test('a client can see their own proposal', function () {
    $client = User::factory()->create(['role' => 'client']);
    $proposal = proposalFor($client);

    $this->actingAs($client)
        ->get(route('client.proposals.show', $proposal))
        ->assertOk();
});

test('a client cannot see another client proposal', function () {
    $owner = User::factory()->create(['role' => 'client']);
    $intruder = User::factory()->create(['role' => 'client']);
    $proposal = proposalFor($owner);

    $this->actingAs($intruder)
        ->get(route('client.proposals.show', $proposal))
        ->assertForbidden();
});

test('a client cannot answer another client proposal', function () {
    $owner = User::factory()->create(['role' => 'client']);
    $intruder = User::factory()->create(['role' => 'client']);
    $proposal = proposalFor($owner);

    $this->actingAs($intruder)
        ->post(route('client.proposals.appointment', $proposal), ['appointment' => now()->addDays(2)->format('Y-m-d H:i')])
        ->assertForbidden();

    expect($proposal->fresh()->proposalStatus)->toBe('en attente');
});

test('a proposal cannot be answered twice', function () {
    $client = User::factory()->create(['role' => 'client']);
    $proposal = proposalFor($client, 'refusé');

    $this->actingAs($client)
        ->post(route('client.proposals.appointment', $proposal), ['appointment' => now()->addDays(2)->format('Y-m-d H:i')])
        ->assertRedirect(route('client.proposals.show', $proposal))
        ->assertSessionHas('info');

    expect($proposal->fresh()->proposalStatus)->toBe('refusé');
});

test('the admin can open the edit page of a proposal', function () {
    $client = User::factory()->create(['role' => 'client']);
    $proposal = proposalFor($client);
    $admin = User::factory()->create(['role' => 'admin']);

    $this->actingAs($admin)
        ->get(route('admin.proposals.edit', $proposal))
        ->assertOk();
});

test('a client cannot open the sales dashboard', function () {
    $client = User::factory()->create(['role' => 'client']);

    $this->actingAs($client)
        ->get(route('dashboard'))
        ->assertRedirect(route('client.proposals.index'));
});
