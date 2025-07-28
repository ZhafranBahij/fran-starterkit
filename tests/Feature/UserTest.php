<?php

use App\Livewire\Users\Create;
use App\Livewire\Users\Edit;
use App\Livewire\Users\Table;
use App\Models\User;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;


beforeEach(function () {
    // Seed the users
    Permission::create(['name' => 'create users']);
    Permission::create(['name' => 'view users']);
    Permission::create(['name' => 'edit users']);
    Permission::create(['name' => 'delete users']);

    // Create a test permission for the tests
    $this->testUser = User::create([
        'name' => 'test users',
        'email' => 'test@test.com',
        'password' => 'password',
    ]);

    $this->user = User::factory()->create();

    $this->role = Role::create(['name' => 'admin']);
    $this->role->syncPermissions([
        'create users',
        'view users',
        'edit users',
        'delete users',
    ]);
    
    $this->user->assignRole('admin');
});


pest()
    ->use(RefreshDatabase::class);

test('authorized users can view users', function(){

    $this->actingAs($this->user)
        ->get(route('users.index'))
        ->assertStatus(200);
});

test('unauthorized users can view users', function(){

    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('users.index'))
        ->assertStatus(403);
});

test('authorized users can create users', function(){

    $this->actingAs($this->user)
        ->get(route('users.create'))
        ->assertStatus(200);
});

test('unauthorized users can create users', function(){

    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('users.create'))
        ->assertStatus(403);
});

test('authorized users can edit users', function(){

    $this->actingAs($this->user)
        ->get(route('users.edit', ['user' => $this->testUser->id]))
        ->assertStatus(200);
});

test('unauthorized users can edit users', function(){
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('users.edit', ['user' => $this->testUser->id]))
        ->assertStatus(403);
});

test('authorized users can create users to database', function(){

    $data = [
        'name' => 'create Test users',
        'email' => 'create@test.com',
        'roles' => ['admin'],
    ];

    Livewire::actingAs($this->user)
        ->test(Create::class)
        ->set('form.name', $data['name'])
        ->set('form.email', $data['email'])
        ->set('form.roles', $data['roles'])
        ->call('submit')
        ->assertStatus(200);

    $this->assertDatabaseHas('users', [
        'name' => $data['name'],
        'email' => $data['email'],
    ]);
});

test('authorized users can edit users to database', function(){

    $data = [
        'name' => 'Update users',
        'email' => 'test@test.com',
        'roles' => ['admin'],
    ];

    Livewire::actingAs($this->user)
        ->test(Edit::class, ['user' => $this->testUser->id])
        ->set('form.name', $data['name'])
        ->set('form.email', $data['email'])
        ->set('form.roles', $data['roles'])
        ->call('submit')
        ->assertStatus(200);

    $this->assertDatabaseHas('users', [
        'name' => $data['name'],
        'email' => $data['email'],
    ]);

    $this->assertDatabaseMissing('users', [
        'name' => 'Test users',
    ]);
});