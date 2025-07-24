<x-layouts.app :title="__('Incoming Letters')">
    <flux:link href="{{ route('incoming-letters.create') }}" wire:navigate>Create</flux:link>
    <livewire:incoming-letters.table />
</x-layouts.app>
