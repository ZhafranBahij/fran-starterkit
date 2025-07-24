<?php

namespace App\Livewire\IncomingLetters;

use App\Livewire\Forms\IncomingLetterForm;
use Livewire\Component;

class Create extends Component
{
    public IncomingLetterForm $form;

    public function submit()
    {
        $this->form->save();

        session()->flash('message', 'Incoming letter created successfully.');

        $this->redirectRoute('incoming-letters.index');
    }

    public function render()
    {
        return view('livewire.incoming-letters.form', [
            'form_type' => 'Create',
        ]);
    }
}
