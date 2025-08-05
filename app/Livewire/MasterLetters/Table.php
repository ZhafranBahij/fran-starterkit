<?php

namespace App\Livewire\MasterLetters;

use App\Events\SummaryAi;
use App\Models\MasterLetter;
use App\Services\SummaryAiService;
use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Blade;
use PowerComponents\LivewirePowerGrid\Button;
use PowerComponents\LivewirePowerGrid\Column;
use PowerComponents\LivewirePowerGrid\Facades\Filter;
use PowerComponents\LivewirePowerGrid\Facades\PowerGrid;
use PowerComponents\LivewirePowerGrid\PowerGridFields;
use PowerComponents\LivewirePowerGrid\PowerGridComponent;
use Jantinnerezo\LivewireAlert\Facades\LivewireAlert;

final class Table extends PowerGridComponent
{
    public string $tableName = 'master-letter-table-c0bit4-table';

    public bool $deferLoading = true;

    public string $sortField = 'id';

    public string $sortDirection = 'desc';

    public function setUp(): array
    {
        $this->showCheckBox();

        if (session()->has('message')) {
            LivewireAlert::title(session('message'))
                ->success()
                ->show();
        }

        return [
            PowerGrid::header()
                ->showSearchInput(),
            PowerGrid::footer()
                ->showPerPage()
                ->showRecordCount(),
        ];
    }

    public function datasource(): Builder
    {
        return MasterLetter::query();
    }

    public function relationSearch(): array
    {
        return [];
    }

    public function fields(): PowerGridFields
    {
        return PowerGrid::fields()
            ->add('id')
            ->add('created_at_formatted', fn(MasterLetter $model) => Carbon::parse($model->created_at)->format('d/m/Y H:i:s'))
            ->add('file', fn(MasterLetter $model) => Blade::render('<a href="' . $model->getFirstMediaUrl() . '" target="blank">' . 'file' . '</a>'))
            ->add('semicolon');
        // ->add('action', fn (MasterLetter $model) => Blade::render('<flux:link href="' . route('master-letters.edit', $model->id) . '" wire:navigate>Edit</flux:link>'));
    }

    public function columns(): array
    {
        return [
            Column::make('Id', 'id')
                ->sortable(),
            Column::action('Action'),
            Column::make('File', 'file'),
            Column::make('Type', 'type')
                ->searchable()
                ->sortable(),
            Column::make('Subject', 'subject')
                ->searchable()
                ->sortable(),
            Column::make('Origin', 'origin')
                ->searchable()
                ->sortable(),
            Column::make('Letter Number', 'letter_number')
                ->searchable()
                ->sortable(),
            Column::make('Received Date', 'received_date')
                ->sortable(),
            Column::make('Letter Date', 'letter_date')
                ->sortable(),
            Column::make('Created at', 'created_at_formatted', 'created_at')
                ->sortable(),
        ];
    }

    // public function filters(): array
    // {
    //     return [
    //         Filter::datetimepicker('created_at'),
    //     ];
    // }

    #[\Livewire\Attributes\On('edit')]
    public function edit($rowId): void
    {
        $this->redirectRoute('master-letters.edit', $rowId, navigate: true);
    }

    #[\Livewire\Attributes\On('delete')]
    public function delete(MasterLetter $masterLetter): void
    {

        LivewireAlert::title('Are you sure you want to delete this master letter?')
            ->withConfirmButton('Yes, Delete')
            ->withCancelButton('No, Cancel')
            ->onConfirm('deleteData', ['masterLetter' => $masterLetter->id])
            ->show();
    }

    public function deleteData(MasterLetter $masterLetter)
    {
        $masterLetter->delete();

        session()->flash('message', 'Master letter deleted successfully.');

        $this->redirectRoute('master-letters.index',  navigate: true);
    }

    #[\Livewire\Attributes\On('summary')]
    public function summary(MasterLetter $masterLetter, SummaryAi $summary_ai): void
    {
        $data_summary = $summary_ai->handle($masterLetter);

        $masterLetter->update([
            ...$data_summary,
            "updated_by_id" => auth()->id(),
        ]);

        session()->flash('message', 'Summary generated successfully.');

        $this->redirectRoute('master-letters.index',  navigate: true);
    }

    public function actions(MasterLetter $row): array
    {
        return [
            Button::add('edit')
                ->icon('outline-pencil')
                // ->slot('Edit')
                ->id()
                ->class('text-sm text-yellow-400 hover:text-yellow-500 dark:text-yellow-400 dark:hover:text-yellow-300')
                // ->class('px-4 py-2 text-sm font-medium text-white bg-yellow-500 border border-yellow-500 rounded-lg hover:bg-yellow-600 focus:ring-4 focus:ring-yellow-500 dark:bg-yellow-600 dark:border-yellow-600 dark:hover:bg-yellow-700 dark:focus:ring-yellow-800')
                // ->dispatch('edit', ['rowId' => $row->id])
                ->route('master-letters.edit', ['master_letter' => $row->id])
                ->navigate(),

            Button::add('delete')
                ->icon('outline-trash')
                ->tag()
                // ->slot('Delete')
                ->id()
                ->class('text-sm text-red-400 hover:text-red-500 dark:text-red-400 dark:hover:text-red-300')
                // ->class('px-4 py-2 text-sm font-medium text-white bg-red-500 border border-red-500 rounded-lg hover:bg-red-600 focus:ring-4 focus:ring-red-500 dark:bg-red-600 dark:border-red-600 dark:hover:bg-red-700 dark:focus:ring-red-800')
                ->dispatch('delete', ['masterLetter' => $row->id]),

            Button::add('summary')
                ->icon('outline-sparkles')
                ->tag()
                // ->slot('Summary')
                ->id()
                ->class('text-sm text-green-400 hover:text-green-500 dark:text-green-400 dark:hover:text-green-300')
                ->dispatch('summary', ['masterLetter' => $row->id]),

            // Button::add('create-dish')
            //     ->slot("&#9889; Edit"),
        ];
    }

    /*
    public function actionRules($row): array
    {
       return [
            // Hide button edit for ID 1
            Rule::button('edit')
                ->when(fn($row) => $row->id === 1)
                ->hide(),
        ];
    }
    */
}
