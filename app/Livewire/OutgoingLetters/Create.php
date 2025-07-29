<?php

namespace App\Livewire\OutgoingLetters;

use App\Livewire\Forms\OutgoingLetterForm;
use Livewire\Component;
use Livewire\WithFileUploads;
use Spatie\LivewireFilepond\WithFilePond;

class Create extends Component
{
    use WithFileUploads;
    use WithFilePond;

    public OutgoingLetterForm $form;

    public function submit()
    {
        $this->form->save();

        session()->flash('message', 'Outgoing letter created successfully.');

        $this->redirectRoute('outgoing-letters.index', navigate: true);
    }

    public function render()
    {
        return view('livewire.outgoing-letters.form', [
            'form_type' => 'Create',
        ]);
    }
}
