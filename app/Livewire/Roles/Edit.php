<?php

namespace App\Livewire\Roles;

use App\Livewire\Forms\RoleForm;
use Livewire\Component;
use Livewire\WithFileUploads;
use Spatie\LivewireFilepond\WithFilePond;
use Spatie\Permission\Models\Role;

class Edit extends Component
{
    use WithFileUploads;
    use WithFilePond;

    public RoleForm $form;

    public function mount(Role $role)
    {
        $this->form->setData($role);
    }

    public function submit()
    {
        $this->form->update();

        session()->flash('message', 'Role updated successfully.');

        $this->redirectRoute('roles.index');
    }

    public function render()
    {
        return view('livewire.roles.form', [
            'form_type' => 'Edit',
        ]);
    }
}
