<?php

namespace App\Livewire\Forms;

use App\Models\OutgoingLetter;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Validate;
use Livewire\Form;

class OutgoingLetterForm extends Form
{
    public OutgoingLetter $outgoingLetter;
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

    public function setData(OutgoingLetter $outgoingLetter)
    {
        $this->outgoingLetter = $outgoingLetter;
        $this->letter_number = $outgoingLetter->letter_number;
        $this->subject = $outgoingLetter->subject;
        $this->origin = $outgoingLetter->origin;
        $this->received_date = $outgoingLetter->received_date;
        $this->letter_date = $outgoingLetter->letter_date;
        $this->file = $outgoingLetter->getFirstMediaUrl();
        $this->status = $outgoingLetter->status;
        $this->company_name = $outgoingLetter->company_name;
        $this->company_address = $outgoingLetter->company_address;
        $this->sender_name = $outgoingLetter->sender_name;
        $this->sender_position = $outgoingLetter->sender_position;
        $this->destination = $outgoingLetter->destination;
        $this->classification = $outgoingLetter->classification;
        $this->comment = $outgoingLetter->comment;
        $this->summary = $outgoingLetter->summary;
        $this->created_by_id = $outgoingLetter->created_by_id;
        $this->updated_by_id = $outgoingLetter->updated_by_id;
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
            $data = OutgoingLetter::create($validatedData);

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
        if ($this->file == $this->outgoingLetter->getFirstMediaUrl()) {
            $this->file = null;
        }

        $validatedData = $this->validate();
        unset($validatedData['file']);

        $validatedData['updated_by_id'] = auth()->id();

        DB::transaction(function () use ($validatedData) {
            $this->outgoingLetter->update($validatedData);

            if ($this->file) {
                $this->outgoingLetter->clearMediaCollection();
                $this->outgoingLetter
                    ->addMedia($this->file->getRealPath())
                    ->usingFileName($this->file->getClientOriginalName())
                    ->toMediaCollection();
            }
        });

        session()->flash('message', 'Incoming letter updated successfully.');
    }
}
