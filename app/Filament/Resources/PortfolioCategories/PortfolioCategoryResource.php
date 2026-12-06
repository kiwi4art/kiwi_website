<?php
namespace App\Filament\Resources\PortfolioCategories;

use App\Filament\Resources\PortfolioCategories\Pages\ManagePortfolioCategories;
use App\Models\PortfolioCategory;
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

class PortfolioCategoryResource extends Resource
{
    protected static ?string $model = PortfolioCategory::class;
    protected static ?string $navigationLabel = 'تصنيفات الأعمال';
    protected static ?string $pluralModelLabel = 'التصنيفات';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            self::slug(), TextInput::make('name')->label('اسم التصنيف')->required()->maxLength(150),
            self::position(), Toggle::make('active')->label('ظاهر في الفلاتر'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([TextColumn::make('name')->label('التصنيف')->searchable(), TextColumn::make('slug')->label('المعرّف'), IconColumn::make('active')->label('ظاهر')->boolean()])
            ->reorderable('position')->defaultSort('position')
            ->recordActions([EditAction::make()]);
    }

    public static function getPages(): array { return ['index' => ManagePortfolioCategories::route('/')]; }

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
