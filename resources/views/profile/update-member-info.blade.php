<x-jet-form-section submit="updateInfo">
    <x-slot name="title">
        {{ __('Personal Information') }}
    </x-slot>

    <x-slot name="description">
        {{ __('Update information that will be displayed on the website. Keep it simple and concise.') }}
    </x-slot>

    <x-slot name="form">
        <div class="col-span-6 sm:col-span-4">
            <x-jet-label for="lastname" value="{{ __('Lastname') }}" />
            <x-jet-input id="lastname" type="text" class="mt-1 block w-full" wire:model.defer="state.lastname" autocomplete="state.lastname" />
            <x-jet-input-error for="lastname" class="mt-2" />
        </div>

        <div class="col-span-6 sm:col-span-4">
            <x-jet-label for="firstname" value="{{ __('Firstname') }}" />
            <x-jet-input id="firstname" type="text" class="mt-1 block w-full" wire:model.defer="state.firstname" autocomplete="state.firstname" />
            <x-jet-input-error for="firstname" class="mt-2" />
        </div>

        @if(Auth::user()->member->sex)
        <div class="col-span-6 sm:col-span-4">
            <x-jet-label for="maiden_name" value="{{ __('Maidenname') }}" />
            <x-jet-input id="maiden_name" type="text" class="mt-1 block w-full" wire:model.defer="state.maiden_name" autocomplete="state.maiden_name" />
            <x-jet-input-error for="maiden_name" class="mt-2" />
        </div>
        @endif

        <div class="col-span-6 sm:col-span-4">
            <x-jet-label for="birth_date" value="{{ __('Birthdate') }}" />
            <x-jet-input id="birth_date" type="date" class="mt-1 block w-full" wire:model.defer="state.birth_date" autocomplete="state.birth_date" />
            <x-jet-input-error for="birth_date" class="mt-2" />
        </div>

        <div class="col-span-6 sm:col-span-4">
            <x-jet-label for="work" value="{{ __('Work') }}" />
            <x-jet-input id="work" type="text" class="mt-1 block w-full" wire:model.defer="state.work" autocomplete="state.work" />
            <x-jet-input-error for="work" class="mt-2" />
        </div>

        <div class="col-span-6 sm:col-span-4">
            <x-jet-label for="address" value="{{ __('Address') }}" />
            <x-jet-input id="address" type="text" class="mt-1 block w-full" wire:model.defer="state.address" autocomplete="state.address" />
            <x-jet-input-error for="address" class="mt-2" />
        </div>

        <div class="col-span-6 sm:col-span-4">
            <x-jet-label for="phone" value="{{ __('Phone number') }}" />
            <x-jet-input id="phone" type="text" class="mt-1 block w-full" wire:model.defer="state.phone" autocomplete="state.phone" />
            <x-jet-input-error for="phone" class="mt-2" />
        </div>
    </x-slot>

    <x-slot name="actions">
        <x-jet-action-message class="mr-3" on="saved">
            {{ __('Saved.') }}
        </x-jet-action-message>

        <x-jet-button>
            {{ __('Save') }}
        </x-jet-button>
    </x-slot>
</x-jet-form-section>
