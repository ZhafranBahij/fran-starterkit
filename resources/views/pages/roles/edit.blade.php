<x-layouts.app :title="__('Roles')">
    <div class="flex 
    h-full w-full flex-1 flex-col gap-4 rounded-xl">
        <livewire:roles.edit :role="$role"/>
    </div>
</x-layouts.app>
