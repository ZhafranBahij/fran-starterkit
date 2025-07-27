<?php

namespace App\Livewire\Users;

use App\Livewire\Forms\UserForm;
use Livewire\Component;
use Livewire\WithFileUploads;
use Spatie\LivewireFilepond\WithFilePond;

class Create extends Component
{
    use WithFileUploads;
    use WithFilePond;

    public UserForm $form;

    public function submit()
    {
        $this->form->save();

        session()->flash('message', 'User created successfully.');

        $this->redirectRoute('users.index');
    }

    public function render()
    {
        return view('livewire.users.form', [
            'form_type' => 'Create',
        ]);
    }
}
