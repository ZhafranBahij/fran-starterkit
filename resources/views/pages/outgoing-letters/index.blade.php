<x-layouts.app :title="__('Outgoing Letters')">
    <flux:link href="{{ route('outgoing-letters.create') }}" wire:navigate>Create</flux:link>
    <livewire:outgoing-letters.table />
</x-layouts.app>
