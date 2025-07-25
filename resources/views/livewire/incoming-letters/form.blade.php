<form action="" wire:submit="submit" class="space-y-6" enctype="multipart/form-data">
    <flux:fieldset>

        <flux:legend>{{ $form_type }} Incoming Letter</flux:legend>
    
        <div class="space-y-6">
            <x-filepond::upload wire:model="form.file_path" />
            <div class="grid grid-cols-2 gap-x-4 gap-y-6">
                {{-- <flux:input wire:model="form.file_path" type="file" label="Letter File"/> --}}
                <flux:input wire:model="form.letter_number" label="Letter Number" placeholder="12345" class="max-w-sm" />
                <flux:input wire:model="form.subject" label="Subject" placeholder="Subject of the letter" class="max-w-sm" />
                <flux:input wire:model="form.origin" label="Origin" placeholder="City, Country" class="max-w-sm" />
                <flux:input wire:model="form.received_date" type="date" label="Received Date" class="max-w-sm" />
                <flux:input wire:model="form.letter_date" type="date" label="Letter Date" class="max-w-sm" />
            </div>
        </div>

        <div class="flex items-center justify-center mt-4 gap-x-4">
            <flux:link href="{{ route('incoming-letters.index') }}" wire:navigate>Back</flux:link>
            <flux:button type="submit" class="bg-blue-500 text-white hover:bg-blue-600">Submit</flux:button>
        </div>

    </flux:fieldset>
</form>
