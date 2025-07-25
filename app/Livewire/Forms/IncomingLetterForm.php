<?php

namespace App\Livewire\Forms;

use App\Models\IncomingLetter;
use Illuminate\Support\Facades\DB;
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
    public $created_by_id;
    public $updated_by_id;

    public function setData(IncomingLetter $incomingLetter)
    {
        $this->incomingLetter = $incomingLetter;
        $this->letter_number = $incomingLetter->letter_number;
        $this->subject = $incomingLetter->subject;
        $this->origin = $incomingLetter->origin;
        $this->received_date = $incomingLetter->received_date;
        $this->letter_date = $incomingLetter->letter_date;
        $this->file_path = $incomingLetter->getFirstMediaUrl();
        $this->status = $incomingLetter->status;
        $this->created_by_id = $incomingLetter->created_by_id;
        $this->updated_by_id = $incomingLetter->updated_by_id;
    }

    public function rules()
    {
        return [
            'letter_number' => 'nullable|string|max:255',
            'subject' => 'nullable|string|max:255',
            'origin' => 'nullable|string|max:255',
            'received_date' => 'nullable|date',
            'letter_date' => 'nullable|date',
            'file_path' => 'nullable|file|max:10240',
            'status' => 'nullable|string|max:50',
            'created_by_id' => 'nullable|exists:users,id',
            'updated_by_id' => 'nullable|exists:users,id',
        ];
    }

    public function save()
    {
        $validatedData = $this->validate();
        unset($validatedData['file_path']);
        $validatedData['created_by_id'] = auth()->id();
        $validatedData['updated_by_id'] = auth()->id();

        DB::transaction(function () use ($validatedData) {
            $data = IncomingLetter::create($validatedData);

            if ($this->file_path) {
                $data
                    ->addMedia($this->file_path->getRealPath())
                    ->usingFileName($this->file_path->getClientOriginalName())
                    ->toMediaCollection();
            }

        });

    }

    public function update()
    {
        $validatedData = $this->validate();
        $validatedData['updated_by_id'] = auth()->id();

        DB::transaction(function () use ($validatedData) {
            $this->incomingLetter->update($validatedData);

            if ($this->file_path) {
                $this->incomingLetter->clearMediaCollection();
                $this->incomingLetter
                    ->addMedia($this->file_path->getRealPath())
                    ->usingFileName($this->file_path->getClientOriginalName())
                    ->toMediaCollection();
            }

        });
    }
}
