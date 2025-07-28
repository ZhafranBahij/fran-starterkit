<?php

use App\Livewire\Roles\Create;
use App\Livewire\Roles\Edit;
use App\Livewire\Roles\Table;
use App\Models\User;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;


beforeEach(function () {
    // Seed the roles
    Permission::create(['name' => 'create roles']);
    Permission::create(['name' => 'view roles']);
    Permission::create(['name' => 'edit roles']);
    Permission::create(['name' => 'delete roles']);

    // Create a test permission for the tests
    $this->testRole = Role::create(['name' => 'test roles']);

    $this->user = User::factory()->create();

    $this->role = Role::create(['name' => 'admin']);
    $this->role->syncPermissions([
        'create roles',
        'view roles',
        'edit roles',
        'delete roles',
    ]);
    
    $this->user->assignRole('admin');
});


pest()
    ->use(RefreshDatabase::class);

test('authorized users can view roles', function(){

    $this->actingAs($this->user)
        ->get(route('roles.index'))
        ->assertStatus(200);
});

test('unauthorized users can view roles', function(){

    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('roles.index'))
        ->assertStatus(403);
});

test('authorized users can create roles', function(){

    $this->actingAs($this->user)
        ->get(route('roles.create'))
        ->assertStatus(200);
});

test('unauthorized users can create roles', function(){

    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('roles.create'))
        ->assertStatus(403);
});

test('authorized users can edit roles', function(){

    $this->actingAs($this->user)
        ->get(route('roles.edit', ['role' => $this->testRole->id]))
        ->assertStatus(200);
});

test('unauthorized users can edit roles', function(){
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('roles.edit', ['role' => $this->testRole->id]))
        ->assertStatus(403);
});

test('authorized users can create roles to database', function(){

    $data = [
        'name' => 'Test roles',
        'permissions' => ['create roles', 'view roles'],
    ];

    Livewire::actingAs($this->user)
        ->test(Create::class)
        ->set('form.name', $data['name'])
        ->set('form.permissions', $data['permissions'])
        ->call('submit')
        ->assertStatus(200);

    $this->assertDatabaseHas('roles', [
        'name' => $data['name'],
    ]);
});

test('authorized users can edit roles to database', function(){

    $data = [
        'name' => 'Update roles',
        'permissions' => ['create roles', 'view roles'],
    ];

    Livewire::actingAs($this->user)
        ->test(Edit::class, ['role' => $this->testRole->id])
        ->set('form.name', $data['name'])
        ->call('submit')
        ->assertStatus(200);

    $this->assertDatabaseHas('roles', [
        'name' => $data['name'],
    ]);

    $this->assertDatabaseMissing('roles', [
        'name' => 'Test roles',
    ]);
});