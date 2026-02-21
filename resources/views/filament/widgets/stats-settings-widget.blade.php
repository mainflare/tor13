<div>
    <x-filament::modal id="stats-settings-modal" width="md">
        <x-slot name="trigger">
            <x-filament::icon-button icon="heroicon-m-cog"
                label="{{ __('filament.widgets.settings.widget_settings') }}" />
        </x-slot>

        <x-slot name="heading">
            {{ __('filament.widgets.settings.widget_settings') }}
        </x-slot>

        <x-filament::section>
            <x-slot name="heading">{{ __('filament.widgets.settings.period') }}</x-slot>

            <div class="grid grid-cols-2 gap-x-4 gap-y-8">
                @foreach ($periods as $value => $label)
                    {{-- dispatch browser event and call Livewire asynchronously for instant UI update --}}
                    <x-filament::button size="sm" color="{{ $currentPeriod == $value ? 'primary' : 'gray' }}" x-data
                        x-on:click="$dispatch('periodUpdated', { period: '{{ $value }}' }); $wire.call('updateStats', 'period', '{{ $value }}')"
                        class="w-full py-3 flex items-center justify-center leading-tight">
                        {{ $label }}
                    </x-filament::button>
                @endforeach
            </div>
        </x-filament::section>

        <x-filament::section>
            <x-slot name="heading">{{ __('filament.widgets.settings.chart_type') }}</x-slot>

            <div class="grid grid-cols-2 gap-x-4 gap-y-8">
                @foreach ($chartTypes as $value => $label)
                    {{-- dispatch browser event and call Livewire asynchronously for instant UI update --}}
                    <x-filament::button size="sm" color="{{ $currentChartType === $value ? 'primary' : 'gray' }}"
                        x-data
                        x-on:click="$dispatch('chartTypeUpdated', { chartType: '{{ $value }}' }); $wire.call('updateStats', 'chart_type', '{{ $value }}')"
                        class="w-full py-3 flex items-center justify-center leading-tight">
                        {{ $label }}
                    </x-filament::button>
                @endforeach
            </div>
        </x-filament::section>

        <x-slot name="footerActions">
            <x-filament::button wire:click="saveAndClose" color="primary">
                {{ __('app.save') }}
            </x-filament::button>
        </x-slot>
    </x-filament::modal>
</div>
