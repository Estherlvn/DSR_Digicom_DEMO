<?php

use App\Models\User;

/**
 * Mode démo : connexion en un clic et site en lecture seule.
 */
beforeEach(function () {
    config(['demo.enabled' => true]);
});

test('the sales rep button logs in as the demo admin', function () {
    User::factory()->create(['email' => 'admin@digicom.test', 'role' => 'admin']);

    $this->post(route('demo.login.admin'))
        ->assertRedirect(route('dashboard'));

    $this->assertAuthenticated();
});

test('the client chooser lists every client', function () {
    User::factory()->create(['role' => 'client', 'name' => 'Banque Pennarvor']);
    User::factory()->create(['role' => 'client', 'name' => 'Lizenn Logistique']);
    User::factory()->create(['role' => 'admin', 'name' => 'Admin Démo']);

    $this->get(route('demo.clients'))
        ->assertOk()
        ->assertSee('Banque Pennarvor')
        ->assertSee('Lizenn Logistique')
        ->assertDontSee('Admin Démo');
});

test('a visitor can log in as the chosen client', function () {
    $client = User::factory()->create(['role' => 'client']);

    $this->post(route('demo.login.client', $client))
        ->assertRedirect(route('client.proposals.index'));

    $this->assertAuthenticatedAs($client);
});

test('the client login cannot be used to log in as an admin', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    $this->post(route('demo.login.client', $admin))->assertNotFound();

    $this->assertGuest();
});

test('demo pages are unavailable when demo mode is off', function () {
    config(['demo.enabled' => false]);

    $this->post(route('demo.login.admin'))->assertNotFound();
    $this->get(route('demo.clients'))->assertNotFound();
});

test('changes are blocked in demo mode', function () {
    $admin = User::factory()->create(['role' => 'admin', 'name' => 'Nom initial']);

    $this->actingAs($admin)
        ->from(route('profile.edit'))
        ->patch(route('profile.update'), ['name' => 'Piraté', 'email' => $admin->email])
        ->assertRedirect(route('profile.edit'))
        ->assertSessionHas('demo_blocked');

    expect($admin->fresh()->name)->toBe('Nom initial');
});

test('the demo banner is shown on the login page', function () {
    $this->get('/login')
        ->assertOk()
        ->assertSee('Mode démo')
        ->assertSee('Je suis commercial');
});

test('answering a proposal in demo mode is simulated, not saved', function () {
    $client = User::factory()->create(['role' => 'client']);
    $proposal = proposalFor($client); // helper défini dans ProposalAccessTest.php

    $this->actingAs($client)
        ->post(route('client.proposals.appointment', $proposal), ['appointment' => now()->addDays(2)->format('Y-m-d H:i')])
        ->assertRedirect(route('client.proposals.show', $proposal))
        ->assertSessionHas('demo_simulated');

    // Rien n'a changé en base...
    expect($proposal->fresh()->proposalStatus)->toBe('en attente');

    // ...mais le visiteur voit sa réponse
    $this->get(route('client.proposals.show', $proposal))
        ->assertOk()
        ->assertSee('accepté');

    // et ne peut pas répondre une deuxième fois
    $this->post(route('client.feedbacks.store', $proposal), ['feedbackChoice' => 'trop_cher'])
        ->assertRedirect(route('client.proposals.show', $proposal))
        ->assertSessionHas('info');
});

test('a simulated refusal is not saved either', function () {
    $client = User::factory()->create(['role' => 'client']);
    $proposal = proposalFor($client);

    $this->actingAs($client)
        ->post(route('client.feedbacks.store', $proposal), ['feedbackChoice' => 'trop_cher', 'comment' => 'texte libre'])
        ->assertRedirect(route('client.proposals.show', $proposal));

    expect($proposal->fresh()->proposalStatus)->toBe('en attente');
    expect(\App\Models\Feedback::count())->toBe(0);
});

/**
 * Garde-fou global : en mode démo, AUCUNE route d'écriture ne modifie la base.
 * On appelle chaque route POST/PUT/PATCH/DELETE de l'application, connecté en
 * commercial puis en client, et on vérifie que les tables métier n'ont pas bougé.
 */
test('no route can write to the database in demo mode', function () {
    $this->seed(); // données de démo complètes

    $tables = ['users', 'projects', 'candidates', 'proposals', 'feedbacks', 'reclames', 'proposal_visits'];
    $snapshot = fn () => collect($tables)->mapWithKeys(fn ($t) => [
        $t => \Illuminate\Support\Facades\DB::table($t)->get()->map(fn ($row) => (array) $row)->toArray(),
    ])->toArray();

    $before = $snapshot();

    $admin = User::where('role', 'admin')->first();
    $client = User::where('email', 'client@digicom.test')->first();
    $proposal = \App\Models\Proposal::where('reviewed_by', $client->id)->where('proposalStatus', 'en attente')->first();

    // Valeurs plausibles pour chaque paramètre de route
    $params = [
        'project' => $proposal->project_id, 'client' => $client->id, 'candidate' => $proposal->candidate_id,
        'proposal' => $proposal->id, 'reclame' => 1, 'token' => config('demo.public_token'),
        'id' => $client->id, 'hash' => 'x', 'role' => 'admin',
    ];
    $payload = [
        'name' => 'Piraté', 'email' => 'pirate@test.fr', 'projectName' => 'Piraté', 'projectDate' => '2030-01-01',
        'projectDescription' => 'x', 'projectStatus' => 1, 'assigned_to' => $client->id, 'profileName' => 'Piraté',
        'profileLocation' => 'x', 'expertise' => 'x', 'skill' => 'x', 'project_id' => $proposal->project_id,
        'candidate_id' => $proposal->candidate_id, 'proposalDate' => '2030-01-01', 'need' => 'x', 'url' => 'https://pirate.test',
        'password' => 'password', 'password_confirmation' => 'password', 'current_password' => 'password',
        'appointment' => now()->addDays(3)->format('Y-m-d\TH:i'), 'feedbackChoice' => 'trop_cher', 'comment' => 'Piraté',
        'visit_email' => 'pirate@test.fr',
    ];

    $routes = collect(\Illuminate\Support\Facades\Route::getRoutes()->getRoutes())
        ->filter(fn ($r) => array_intersect($r->methods(), ['POST', 'PUT', 'PATCH', 'DELETE']))
        ->reject(fn ($r) => str_starts_with($r->uri(), 'livewire') || str_starts_with($r->uri(), '_'));

    expect($routes)->not->toBeEmpty();

    foreach ([$admin, $client, null] as $user) {
        foreach ($routes as $route) {
            $uri = preg_replace_callback('/\{(\w+)\??\}/', fn ($m) => $params[$m[1]] ?? 1, $route->uri());
            $method = collect($route->methods())->first(fn ($m) => $m !== 'HEAD');

            $request = $user ? $this->actingAs($user) : $this;
            $request->withSession(['proposal_email_validated_' . config('demo.public_token') => true])
                ->call($method, '/' . ltrim($uri, '/'), $payload);

            auth()->logout();
        }
    }

    expect($snapshot())->toEqual($before);
});
