<form action="" wire:submit="submit" class="space-y-6" enctype="multipart/form-data">
    <flux:fieldset>

        <flux:legend>{{ $form_type }} Permission</flux:legend>
    
        <div class="space-y-6">

            <div class="grid grid-cols-2 gap-x-4 gap-y-6">
                <flux:input wire:model="form.name" label="Name" placeholder="view everything" class="max-w-sm" />
            </div>
        </div>

        <div class="flex items-center justify-center mt-4 gap-x-4">
            <flux:link href="{{ route('permissions.index') }}" wire:navigate>Back</flux:link>
            <flux:button type="submit" class="bg-blue-500 text-white hover:bg-blue-600">Submit</flux:button>
        </div>

    </flux:fieldset>
</form>
