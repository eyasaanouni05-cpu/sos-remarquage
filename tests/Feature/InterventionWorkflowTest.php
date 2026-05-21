<?php

use App\Models\Intervention;
use App\Models\TowingProfile;
use App\Models\User;

it('creates an unverified towing profile when a towing user registers', function () {
    $response = $this->post('/register', [
        'name' => 'Remorqueur Test',
        'email' => 'towing@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
        'role' => 'towing',
    ]);

    $response->assertRedirect(route('dashboard', absolute: false));
    $this->assertAuthenticated();

    $user = User::where('email', 'towing@example.com')->first();
    expect($user)->not->toBeNull();
    expect($user->role)->toBe('towing');
    expect($user->towingProfile)->not->toBeNull();
    expect($user->towingProfile->is_verified)->toBeFalse();
});

it('prevents a client from creating an intervention with an unverified towing user', function () {
    $client = User::factory()->create(['role' => 'client']);
    $towing = User::factory()->create(['role' => 'towing']);

    TowingProfile::create([
        'user_id' => $towing->id,
        'company_name' => 'Test Remorquage',
        'siret_number' => '12345678901234',
        'address' => 'Test Address',
        'latitude' => 36.8,
        'longitude' => 10.2,
        'base_price' => 50,
        'price_per_km' => 2.5,
        'is_available' => true,
        'is_verified' => false,
    ]);

    $response = $this->actingAs($client)->postJson('/client/create-intervention', [
        'towing_id' => $towing->id,
        'pickup_address' => 'Rue Test',
        'pickup_latitude' => 36.81,
        'pickup_longitude' => 10.18,
        'breakdown_type' => 'battery',
    ]);

    $response->assertStatus(400);
    $response->assertJson(['success' => false]);
    expect(Intervention::count())->toBe(0);
});

it('allows a client to create an intervention with a verified towing user', function () {
    $client = User::factory()->create(['role' => 'client']);
    $towing = User::factory()->create(['role' => 'towing']);

    TowingProfile::create([
        'user_id' => $towing->id,
        'company_name' => 'Test Remorquage',
        'siret_number' => '12345678901234',
        'address' => 'Test Address',
        'latitude' => 36.8,
        'longitude' => 10.2,
        'base_price' => 50,
        'price_per_km' => 2.5,
        'is_available' => true,
        'is_verified' => true,
    ]);

    $response = $this->actingAs($client)->postJson('/client/create-intervention', [
        'towing_id' => $towing->id,
        'pickup_address' => 'Rue Test',
        'pickup_latitude' => 36.81,
        'pickup_longitude' => 10.18,
        'breakdown_type' => 'battery',
    ]);

    $response->assertStatus(200);
    $response->assertJson(['success' => true]);
    expect(Intervention::count())->toBe(1);
});

it('allows an admin to verify a towing profile', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $towing = User::factory()->create(['role' => 'towing']);

    $profile = TowingProfile::create([
        'user_id' => $towing->id,
        'company_name' => 'Test Remorquage',
        'siret_number' => '12345678901234',
        'address' => 'Test Address',
        'latitude' => 36.8,
        'longitude' => 10.2,
        'base_price' => 50,
        'price_per_km' => 2.5,
        'is_available' => true,
        'is_verified' => false,
    ]);

    $response = $this->actingAs($admin)->post(route('admin.towing-profiles.verify', $profile->id));
    $response->assertRedirect();

    $profile->refresh();
    expect($profile->is_verified)->toBeTrue();
});

it('creates a pending payment when towing completes an intervention and allows the client to pay it', function () {
    $client = User::factory()->create(['role' => 'client']);
    $towing = User::factory()->create(['role' => 'towing']);

    TowingProfile::create([
        'user_id' => $towing->id,
        'company_name' => 'Test Remorquage',
        'siret_number' => '12345678901234',
        'address' => 'Test Address',
        'latitude' => 36.8,
        'longitude' => 10.2,
        'base_price' => 50,
        'price_per_km' => 2.5,
        'is_available' => true,
        'is_verified' => true,
    ]);

    $intervention = Intervention::create([
        'client_id' => $client->id,
        'towing_id' => $towing->id,
        'pickup_address' => 'Rue Test',
        'pickup_latitude' => 36.81,
        'pickup_longitude' => 10.18,
        'breakdown_type' => 'battery',
        'description' => 'Batterie vide',
        'status' => 'accepted',
        'final_price' => 100,
        'commission_amount' => 0,
    ]);

    $response = $this->actingAs($towing)->postJson('/towing/update-status/' . $intervention->id, ['status' => 'completed']);
    $response->assertStatus(200);

    $this->assertDatabaseHas('payments', [
        'intervention_id' => $intervention->id,
        'status' => 'pending'
    ]);

    $response = $this->actingAs($client)->post(route('client.pay', $intervention->id));
    $response->assertRedirect(route('client.history'));

    $this->assertDatabaseHas('payments', [
        'intervention_id' => $intervention->id,
        'status' => 'completed'
    ]);
});
