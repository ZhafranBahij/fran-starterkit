<x-layouts.app :title="__('Roles')">
    <flux:link href="{{ route('roles.create') }}" wire:navigate>Create</flux:link>
    <livewire:roles.table />
</x-layouts.app>
