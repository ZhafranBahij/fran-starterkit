<?php

namespace App\Livewire\Roles;

use App\Livewire\Forms\RoleForm;
use Livewire\Component;
use Livewire\WithFileUploads;
use Spatie\LivewireFilepond\WithFilePond;

class Create extends Component
{
    use WithFileUploads;
    use WithFilePond;

    public RoleForm $form;

    public function submit()
    {
        $this->form->save();

        session()->flash('message', 'Role created successfully.');

        $this->redirectRoute('roles.index');
    }

    public function render()
    {
        return view('livewire.roles.form', [
            'form_type' => 'Create',
        ]);
    }
}
