<x-filament-panels::page>
    <form wire:submit="save" class="space-y-6">
        {{ $this->form }}
    </form>

    <x-filament-actions::modals />
</x-filament-panels::page>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const locale = '{{ app()->getLocale() }}';
        const direction = locale === 'ar' ? 'rtl' : 'ltr';
        document.documentElement.setAttribute('dir', direction);
        document.documentElement.setAttribute('lang', locale);

        // Load RTL CSS for Arabic
        if (locale === 'ar') {
            const link = document.createElement('link');
            link.rel = 'stylesheet';
            link.href = '{{ asset('css/rtl.css') }}';
            document.head.appendChild(link);
        }
    });
</script>
