<?php

namespace App\Livewire\IncomingLetters;

use App\Livewire\Forms\IncomingLetterForm;
use Livewire\Component;
use Livewire\WithFileUploads;
use Spatie\LivewireFilepond\WithFilePond;

class Create extends Component
{
    use WithFileUploads;
    use WithFilePond;

    public IncomingLetterForm $form;

    public function submit()
    {
        $this->form->save();

        session()->flash('message', 'Incoming letter created successfully.');

        $this->redirectRoute('incoming-letters.index', navigate: true);
    }

    public function render()
    {
        return view('livewire.incoming-letters.form', [
            'form_type' => 'Create',
        ]);
    }
}
