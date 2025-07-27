<?php

namespace App\Livewire\Permissions;

use App\Livewire\Forms\PermissionForm;
use Livewire\Component;
use Livewire\WithFileUploads;
use Spatie\LivewireFilepond\WithFilePond;
use Spatie\Permission\Models\Permission;

class Edit extends Component
{
    use WithFileUploads;
    use WithFilePond;

    public PermissionForm $form;

    public function mount(Permission $permission)
    {
        $this->form->setData($permission);
    }

    public function submit()
    {
        $this->form->update();

        session()->flash('message', 'Permission updated successfully.');

        $this->redirectRoute('permissions.index');
    }

    public function render()
    {
        return view('livewire.permissions.form', [
            'form_type' => 'Edit',
        ]);
    }
}
