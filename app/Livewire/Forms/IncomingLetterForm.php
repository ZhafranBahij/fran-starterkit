<?php

namespace App\Livewire\Forms;

use App\Models\IncomingLetter;
use Livewire\Attributes\Validate;
use Livewire\Form;

class IncomingLetterForm extends Form
{
    public IncomingLetter $incomingLetter;
    public $letter_number;
    public $subject;
    public $origin;
    public $received_date;
    public $letter_date;
    public $file_path;
    public $status = 'new';
    public $created_by;

    public function setData(IncomingLetter $incomingLetter)
    {
        $this->incomingLetter = $incomingLetter;
        $this->letter_number = $incomingLetter->letter_number;
        $this->subject = $incomingLetter->subject;
        $this->origin = $incomingLetter->origin;
        $this->received_date = $incomingLetter->received_date;
        $this->letter_date = $incomingLetter->letter_date;
        $this->file_path = $incomingLetter->file_path;
        $this->status = $incomingLetter->status;
        $this->created_by = $incomingLetter->created_by;
    }

    public function rules()
    {
        return [
            'letter_number' => 'nullable|string|max:255',
            'subject' => 'nullable|string|max:255',
            'origin' => 'nullable|string|max:255',
            'received_date' => 'nullable|date',
            'letter_date' => 'nullable|date',
            'file_path' => 'nullable|string|max:255',
            'status' => 'nullable|string|max:50',
            'created_by' => 'nullable|exists:users,id',
        ];
    }

    public function save()
    {
        $validatedData = $this->validate();
        $validatedData['created_by'] = auth()->id();

        IncomingLetter::create($validatedData);
    }

}
