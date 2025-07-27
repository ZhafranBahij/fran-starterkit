<?php

namespace App\Livewire\Permissions;

use App\Livewire\Forms\PermissionForm;
use Livewire\Component;
use Livewire\WithFileUploads;
use Spatie\LivewireFilepond\WithFilePond;

class Create extends Component
{
    use WithFileUploads;
    use WithFilePond;

    public PermissionForm $form;

    public function submit()
    {
        $this->form->save();

        session()->flash('message', 'Permission created successfully.');

        $this->redirectRoute('permissions.index');
    }

    public function render()
    {
        return view('livewire.permissions.form', [
            'form_type' => 'Create',
        ]);
    }
}
