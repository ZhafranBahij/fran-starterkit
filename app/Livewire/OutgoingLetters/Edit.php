<?php

namespace App\Livewire\OutgoingLetters;

use App\Livewire\Forms\OutgoingLetterForm;
use App\Models\OutgoingLetter;
use Livewire\Component;
use Livewire\WithFileUploads;
use Spatie\LivewireFilepond\WithFilePond;

class Edit extends Component
{
    use WithFileUploads;
    use WithFilePond;

    public OutgoingLetterForm $form;

    public function mount(OutgoingLetter $outgoingLetter)
    {
        $this->form->setData($outgoingLetter);
    }

    public function submit()
    {
        $this->form->update();

        session()->flash('message', 'Outgoing letter updated successfully.');

        $this->redirectRoute('outgoing-letters.index', navigate: true);
    }

    public function render()
    {
        return view('livewire.outgoing-letters.form', [
            'form_type' => 'Edit',
        ]);
    }
}
