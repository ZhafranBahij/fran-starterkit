<x-layouts.app :title="__('users')">
    <flux:link href="{{ route('users.create') }}" wire:navigate>Create</flux:link>
    <livewire:users.table />
</x-layouts.app>
