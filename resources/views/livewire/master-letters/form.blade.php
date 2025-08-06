<form action="" wire:submit="submit" class="space-y-6" enctype="multipart/form-data">
    <flux:fieldset>

        <flux:legend>{{ $form_type }} Master Letter</flux:legend>

        <div class="space-y-6">
            <x-filepond::upload wire:model="form.file" />
            <flux:error name="form.file" />

            <flux:select wire:model="form.type" label="Letter Type" placeholder="Choose letter type...">
                <flux:select.option>incoming</flux:select.option>
                <flux:select.option>outgoing</flux:select.option>
            </flux:select>


            <div class="grid grid-cols-2 gap-x-4 gap-y-6">

                <flux:input wire:model="form.letter_number" label="Letter Number" placeholder="12345"
                    class="max-w-sm" />

                <flux:input wire:model="form.subject" label="Subject" placeholder="Subject of the letter"
                    class="max-w-sm" />

                <flux:input wire:model="form.origin" label="Origin" placeholder="City, Country" class="max-w-sm" />

                <flux:input wire:model="form.received_date" type="date" label="Received Date" class="max-w-sm" />

                <flux:input wire:model="form.letter_date" type="date" label="Letter Date" class="max-w-sm" />

                <flux:input wire:model="form.company_name" label="Company Name" placeholder="Company Name"
                    class="max-w-sm" />

                <flux:input wire:model="form.company_address" label="Company Address" placeholder="Company Address"
                    class="max-w-sm" />

                <flux:input wire:model="form.sender_name" label="Sender Name" placeholder="Sender Name"
                    class="max-w-sm" />

                <flux:input wire:model="form.sender_position" label="Sender Position" placeholder="Sender Position"
                    class="max-w-sm" />

                <flux:input wire:model="form.destination" label="Destination" placeholder="Destination"
                    class="max-w-sm" />

                <flux:input wire:model="form.type" label="Type" placeholder="Type" class="max-w-sm" />

            </div>

            <div class="grid gap-x-4 gap-y-6">
                <flux:textarea wire:model="form.summary" label="Summary"
                    placeholder="No lettuce, tomato, or onion..." />

                <flux:textarea wire:model="form.comment" label="Comment"
                    placeholder="This letter is important for our company." />
            </div>

        </div>

        <div class="flex items-center
                    justify-center mt-4 gap-x-4">
            <flux:link href="{{ route('master-letters.index') }}" wire:navigate>Back</flux:link>
            <flux:button type="submit" class="bg-blue-500 text-white hover:bg-blue-600">Submit</flux:button>
        </div>

    </flux:fieldset>
</form>
