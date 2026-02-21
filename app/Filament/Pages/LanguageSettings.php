<?php

namespace App\Filament\Pages;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Pages\Page;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use BackedEnum;
class LanguageSettings extends Page
{
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-language';


    protected string $view = 'filament.pages.language-settings';

    protected static ?string $title = null;

    protected static bool $shouldRegisterNavigation = false;

    public ?array $data = [];

    public static function getNavigationLabel(): string
    {
        return __('app.language_settings');
    }

    public function getTitle(): string
    {
        return __('app.language_settings');
    }

    public function mount(): void
    {
        $this->form->fill([
            'language_pref' => Auth::user()->language_pref ?? 'ar',
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make(__('app.language_preferences'))
                    ->description(__('app.language_preferences_description'))
                    ->schema([
                        Forms\Components\Select::make('language_pref')
                            ->label(__('app.preferred_language'))
                            ->options([
                                'ar' => __('app.arabic'),
                                'en' => __('app.english'),
                            ])
                            ->required()
                            ->live()
                            ->afterStateUpdated(function (string $state) {
                                $this->updateLanguage($state);
                            }),

                    ])
                    ->columns(1),
            ])
            ->statePath('data');
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label(__('app.save_settings'))
                ->submit('save'),
        ];
    }

    public function updateLanguage(string $language): void
    {
        Auth::user()->update([
            'language_pref' => $language,
        ]);

        app()->setLocale($language);
        session(['locale' => $language]);

        Notification::make()
            ->title(__('app.language_updated'))
            ->body(__('app.language_updated_message'))
            ->success()
            ->send();
        $this->js('window.location.reload()');
    }

    public function save(): void
    {
        $data = $this->form->getState();

        Auth::user()->update([
            'language_pref' => $data['language_pref'],
        ]);

        app()->setLocale($data['language_pref']);
        session(['locale' => $data['language_pref']]);

        Notification::make()
            ->title(__('app.settings_saved'))
            ->body(__('app.settings_saved_message'))
            ->success()
            ->send();

        $this->js('window.location.reload()');
    }
}
