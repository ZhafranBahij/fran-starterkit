<x-layouts.app :title="__('Master Letters')">
    <div class="flex 
    h-full w-full flex-1 flex-col gap-4 rounded-xl">
        <livewire:master-letters.edit :masterLetter="$masterLetter" />
    </div>
</x-layouts.app>
