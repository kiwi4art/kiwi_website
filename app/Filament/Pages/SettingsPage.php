<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Alignment;
use BackedEnum;
use UnitEnum;

class SettingsPage extends Page
{
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static string|UnitEnum|null $navigationGroup = null;

    protected static ?string $navigationLabel = null;

    protected static ?string $title = null;

    protected string $view = 'filament.pages.settings-page';

    public ?array $data = [];

    protected ?Setting $setting = null;

    public function mount(): void
    {
        $this->setting = Setting::first();

        if (! $this->setting) {
            $this->setting = Setting::create([
                'title' => config('app.name'),
                'description' => '',
                'phone_number' => '',
                'email' => '',
                'address' => '',
            ]);
        }

        $this->form->fill($this->setting->attributesToArray());
    }

    protected function getSetting(): Setting
    {
        return $this->setting ?? Setting::firstOrFail();
    }

    public function defaultForm(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->model($this->getSetting());
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make(__('filament.settings.basic'))
                    ->schema([
                        TextInput::make('title')
                            ->label(__('filament.settings.title'))
                            ->required()
                            ->maxLength(255),
                        TextInput::make('description')
                            ->label(__('filament.settings.description'))
                            ->maxLength(255),
                        TextInput::make('phone_number')
                            ->label(__('filament.settings.phone_number'))
                            ->tel()
                            ->maxLength(255),
                        TextInput::make('email')
                            ->label(__('filament.settings.email'))
                            ->email()
                            ->maxLength(255),
                        TextInput::make('address')
                            ->label(__('filament.settings.address'))
                            ->maxLength(255),
                    ])
                    ->columns(1),
                Section::make(__('filament.settings.social'))
                    ->schema([
                        TextInput::make('facebook_url')
                            ->label(__('filament.settings.facebook_url'))
                            ->url()
                            ->maxLength(255),
                        TextInput::make('instagram_url')
                            ->label(__('filament.settings.instagram_url'))
                            ->url()
                            ->maxLength(255),
                        TextInput::make('x_url')
                            ->label(__('filament.settings.x_url'))
                            ->url()
                            ->maxLength(255),
                        TextInput::make('linkedin_url')
                            ->label(__('filament.settings.linkedin_url'))
                            ->url()
                            ->maxLength(255),
                    ])
                    ->columns(1)
                    ->collapsible(),
                Section::make(__('filament.settings.sections'))
                    ->schema([
                        TextInput::make('services_section_text')
                            ->label(__('filament.settings.services_section_text'))
                            ->maxLength(255),
                        TextInput::make('team_section_text')
                            ->label(__('filament.settings.team_section_text'))
                            ->maxLength(255),
                        TextInput::make('testimonials_section_text')
                            ->label(__('filament.settings.testimonials_section_text'))
                            ->maxLength(255),
                        TextInput::make('contact_section_text')
                            ->label(__('filament.settings.contact_section_text'))
                            ->maxLength(255),
                    ])
                    ->columns(1)
                    ->collapsible(),
                Section::make(__('filament.settings.map'))
                    ->schema([
                        TextInput::make('google_map_url')
                            ->label(__('filament.settings.google_map_url'))
                            ->url()
                            ->columnSpanFull(),
                    ])
                    ->collapsible(),
            ]);
    }

    public function content(Schema $schema): Schema
    {
        return $schema
            ->components([
                Form::make([EmbeddedSchema::make('form')])
                    ->id('form')
                    ->livewireSubmitHandler('save')
                    ->footer([
                        Actions::make($this->getFormActions())
                            ->alignment(Alignment::Start)
                            ->key('form-actions'),
                    ]),
            ]);
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label(__('filament.actions.save'))
                ->submit('save')
                ->keyBindings(['mod+s']),
        ];
    }

    public function save(): void
    {
        $data = $this->form->getState();
        $this->getSetting()->update($data);

        Notification::make()
            ->success()
            ->title(__('filament.settings.saved'))
            ->send();
    }

    public static function getNavigationGroup(): ?string
    {
        return __('filament.nav.content');
    }

    public static function getNavigationLabel(): string
    {
        return __('filament.settings.label');
    }

    public function getTitle(): string|\Illuminate\Contracts\Support\Htmlable
    {
        return __('filament.settings.label');
    }
}
