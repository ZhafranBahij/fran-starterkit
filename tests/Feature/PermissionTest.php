<?php

use App\Livewire\Permissions\Create;
use App\Livewire\Permissions\Edit;
use App\Livewire\Permissions\Table;
use App\Models\User;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;


beforeEach(function () {
    // Seed the permissions
    Permission::create(['name' => 'create permissions']);
    Permission::create(['name' => 'view permissions']);
    Permission::create(['name' => 'edit permissions']);
    Permission::create(['name' => 'delete permissions']);

    // Create a test permission for the tests
    $this->permission = Permission::create(['name' => 'test permissions']);

    $this->user = User::factory()->create();

    $this->role = Role::create(['name' => 'admin']);
    $this->role->syncPermissions([
        'create permissions',
        'view permissions',
        'edit permissions',
        'delete permissions',
    ]);
    
    $this->user->assignRole('admin');
});


pest()
    ->use(RefreshDatabase::class);

test('authorized users can view permissions', function(){

    $this->actingAs($this->user)
        ->get(route('permissions.index'))
        ->assertStatus(200);
});

test('unauthorized users can view permissions', function(){

    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('permissions.index'))
        ->assertStatus(403);
});

test('authorized users can create permissions', function(){

    $this->actingAs($this->user)
        ->get(route('permissions.create'))
        ->assertStatus(200);
});

test('unauthorized users can create permissions', function(){

    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('permissions.create'))
        ->assertStatus(403);
});

test('authorized users can edit permissions', function(){



    $this->actingAs($this->user)
        ->get(route('permissions.edit', ['permission' => $this->permission]))
        ->assertStatus(200);
});

test('unauthorized users can edit permissions', function(){
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('permissions.edit', ['permission' => $this->permission]))
        ->assertStatus(403);
});

test('authorized users can create permissions to database', function(){

    $data = [
        'name' => 'Test Permissions',
    ];

    Livewire::actingAs($this->user)
        ->test(Create::class)
        ->set('form.name', $data['name'])
        ->call('submit')
        ->assertStatus(200);

    $this->assertDatabaseHas('permissions', [
        'name' => $data['name'],
    ]);
});

test('authorized users can edit permissions to database', function(){

    $data = [
        'name' => 'Update Permissions',
    ];

    Livewire::actingAs($this->user)
        ->test(Edit::class, ['permission' => $this->permission->id])
        ->set('form.name', $data['name'])
        ->call('submit')
        ->assertStatus(200);

    $this->assertDatabaseHas('permissions', [
        'name' => $data['name'],
    ]);

    $this->assertDatabaseMissing('permissions', [
        'name' => 'Test Permissions',
    ]);
});