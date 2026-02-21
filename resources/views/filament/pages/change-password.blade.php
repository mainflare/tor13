<x-filament-panels::page>
    <form wire:submit="updatePassword" class="space-y-6">
        {{ $this->form }}
        <x-filament::button type="submit">
            {{ __('app.change_password_title') }}
        </x-filament::button>
    </form>

    <x-filament-actions::modals />
</x-filament-panels::page>
