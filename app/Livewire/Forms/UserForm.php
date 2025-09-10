<?php

namespace App\Livewire\Forms;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Validate;
use Livewire\Form;
use Livewire\WithFileUploads;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class UserForm extends Form
{
    public User $user;
    public $name;
    public $email;
    public $roles = [];
    public $photo_profile;

    public function setData(User $user)
    {
        $this->user = $user;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->roles = $user->roles->pluck('name')->toArray();
        $this->photo_profile = $user->getFirstMediaUrl('profile');
    }

    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|string|max:255',
            'roles' => 'array',
            'roles.*' => 'exists:roles,name',
            // 'password' => 'sometimes|string|max:255',
            'photo_profile' => 'nullable|image|max:2048',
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

        $photo = $validatedData['photo_profile'] ?? null;
        unset($validatedData['photo_profile']);

        DB::transaction(function () use ($validatedData, $photo) {
            $data = user::create($validatedData);

            $data->syncRoles($this->roles);

            if ($photo) {
                $data->addMedia($photo)
                    ->toMediaCollection('profile');
            }
        });
    }

    public function update()
    {
        $validatedData = $this->validate();

        unset($validatedData['roles']);

        $photo = $validatedData['photo_profile'] ?? null;
        unset($validatedData['photo_profile']);

        DB::transaction(function () use ($validatedData, $photo) {
            $this->user->update($validatedData);
            $this->user->syncRoles($this->roles);
            if ($photo) {
                $this->user->addMedia($photo)
                    ->toMediaCollection('profile');
            }
        });
    }
}
