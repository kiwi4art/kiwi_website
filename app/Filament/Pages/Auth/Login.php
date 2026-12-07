<?php

namespace App\Filament\Pages\Auth;

use Filament\Auth\Pages\Login as BaseLogin;
use Filament\Forms\Components\TextInput;
use Illuminate\Contracts\Support\Htmlable;
use Filament\Schemas\Components\Component;
use Illuminate\Validation\ValidationException;
use SensitiveParameter;

class Login extends BaseLogin
{
    // Filament's base login already allows 5 attempts per minute per IP (rateLimit(5)).

    public function getTitle(): string | Htmlable
    {
        return 'دخول الإدارة';
    }

    public function getHeading(): string | Htmlable | null
    {
        return 'دخول الإدارة';
    }

    protected function getEmailFormComponent(): Component
    {
        return TextInput::make('username')
            ->label(__('filament.auth.username'))
            ->required()
            ->autocomplete('username')
            ->autofocus();
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function getCredentialsFromFormData(#[SensitiveParameter] array $data): array
    {
        return [
            'username' => $data['username'],
            'password' => $data['password'],
        ];
    }

    protected function throwFailureValidationException(): never
    {
        throw ValidationException::withMessages([
            'data.username' => __('filament.auth.login_failed'),
        ]);
    }
}
