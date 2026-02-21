<x-filament-panels::page>
    <div class="grid gap-6">
        <x-filament::section>
            <x-slot name="heading">
                Sitemap Status
            </x-slot>

            <div class="grid gap-4">
                @if ($lastGenerated)
                    <div class="flex items-center gap-2">
                        <x-heroicon-o-check-circle class="w-5 h-5 text-success-500" />
                        <span>Last generated: <strong>{{ $lastGenerated }}</strong></span>
                    </div>
                    <div>
                        <a href="{{ $sitemapUrl }}" target="_blank" class="text-primary-600 hover:underline">
                            {{ $sitemapUrl }}
                        </a>
                    </div>
                @else
                    <div class="flex items-center gap-2">
                        <x-heroicon-o-x-circle class="w-5 h-5 text-danger-500" />
                        <span>Sitemap has not been generated yet.</span>
                    </div>
                @endif
            </div>
        </x-filament::section>

        @if ($sitemapContent)
            <x-filament::section>
                <x-slot name="heading">
                    Sitemap Preview (First 2000 chars)
                </x-slot>

                <pre
                    class="p-4 overflow-x-auto text-xs bg-gray-100 rounded-lg dark:bg-gray-900 text-gray-950 dark:text-white font-mono">
{{ $sitemapContent }}
                </pre>
            </x-filament::section>
        @endif
    </div>
</x-filament-panels::page>
