<?php

namespace App\Providers\Filament;

use App\Http\Middleware\SetLocale;
use Filament\Actions\Action;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Support\Enums\Width;
use Filament\Support\Facades\FilamentColor;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {

        FilamentColor::register([
            'secondary' => Color::Indigo,
        ]);

        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->colors([
                'primary' => Color::Teal,
                'secondary' => Color::Indigo,
            ])
            ->font('Inter')
            ->favicon(asset('favicon.ico'))
            ->brandName(fn () => app()->getLocale() === 'ar' ? config('app.name_ar') : config('app.name'))
            ->sidebarCollapsibleOnDesktop()
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                Pages\Dashboard::class,
                \App\Filament\Pages\ChangePassword::class,
                \App\Filament\Pages\LanguageSettings::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->widgets([
                \App\Filament\Widgets\StatsSettingsWidget::class,
                \App\Filament\Widgets\CustomStatsChart::class,
                \App\Filament\Widgets\ToursByCategoryChart::class,
                \App\Filament\Widgets\RecentChangesChart::class,
            ])
            ->maxContentWidth(Width::Full)
            ->userMenuItems([
                'language' => Action::make('language')
                    ->label(fn () => __('app.language_menu'))
                    ->url(fn () => route('filament.admin.pages.language-settings'))
                    ->icon('heroicon-o-language')
                    ->openUrlInNewTab(false),
                'password' => Action::make('password')
                    ->label(fn () => __('app.change_password'))
                    ->url(fn () => route('filament.admin.pages.change-password'))
                    ->icon('heroicon-o-key'),
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
                SetLocale::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
