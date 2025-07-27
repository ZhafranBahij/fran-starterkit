<?php

namespace App\Livewire\Users;

use App\Livewire\Forms\UserForm;
use Livewire\Component;
use Livewire\WithFileUploads;
use Spatie\LivewireFilepond\WithFilePond;
use App\Models\User;

class Edit extends Component
{
    use WithFileUploads;
    use WithFilePond;

    public UserForm $form;

    public function mount(User $user)
    {
        $this->form->setData($user);
    }

    public function submit()
    {
        $this->form->update();

        session()->flash('message', 'User updated successfully.');

        $this->redirectRoute('users.index');
    }

    public function render()
    {
        return view('livewire.users.form', [
            'form_type' => 'Edit',
        ]);
    }
}
