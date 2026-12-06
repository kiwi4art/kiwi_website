<?php
namespace App\Filament\Resources\PortfolioClients;

use App\Filament\Resources\PortfolioClients\Pages\ManagePortfolioClients;
use App\Models\PortfolioClient;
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

class PortfolioClientResource extends Resource
{
    protected static ?string $model = PortfolioClient::class;
    protected static ?string $navigationLabel = 'الزبائن والآراء';
    protected static ?string $pluralModelLabel = 'الزبائن والآراء';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->label('اسم العلامة أو الزبون')->required()->maxLength(180), self::upload('logo','الشعار'),
            TextInput::make('person')->label('اسم صاحب الرأي')->maxLength(120), self::upload('portrait','صورة صاحب الرأي'),
            Textarea::make('quote')->label('الرأي المعتمد حرفياً')->maxLength(900)->columnSpanFull(),
            TextInput::make('consent_reference')->label('مرجع الموافقة المكتوبة (داخلي فقط)')->requiredIf('published',true)->maxLength(230),
            DateTimePicker::make('consented_at')->label('تاريخ الموافقة المكتوبة')->maxDate(now())->requiredIf('published',true),
            Toggle::make('published')->label('منشور بعد توثيق الموافقة'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([TextColumn::make('name')->label('الزبون')->searchable(), IconColumn::make('published')->label('منشور')->boolean(), TextColumn::make('consented_at')->label('تاريخ الموافقة')->date()])
            ->defaultSort('id')
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array { return ['index' => ManagePortfolioClients::route('/')]; }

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
