<?php
namespace App\Filament\Resources\PortfolioPacks;

use App\Filament\Resources\PortfolioPacks\Pages\ManagePortfolioPacks;
use App\Models\PortfolioPack;
use App\Services\PortfolioImage;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\{DateTimePicker,FileUpload,Repeater,Select,Textarea,TextInput,Toggle};
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\{IconColumn,ImageColumn,TextColumn};
use Filament\Tables\Filters\{SelectFilter,TernaryFilter};
use Filament\Tables\Table;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class PortfolioPackResource extends Resource
{
    protected static ?string $model = PortfolioPack::class;
    protected static ?string $navigationLabel = 'الباقات';
    protected static ?string $pluralModelLabel = 'الباقات';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            self::slug(), TextInput::make('name')->label('عنوان الباقة')->required()->maxLength(150),
            TextInput::make('description')->label('الوصف المختصر')->required()->maxLength(220),
            TextInput::make('duration')->label('المدة (اختياري)')->maxLength(150),
            Textarea::make('items')->label('بنود الباقة؛ بند بكل سطر')->required()->maxLength(2000)->columnSpanFull(),
            self::position(), Toggle::make('published')->label('منشور'), Toggle::make('recommended')->label('موصى بها'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([TextColumn::make('name')->label('عنوان الباقة')->searchable(), IconColumn::make('published')->label('منشور')->boolean(),IconColumn::make('recommended')->label('موصى بها')->boolean()])
            ->reorderable('position')->defaultSort('position')
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array { return ['index' => ManagePortfolioPacks::route('/')]; }

    protected static function slug(): TextInput
    {
        return TextInput::make('slug')->label('معرّف الرابط')->required()->regex('/^[a-z0-9]+(?:-[a-z0-9]+)*$/D')->maxLength(80)->unique(ignoreRecord:true);
    }

    protected static function position(): TextInput
    {
        return TextInput::make('position')->label('الترتيب')->integer()->minValue(0)->default(0)->required();
    }

    protected static function upload(string $key, string $label): FileUpload
    {
        return FileUpload::make($key)->label($label)->disk('public')->directory('portfolio')->image()
            ->acceptedFileTypes(['image/jpeg','image/png','image/webp'])->maxSize(6144)
            ->saveUploadedFileUsing(fn (TemporaryUploadedFile $file): string => PortfolioImage::store($file,$key));
    }
}
