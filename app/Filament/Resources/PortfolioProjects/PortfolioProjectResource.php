<?php
namespace App\Filament\Resources\PortfolioProjects;

use App\Filament\Resources\PortfolioProjects\Pages\ManagePortfolioProjects;
use App\Models\PortfolioProject;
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

class PortfolioProjectResource extends Resource
{
    protected static ?string $model = PortfolioProject::class;
    protected static ?string $navigationLabel = 'معرض الأعمال';
    protected static ?string $pluralModelLabel = 'المشاريع';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            self::slug(), TextInput::make('title')->label('العنوان')->required()->maxLength(220),
            Select::make('category_id')->label('التصنيف')->relationship('category','name')->searchable()->preload()->required(),
            Select::make('client_id')->label('الزبون')->relationship('client','name')->searchable()->preload(),
            Textarea::make('summary')->label('الوصف المختصر')->maxLength(800), self::upload('cover','الغلاف'),
            self::position(), Toggle::make('published')->label('منشور'), Toggle::make('featured')->label('مميّز'),
            Repeater::make('gallery')->label('معرض الصور')->maxItems(12)->defaultItems(0)->schema([
                self::upload('image','الصورة')->required(), self::video(), TextInput::make('label')->label('وصف الصورة')->maxLength(180)
            ])->columnSpanFull(),
            TextInput::make('year')->label('السنة')->numeric()->minValue(1900)->maxValue((int) date('Y') + 1),
            TextInput::make('services')->label('الخدمات')->maxLength(220),
            Textarea::make('challenge')->label('التحدي')->maxLength(2000), Textarea::make('result')->label('النتيجة الفعلية')->maxLength(2000),
            self::upload('before','صورة قبل'), self::upload('after','صورة بعد'),
            Repeater::make('sections')->label('فصول دراسة الحالة')->maxItems(12)->defaultItems(0)->schema([
                TextInput::make('title')->label('العنوان')->required()->maxLength(180), Textarea::make('text')->label('الوصف')->maxLength(3000),
                self::upload('images','الصور')->multiple()->maxFiles(8),
            ])->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([ImageColumn::make('cover')->label('الغلاف')->disk('public'), TextColumn::make('title')->label('المشروع')->searchable(),
            TextColumn::make('category.name')->label('التصنيف'), IconColumn::make('published')->label('منشور')->boolean(), IconColumn::make('featured')->label('مميّز')->boolean()])
            ->reorderable('position')->defaultSort('position')->filters([SelectFilter::make('category')->relationship('category','name')->label('التصنيف'), TernaryFilter::make('published')->label('حالة النشر')])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array { return ['index' => ManagePortfolioProjects::route('/')]; }

    protected static function slug(): TextInput
    {
        return TextInput::make('slug')->label('معرّف الرابط')->required()->regex('/^[a-z0-9]+(?:-[a-z0-9]+)*$/D')->maxLength(80)->unique(ignoreRecord:true);
    }

    protected static function position(): TextInput
    {
        return TextInput::make('position')->label('الترتيب')->integer()->minValue(0)->default(0)->required();
    }

    /** Optional MP4 shown instead of the image in the gallery; the image becomes its poster. */
    protected static function video(): FileUpload
    {
        return FileUpload::make('video')->label('فيديو (اختياري، MP4)')->disk('public')->directory('portfolio/videos')
            ->acceptedFileTypes(['video/mp4'])->maxSize(20480)
            ->getUploadedFileNameForStorageUsing(fn (TemporaryUploadedFile $file): string => (string) \Illuminate\Support\Str::uuid().'.mp4');
    }

    protected static function upload(string $key, string $label): FileUpload
    {
        return FileUpload::make($key)->label($label)->disk('public')->directory('portfolio')->image()
            ->acceptedFileTypes(['image/jpeg','image/png','image/webp'])->maxSize(6144)
            ->saveUploadedFileUsing(fn (TemporaryUploadedFile $file): string => PortfolioImage::store($file,$key));
    }
}
