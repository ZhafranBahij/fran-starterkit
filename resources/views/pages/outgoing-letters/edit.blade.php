<x-layouts.app :title="__('Outgoing Letters')">
    <div class="flex 
    h-full w-full flex-1 flex-col gap-4 rounded-xl">
        <livewire:outgoing-letters.edit :outgoingLetter="$outgoingLetter"/>
    </div>
</x-layouts.app>
