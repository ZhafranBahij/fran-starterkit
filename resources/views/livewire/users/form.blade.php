<form action="" wire:submit="submit" class="space-y-6" enctype="multipart/form-data">
    <flux:fieldset>

        <flux:legend>{{ $form_type }} User</flux:legend>

        <div class="space-y-6">


            <div class="">
                <label for="photo_profile">Profile Photo</label>
                <x-filepond::upload wire:model="form.photo_profile" />
            </div>

            <div class="grid grid-cols-2 gap-x-4 gap-y-6">
                <flux:input wire:model="form.name" label="Name" placeholder="admin" class="max-w-sm" />
                <flux:input wire:model="form.email" label="Email" placeholder="admin" class="max-w-sm" />
            </div>

            <div class="grid grid-cols-4 gap-x-4 gap-y-6">
                @foreach ($this->form->roles() as $item)
                    <flux:checkbox wire:model="form.roles" value="{{ $item }}" label="{{ $item }}" />
                @endforeach
            </div>
        </div>

        <div class="flex items-center justify-center mt-4 gap-x-4">
            <flux:link href="{{ route('users.index') }}" wire:navigate>Back</flux:link>
            <flux:button type="submit" class="bg-blue-500 text-white hover:bg-blue-600">Submit</flux:button>
        </div>

    </flux:fieldset>
</form>
