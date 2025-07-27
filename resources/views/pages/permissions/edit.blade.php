<x-layouts.app :title="__('Permissions')">
    <div class="flex 
    h-full w-full flex-1 flex-col gap-4 rounded-xl">
        {{-- @dd($permission) --}}
        <livewire:permissions.edit :permission="$permission"/>
    </div>
</x-layouts.app>
