<?php

namespace App\Filament\Pages;

use App\Models\HeroSetting;
use Filament\Forms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class ManageHeroSettings extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-adjustments-horizontal';
    protected static ?string $navigationLabel = 'Ajustes del Hero';
    protected static ?string $navigationGroup = 'Contenido';
    protected static ?int $navigationSort = 11;
    protected static ?string $title = 'Ajustes Globales del Hero Banner';

    protected static string $view = 'filament.pages.manage-hero-settings';

    public ?array $data = [];

    public function mount(): void
    {
        $setting = HeroSetting::current();
        $this->form->fill($setting->toArray());
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Espacio y Dimensiones Verticales')
                    ->description('Configura la altura vertical del banner para darle el espacio deseado y apreciar todos los detalles de la imagen.')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Select::make('banner_height')
                            ->label('Altura Vertical del Banner')
                            ->options([
                                'compact'    => 'Compacto (540px)',
                                'standard'   => 'Estándar (650px)',
                                'tall'       => 'Amplio (760px — Recomendado para apreciar detalles)',
                                'extra_tall' => 'Extra Amplio (880px)',
                                'fullscreen' => 'Pantalla Completa (100vh)',
                                'custom'     => 'Personalizado en píxeles',
                            ])
                            ->default('tall')
                            ->live()
                            ->required(),

                        Forms\Components\TextInput::make('custom_height_px')
                            ->label('Altura personalizada (píxeles)')
                            ->numeric()
                            ->minValue(400)
                            ->maxValue(1200)
                            ->suffix('px')
                            ->visible(fn (Forms\Get $get) => $get('banner_height') === 'custom')
                            ->required(fn (Forms\Get $get) => $get('banner_height') === 'custom')
                            ->helperText('Define entre 400 y 1200 px de altura.'),
                    ]),

                Forms\Components\Section::make('Filtro de Color Navy (Superposición sobre la Imagen)')
                    ->description('Ajusta qué tanto se aplica el color azul oscuro (Navy) sobre la imagen. Un valor suave (ej. 20%-35%) permite ver la imagen con claridad y detalle, manteniendo la legibilidad del texto.')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Select::make('overlay_opacity')
                            ->label('Intensidad del filtro Navy')
                            ->options([
                                0   => '0% — Sin filtro (Imagen limpia y 100% visible)',
                                15  => '15% — Ultra suave (Máxima claridad de imagen)',
                                25  => '25% — Suave (Recomendado para imágenes claras/limpias)',
                                35  => '35% — Equilibrado (Balance perfecto imagen/texto)',
                                50  => '50% — Moderado (Mayor contraste de texto)',
                                65  => '65% — Oscuro',
                                80  => '80% — Muy oscuro',
                            ])
                            ->default(35)
                            ->required()
                            ->helperText('Este valor se aplica globalmente a todos los banners a menos que un banner específico defina un porcentaje propio.'),
                    ]),

                Forms\Components\Section::make('Logo Institucional en el Banner')
                    ->description('Configura el logo que aparece en los banners.')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Toggle::make('show_logo')
                            ->label('Mostrar logo en los banners')
                            ->helperText('Control maestro global para mostrar u ocultar el logo.')
                            ->default(true)
                            ->columnSpan(2),

                        Forms\Components\FileUpload::make('logo_path')
                            ->label('Logo institucional personalizado')
                            ->image()
                            ->disk('public')
                            ->directory('logos')
                            ->acceptedFileTypes(['image/svg+xml', 'image/png', 'image/webp'])
                            ->maxSize(2048)
                            ->helperText('SVG, PNG o WebP con fondo transparente. Si no subes ninguno, se utilizará automáticamente el logo oficial blanco institucional.')
                            ->columnSpan(1),

                        Forms\Components\TextInput::make('logo_height_px')
                            ->label('Altura del logo')
                            ->numeric()
                            ->minValue(24)
                            ->maxValue(96)
                            ->default(48)
                            ->suffix('px')
                            ->helperText('Tamaño recomendado entre 40px y 60px.')
                            ->columnSpan(1),
                    ]),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();
        $setting = HeroSetting::current();
        $setting->update($data);

        Notification::make()
            ->title('Ajustes del Hero guardados correctamente')
            ->success()
            ->send();
    }
}
