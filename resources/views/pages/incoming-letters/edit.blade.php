<x-layouts.app :title="__('Incoming Letters')">
    <div class="flex 
    h-full w-full flex-1 flex-col gap-4 rounded-xl">
        <livewire:incoming-letters.edit :incomingLetter="$incomingLetter"/>
    </div>
</x-layouts.app>
