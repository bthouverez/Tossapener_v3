<x-jet-form-section submit="updateInfo">
    <x-slot name="title">
        {{ __('Birthday notifications') }}
    </x-slot>

    <x-slot name="description">
        {{ __('Do not forget birthdays anymore and receive notifications by mail or sms of the branches you choose.') }}
    </x-slot>

    <x-slot name="form">
        <div class="col-span-6">Types de notifications désirées</div>
        <div class="flex col-span-6">
            <div class="col-span-6 sm:col-span-4 flex mr-6">
                <x-jet-input id="sms" type="checkbox" class="mr-2" wire:model.defer="sms"/>
                <x-jet-label for="sms" value="{{ __('SMS') }}"/>
            </div>

            <div class="col-span-6 sm:col-span-4 flex mr-6">
                <x-jet-input id="n_email" type="checkbox" class="mr-2" wire:model.defer="email"/>
                <x-jet-label for="n_email" value="{{ __('Email') }}"/>
            </div>
        </div>

        <div class="col-span-6">Branches souhaitées</div>
        <div class="flex col-span-6">
            <div class="col-span-6 sm:col-span-4 flex mr-6">
                <x-jet-input id="atuyer" type="checkbox" class="mr-2" wire:model.defer="atuyer"/>
                <x-jet-label for="atuyer" value="{{ __('Atuyer') }}"/>
            </div>


            <div class="col-span-6 sm:col-span-4 flex mr-6">
                <x-jet-input id="dhers" type="checkbox" class="mr-2" wire:model.defer="dhers"/>
                <x-jet-label for="dhers" value="{{ __('Dhers') }}"/>
            </div>


            <div class="col-span-6 sm:col-span-4 flex mr-6">
                <x-jet-input id="guigard" type="checkbox" class="mr-2" wire:model.defer="guigard"/>
                <x-jet-label for="guigard" value="{{ __('Guigard') }}"/>
            </div>


            <div class="col-span-6 sm:col-span-4 flex mr-6">
                <x-jet-input id="paulandre" type="checkbox" class="mr-2" wire:model.defer="paulandre"/>
                <x-jet-label for="paulandre" value="{{ __('Paul-André') }}"/>
            </div>

            <div class="col-span-6 sm:col-span-4 flex mr-6">
                <x-jet-input id="henri" type="checkbox" class="mr-2" wire:model.defer="henri"/>
                <x-jet-label for="henri" value="{{ __('Henri') }}"/>
            </div>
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
