<?php

namespace App\Livewire\IncomingLetters;

use App\Livewire\Forms\IncomingLetterForm;
use App\Models\IncomingLetter;
use Livewire\Component;
use Livewire\WithFileUploads;
use Spatie\LivewireFilepond\WithFilePond;

class Edit extends Component
{
    use WithFileUploads;
    use WithFilePond;

    public IncomingLetterForm $form;

    public function mount(IncomingLetter $incomingLetter)
    {
        $this->form->setData($incomingLetter);
    }

    public function submit()
    {
        $this->form->update();

        session()->flash('message', 'Incoming letter updated successfully.');

        $this->redirectRoute('incoming-letters.index', navigate: true);
    }

    public function render()
    {
        return view('livewire.incoming-letters.form', [
            'form_type' => 'Edit',
        ]);
    }
}
