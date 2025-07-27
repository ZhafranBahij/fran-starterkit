<x-layouts.app :title="__('Permissions')">
    <flux:link href="{{ route('permissions.create') }}" wire:navigate>Create</flux:link>
    <livewire:permissions.table />
</x-layouts.app>
