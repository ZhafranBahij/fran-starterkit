<?php

namespace App\Livewire\Users;

use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Gate;
use PowerComponents\LivewirePowerGrid\Button;
use PowerComponents\LivewirePowerGrid\Column;
use PowerComponents\LivewirePowerGrid\Facades\Filter;
use PowerComponents\LivewirePowerGrid\Facades\PowerGrid;
use PowerComponents\LivewirePowerGrid\PowerGridFields;
use PowerComponents\LivewirePowerGrid\PowerGridComponent;
use Jantinnerezo\LivewireAlert\Facades\LivewireAlert;
use Spatie\Permission\Models\Role;

final class Table extends PowerGridComponent
{
    public string $tableName = 'incoming-letter-table-c0bit4-table';

    public bool $deferLoading = true;

    public string $sortField = 'id';

    public string $sortDirection = 'desc';

    public function setUp(): array
    {
        // $this->showCheckBox();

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
        return User::query();
    }

    public function relationSearch(): array
    {
        return [];
    }

    public function fields(): PowerGridFields
    {
        return PowerGrid::fields()
            ->add('id')
            ->add('photo', function (User $model) {
                $url = $model->getFirstMediaUrl('profile');
                if ($url) {
                    return Blade::render('<img src="' . $url . '" class="h-10 w-10 rounded-full object-cover" alt="' . $model->name . '" />');
                }

                return Blade::render('<div class="h-10 w-10 rounded-full bg-zinc-200 dark:bg-zinc-700 flex items-center justify-center text-xs font-medium text-zinc-700 dark:text-white">' . $model->initials() . '</div>');
            })
            ->add('roles', function (User $model) {
                return $model->roles->pluck('name')->implode(', ');
            })
            ->add('semicolon');
        // ->add('action', fn (User $model) => Blade::render('<flux:link href="' . route('incoming-letters.edit', $model->id) . '" wire:navigate>Edit</flux:link>'));
    }

    public function columns(): array
    {
        return [
            Column::make('Id', 'id')
                ->sortable(),
            Column::make('Photo', 'photo'),
            Column::action('Action'),
            Column::make('Roles', 'roles')
                ->searchable()
                ->sortable(),
            Column::make('Name', 'name')
                ->searchable()
                ->sortable(),
            Column::make('Email', 'email')
                ->searchable()
                ->sortable(),
            // Column::make('Permission', 'permission')
            //     ->searchable()
            //     ->sortable(),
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
        $this->redirectRoute('users.edit', $rowId, navigate: true);
    }

    public function delete(User $user): void
    {
        LivewireAlert::title('Are you sure you want to delete this user?')
            ->withConfirmButton('Yes, Delete')
            ->withCancelButton('No, Cancel')
            ->onConfirm('deleteData', ['user' => $user->id])
            ->show();
    }

    public function deleteData(User $user)
    {
        $user->delete();

        session()->flash('message', 'User deleted successfully.');

        $this->redirectRoute('users.index',  navigate: true);
    }

    public function actions(User $row): array
    {
        return [
            Button::add('edit')
                ->icon('outline-pencil')
                // ->slot('Edit')
                ->id()
                ->class('text-sm text-yellow-400 hover:text-yellow-500 dark:text-yellow-400 dark:hover:text-yellow-300')
                // ->class('px-4 py-2 text-sm font-medium text-white bg-yellow-500 border border-yellow-500 rounded-lg hover:bg-yellow-600 focus:ring-4 focus:ring-yellow-500 dark:bg-yellow-600 dark:border-yellow-600 dark:hover:bg-yellow-700 dark:focus:ring-yellow-800')
                // ->dispatch('edit', ['rowId' => $row->id])
                ->route('users.edit', ['user' => $row->id])
                ->navigate(),

            Button::add('delete')
                ->icon('outline-trash')
                ->tag()
                // ->slot('Delete')
                ->id()
                ->class('text-sm text-red-400 hover:text-red-500 dark:text-red-400 dark:hover:text-red-300')
                // ->class('px-4 py-2 text-sm font-medium text-white bg-red-500 border border-red-500 rounded-lg hover:bg-red-600 focus:ring-4 focus:ring-red-500 dark:bg-red-600 dark:border-red-600 dark:hover:bg-red-700 dark:focus:ring-red-800')
                ->dispatch('delete', ['user' => $row->id]),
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
