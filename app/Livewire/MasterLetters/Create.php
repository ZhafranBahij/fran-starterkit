<?php

namespace App\Livewire\MasterLetters;

use App\Livewire\Forms\MasterLetterForm;
use Livewire\Component;
use Livewire\WithFileUploads;
use Spatie\LivewireFilepond\WithFilePond;

class Create extends Component
{
    use WithFileUploads;
    use WithFilePond;

    public MasterLetterForm $form;

    public function submit()
    {
        $this->form->save();

        session()->flash('message', 'Master letter created successfully.');

        $this->redirectRoute('master-letters.index', navigate: true);
    }

    public function render()
    {
        return view('livewire.master-letters.form', [
            'form_type' => 'Create',
        ]);
    }
}
