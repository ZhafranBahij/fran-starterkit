<?php

namespace App\Livewire\MasterLetters;

use App\Livewire\Forms\MasterLetterForm;
use App\Models\MasterLetter;
use Livewire\Component;
use Livewire\WithFileUploads;
use Spatie\LivewireFilepond\WithFilePond;

class Edit extends Component
{
    use WithFileUploads;
    use WithFilePond;

    public MasterLetterForm $form;

    public function mount(MasterLetter $masterLetter)
    {
        $this->form->setData($masterLetter);
    }

    public function submit()
    {
        $this->form->update();

        session()->flash('message', 'Master letter updated successfully.');

        $this->redirectRoute('master-letters.index', navigate: true);
    }

    public function render()
    {
        return view('livewire.master-letters.form', [
            'form_type' => 'Edit',
        ]);
    }
}
