<?php

namespace App\Livewire\Forms;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Validate;
use Livewire\Form;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class UserForm extends Form
{
    public User $user;
    public $name;
    public $email;
    public $roles = [];

    public function setData(User $user)
    {
        $this->user = $user;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->roles = $user->roles->pluck('name')->toArray();
    }

    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|string|max:255',
            'roles' => 'array',
            'roles.*' => 'exists:roles,name',
        ];
    }

    public function roles()
    {
        return Role::all()->pluck('name', 'id');
    }

    public function save()
    {
        $validatedData = $this->validate();
        $validatedData['password'] = 'password';
        unset($validatedData['roles']);

        DB::transaction(function () use ($validatedData) {
            $data = user::create($validatedData);
            $data->syncRoles($this->roles);
        });

    }

    public function update()
    {
        $validatedData = $this->validate();
        unset($validatedData['roles']);

        DB::transaction(function () use ($validatedData) {
            $this->user->update($validatedData);
            $this->user->syncRoles($this->roles);
        });

    }
}
