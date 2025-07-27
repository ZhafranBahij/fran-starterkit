<?php

namespace App\Livewire\Forms;

use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Validate;
use Livewire\Form;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleForm extends Form
{
    public Role $role;
    public $name;
    public $permissions = [];

    public function setData(Role $role)
    {
        $this->role = $role;
        $this->name = $role->name;
        $this->permissions = $role->permissions->pluck('name')->toArray();
    }

    public function rules()
    {
        return [
            'name' => 'nullable|string|max:255',
            'permissions' => 'array',
            'permissions.*' => 'exists:permissions,name',
        ];
    }

    public function permissions()
    {
        return Permission::all()->pluck('name', 'id');
    }

    public function save()
    {
        $validatedData = $this->validate();
        unset($validatedData['permissions']);

        DB::transaction(function () use ($validatedData) {
            $data = Role::create($validatedData);
            $data->syncPermissions($this->permissions);
        });

    }

    public function update()
    {
        $validatedData = $this->validate();
        unset($validatedData['permissions']);

        DB::transaction(function () use ($validatedData) {
            $this->role->update($validatedData);
            $this->role->syncPermissions($this->permissions);
        });

    }
}
