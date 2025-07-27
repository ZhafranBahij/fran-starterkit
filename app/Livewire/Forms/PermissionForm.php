<?php

namespace App\Livewire\Forms;

use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Validate;
use Livewire\Form;
use Spatie\Permission\Models\Permission;

class PermissionForm extends Form
{
    public Permission $permission;
    public $name;

    public function setData(Permission $permission)
    {
        $this->permission = $permission;
        $this->name = $permission->name;
    }

    public function rules()
    {
        return [
            'name' => 'nullable|string|max:255',
        ];
    }

    public function save()
    {
        $validatedData = $this->validate();

        DB::transaction(function () use ($validatedData) {
            $data = permission::create($validatedData);
        });

    }

    public function update()
    {
        $validatedData = $this->validate();

        DB::transaction(function () use ($validatedData) {
            $this->permission->update($validatedData);
        });

    }
}
