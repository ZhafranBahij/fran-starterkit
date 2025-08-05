<x-layouts.app :title="__('Master Letters')">
    <flux:link href="{{ route('master-letters.create') }}" wire:navigate>Create</flux:link>
    <livewire:master-letters.table />
</x-layouts.app>
