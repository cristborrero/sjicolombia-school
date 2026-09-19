<?php

namespace App\Filament\Resources;

use App\Filament\Resources\HeroSlideResource\Pages;
use App\Models\HeroSlide;
use App\Services\ImageOptimizationService;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class HeroSlideResource extends Resource
{
    protected static ?string $model = HeroSlide::class;

    protected static ?string $modelLabel          = 'Slide del Hero';
    protected static ?string $pluralModelLabel    = 'Slides del Hero';
    protected static ?string $navigationLabel     = 'Hero Slider';
    protected static ?string $navigationGroup     = 'Contenido';
    protected static ?string $navigationIcon      = 'heroicon-o-photo';
    protected static ?int    $navigationSort      = 10;

    // ── Form ──────────────────────────────────────────────

    public static function form(Form $form): Form
    {
        return $form->schema([

            Forms\Components\Section::make('Imagen y Tiempo')
                ->description('La imagen se convierte automáticamente a WebP para mayor rendimiento.')
                ->columns(2)
                ->schema([
                    Forms\Components\FileUpload::make('image_path')
                        ->label('Imagen del Banner')
                        ->image()
                        ->disk('public')
                        ->directory('hero/raw')
                        ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                        ->maxSize(8192)     // 8 MB
                        ->imageResizeMode('contain')
                        ->imagePreviewHeight('160')
                        ->helperText('JPEG, PNG o WebP · Máx. 8 MB · Se optimizará a WebP automáticamente.')
                        ->required()
                        ->saveUploadedFileUsing(function ($file) {
                            /** @var \Illuminate\Http\UploadedFile $file */
                            $rawPath = $file->store('hero/raw', 'public');

                            return app(ImageOptimizationService::class)
                                ->optimiseHeroImage($rawPath);
                        })
                        ->columnSpan(1),

                    Forms\Components\Group::make([
                        Forms\Components\TextInput::make('image_alt')
                            ->label('Texto alternativo (accesibilidad)')
                            ->required()
                            ->maxLength(180)
                            ->helperText('Describe la imagen para lectores de pantalla.'),

                        Forms\Components\TextInput::make('display_seconds')
                            ->label('Segundos en pantalla')
                            ->numeric()
                            ->minValue(4)
                            ->maxValue(20)
                            ->default(6)
                            ->suffix('seg')
                            ->required()
                            ->helperText('Entre 4 y 20 segundos.'),
                    ])->columnSpan(1),
                ]),

            Forms\Components\Section::make('Contenido del Slide')
                ->description('Deja en blanco los campos que no necesites para este banner.')
                ->columns(2)
                ->schema([
                    Forms\Components\TextInput::make('eyebrow')
                        ->label('Eyebrow (texto pequeño superior)')
                        ->maxLength(80)
                        ->placeholder('Inscripciones Abiertas')
                        ->helperText('Aparece sobre el título en dorado con mayúsculas.')
                        ->columnSpan(2),

                    Forms\Components\TextInput::make('title')
                        ->label('Título Principal')
                        ->required()
                        ->maxLength(120)
                        ->columnSpan(2),

                    Forms\Components\TextInput::make('title_highlight')
                        ->label('Parte del título en dorado')
                        ->maxLength(80)
                        ->placeholder('Práctica Real')
                        ->helperText('Este fragmento aparecerá resaltado en dorado dentro del título.')
                        ->columnSpan(2),

                    Forms\Components\Textarea::make('paragraph')
                        ->label('Párrafo descriptivo')
                        ->maxLength(320)
                        ->rows(3)
                        ->columnSpan(2),
                ]),

            Forms\Components\Section::make('Botones')
                ->description('Un botón mínimo se recomienda. Si el label queda vacío, el botón no se muestra.')
                ->columns(2)
                ->schema([
                    // Button 1
                    Forms\Components\Fieldset::make('Botón Primario')
                        ->schema([
                            Forms\Components\TextInput::make('btn1_label')
                                ->label('Texto')
                                ->maxLength(60)
                                ->placeholder('Ver Cursos Disponibles'),
                            Forms\Components\TextInput::make('btn1_url')
                                ->label('Enlace (URL)')
                                ->url()
                                ->placeholder('https://escuela.sjicolombia.com/cursos'),
                            Forms\Components\Select::make('btn1_style')
                                ->label('Estilo')
                                ->options([
                                    'gold'    => 'Dorado (primario)',
                                    'outline' => 'Contorno (secundario)',
                                ])
                                ->default('gold'),
                        ])->columns(3),

                    // Button 2
                    Forms\Components\Fieldset::make('Botón Secundario')
                        ->schema([
                            Forms\Components\TextInput::make('btn2_label')
                                ->label('Texto')
                                ->maxLength(60)
                                ->placeholder('Verificar Certificado'),
                            Forms\Components\TextInput::make('btn2_url')
                                ->label('Enlace (URL)')
                                ->url()
                                ->placeholder('https://escuela.sjicolombia.com/verificar'),
                            Forms\Components\Select::make('btn2_style')
                                ->label('Estilo')
                                ->options([
                                    'gold'    => 'Dorado (primario)',
                                    'outline' => 'Contorno (secundario)',
                                ])
                                ->default('outline'),
                        ])->columns(3),
                ]),

            Forms\Components\Section::make('Visibilidad y Filtros')
                ->description('Controles de visibilidad del texto y filtro Navy para este banner.')
                ->columns(2)
                ->schema([
                    Forms\Components\Toggle::make('show_text_overlay')
                        ->label('Mostrar texto sobre el banner')
                        ->helperText('Desactiva para mostrar la imagen limpia sin eyebrow, título, párrafo ni botones.')
                        ->default(true),

                    Forms\Components\Select::make('overlay_opacity')
                        ->label('Intensidad del Navy para este banner')
                        ->options([
                            null => 'Heredar ajuste global (recomendado)',
                            0    => '0% — Sin filtro (Imagen limpia y 100% visible)',
                            15   => '15% — Ultra suave (Detalles máximos)',
                            25   => '25% — Suave',
                            35   => '35% — Equilibrado',
                            50   => '50% — Moderado',
                            65   => '65% — Oscuro',
                            80   => '80% — Muy oscuro',
                        ])
                        ->placeholder('Heredar ajuste global')
                        ->helperText('Déjalo en blanco para usar la intensidad definida en Ajustes del Hero.'),

                    Forms\Components\Toggle::make('is_active')
                        ->label('Slide activo')
                        ->helperText('Los slides inactivos no aparecen en el sitio.')
                        ->default(true),

                    Forms\Components\TextInput::make('sort_order')
                        ->label('Orden')
                        ->numeric()
                        ->default(0)
                        ->helperText('Número menor = aparece primero.'),
                ]),
        ]);
    }

    // ── Table ─────────────────────────────────────────────

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image_url')
                    ->label('Vista Previa')
                    ->height(44)
                    ->width(70)
                    ->extraImgAttributes(['class' => 'object-cover rounded']),

                Tables\Columns\TextColumn::make('eyebrow')
                    ->label('Eyebrow')
                    ->limit(30)
                    ->placeholder('—')
                    ->searchable(),

                Tables\Columns\TextColumn::make('title')
                    ->label('Título')
                    ->limit(50)
                    ->searchable(),

                Tables\Columns\TextColumn::make('display_seconds')
                    ->label('Tiempo')
                    ->suffix(' seg')
                    ->sortable(),

                Tables\Columns\IconColumn::make('show_text_overlay')
                    ->label('Texto')
                    ->boolean()
                    ->trueIcon('heroicon-o-eye')
                    ->falseIcon('heroicon-o-eye-slash'),

                Tables\Columns\IconColumn::make('show_logo')
                    ->label('Logo')
                    ->boolean()
                    ->trueIcon('heroicon-o-eye')
                    ->falseIcon('heroicon-o-eye-slash'),

                Tables\Columns\ToggleColumn::make('is_active')
                    ->label('Activo'),

                Tables\Columns\TextColumn::make('sort_order')
                    ->label('Orden')
                    ->sortable(),
            ])
            ->defaultSort('sort_order', 'asc')
            ->reorderable('sort_order')
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')->label('Estado'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\ReplicateAction::make()
                    ->label('Duplicar')
                    ->beforeReplicaSaved(function (HeroSlide $replica) {
                        $replica->is_active  = false;
                        $replica->sort_order = $replica->sort_order + 1;
                    }),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    // ── Pages ─────────────────────────────────────────────

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListHeroSlides::route('/'),
            'create' => Pages\CreateHeroSlide::route('/create'),
            'edit'   => Pages\EditHeroSlide::route('/{record}/edit'),
        ];
    }
}
