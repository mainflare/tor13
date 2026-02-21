<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Notifications\Notification;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Actions\Action;
use UnitEnum;
use BackedEnum;

class ChangePassword extends Page
{
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-key';

    protected string $view = 'filament.pages.change-password';

    protected static ?string $title = null;

    protected static bool $shouldRegisterNavigation = false;

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill();
    }

    public function getTitle(): string
    {
        return __('app.change_password_title');
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make(__('app.change_password_title'))
                    ->description(__('app.change_password_description'))
                    ->schema([
                        TextInput::make('current_password')
                            ->label(__('app.current_password'))
                            ->password()
                            ->required(),

                        TextInput::make('new_password')
                            ->label(__('app.new_password'))
                            ->password()
                            ->required()
                            ->rules([
                                'required',
                                'confirmed',
                                Password::min(8)
                                    ->letters()
                                    ->mixedCase()
                                    ->numbers()
                                    ->symbols(),
                            ])
                            ->helperText(__('app.password_requirements')),

                        TextInput::make('new_password_confirmation')
                            ->label(__('app.confirm_password'))
                            ->password()
                            ->required()
                            ->dehydrated(false)
                            ->same('new_password'),
                    ])
                    ->columns(1),
            ])
            ->statePath('data');
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('updatePassword')
                ->label(__('app.update_password'))
                ->submit('updatePassword'),
        ];
    }

    public function updatePassword(): void
    {
        $data = $this->form->getState();

        if (!Hash::check($data['current_password'] ?? '', Auth::user()->password)) {
            Notification::make()
                ->title(__('app.current_password_incorrect'))
                ->danger()
                ->send();

            return;
        }

        Auth::user()->update([
            'password' => Hash::make($data['new_password']),
        ]);
        $this->reset('data');
        $this->form->fill();

        Notification::make()
            ->title(__('app.password_updated'))
            ->success()
            ->send();
    }
}
