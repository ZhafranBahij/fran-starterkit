<x-layouts.app :title="__('User')">
    <div class="flex 
    h-full w-full flex-1 flex-col gap-4 rounded-xl">
        <livewire:users.edit :user="$user"/>
    </div>
</x-layouts.app>
