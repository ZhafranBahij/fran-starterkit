<?php

namespace App\Livewire\Forms;

use App\Models\MasterLetter;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Validate;
use Livewire\Form;

class MasterLetterForm extends Form
{

    public MasterLetter $masterLetter;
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
    public $type = 'incoming';
    public $created_by_id;
    public $updated_by_id;

    public function setData(MasterLetter $masterLetter)
    {
        $this->masterLetter = $masterLetter;
        $this->letter_number = $masterLetter->letter_number;
        $this->subject = $masterLetter->subject;
        $this->origin = $masterLetter->origin;
        $this->received_date = $masterLetter->received_date;
        $this->letter_date = $masterLetter->letter_date;
        $this->file = $masterLetter->getFirstMediaUrl();
        $this->status = $masterLetter->status;
        $this->company_name = $masterLetter->company_name;
        $this->company_address = $masterLetter->company_address;
        $this->sender_name = $masterLetter->sender_name;
        $this->sender_position = $masterLetter->sender_position;
        $this->destination = $masterLetter->destination;
        $this->classification = $masterLetter->classification;
        $this->comment = $masterLetter->comment;
        $this->summary = $masterLetter->summary;
        $this->type = $masterLetter->type;
        $this->created_by_id = $masterLetter->created_by_id;
        $this->updated_by_id = $masterLetter->updated_by_id;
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
            'type' => 'required|string|max:50',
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
            $data = MasterLetter::create($validatedData);

            if ($this->file) {
                $data
                    ->addMedia($this->file->getRealPath())
                    ->usingFileName($this->file->getClientOriginalName())
                    ->toMediaCollection();
            }
        });
    }

    public function update()
    {
        // If the file is not changed
        if ($this->file == $this->masterLetter->getFirstMediaUrl()) {
            $this->file = null;
        }

        $validatedData = $this->validate();
        unset($validatedData['file']);

        $validatedData['updated_by_id'] = auth()->id();

        DB::transaction(function () use ($validatedData) {
            $this->masterLetter->update($validatedData);

            if ($this->file) {
                $this->masterLetter->clearMediaCollection();
                $this->masterLetter
                    ->addMedia($this->file->getRealPath())
                    ->usingFileName($this->file->getClientOriginalName())
                    ->toMediaCollection();
            }
        });
    }
}
