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
    public $file;
    public $status = 'new';
    public $company_name;
    public $company_address;
    public $sender_name;
    public $sender_position;
    public $destination;
    public $classification;
    public $comment;
    public $summary;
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
        $this->file = $incomingLetter->getFirstMediaUrl();
        $this->status = $incomingLetter->status;
        $this->company_name = $incomingLetter->company_name;
        $this->company_address = $incomingLetter->company_address;
        $this->sender_name = $incomingLetter->sender_name;
        $this->sender_position = $incomingLetter->sender_position;
        $this->destination = $incomingLetter->destination;
        $this->classification = $incomingLetter->classification;
        $this->comment = $incomingLetter->comment;
        $this->summary = $incomingLetter->summary;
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
            'file' => 'nullable|file|max:10240',
            'status' => 'nullable|string|max:50',
            'company_name' => 'nullable|string|max:255',
            'company_address' => 'nullable|string|max:255',
            'sender_name' => 'nullable|string|max:255',
            'sender_position' => 'nullable|string|max:255',
            'destination' => 'nullable|string|max:255',
            'classification' => 'nullable|string|max:255',
            'comment' => 'nullable|string|max:255',
            'summary' => 'nullable|string',
            'created_by_id' => 'nullable|exists:users,id',
            'updated_by_id' => 'nullable|exists:users,id',
        ];
    }

    public function save()
    {
        $validatedData = $this->validate();
        unset($validatedData['file']);
        $validatedData['created_by_id'] = auth()->id();
        $validatedData['updated_by_id'] = auth()->id();

        DB::transaction(function () use ($validatedData) {
            $data = IncomingLetter::create($validatedData);

            if ($this->file) {
                $data
                    ->addMedia($this->file->getRealPath())
                    ->usingFileName($this->file->getClientOriginalName())
                    ->toMediaCollection();
            }
        });

        session()->flash('message', 'Incoming letter created successfully.');
    }

    public function update()
    {
        // If the file is not changed
        if ($this->file == $this->incomingLetter->getFirstMediaUrl()) {
            $this->file = null;
        }

        $validatedData = $this->validate();
        unset($validatedData['file']);

        $validatedData['updated_by_id'] = auth()->id();

        DB::transaction(function () use ($validatedData) {
            $this->incomingLetter->update($validatedData);

            if ($this->file) {
                $this->incomingLetter->clearMediaCollection();
                $this->incomingLetter
                    ->addMedia($this->file->getRealPath())
                    ->usingFileName($this->file->getClientOriginalName())
                    ->toMediaCollection();
            }
        });

        session()->flash('message', 'Incoming letter updated successfully.');
    }
}
