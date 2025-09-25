<?php

namespace App\Providers\Filament;

use App\Filament\Resources\PatientResource;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Filament\Navigation\NavigationItem;

class CealPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('ceal')
            ->path('ceal')
            ->login()
            ->profile()
            // ->registration()
            ->passwordReset()
            ->emailVerification()
            ->colors([
                'primary' => Color::Blue,
            ])
            // ->navigationItems([
            //     NavigationItem::make('Atendimento e Denúncias')
            //         ->url('http://127.0.0.1:8000/admin')
            //         ->icon('heroicon-o-chat-bubble-left-ellipsis'),
            //     NavigationItem::make('Monitoramento e Auditoria')
            //         ->url('http://127.0.0.1:8000/admin')
            //         ->icon('heroicon-o-computer-desktop'),
            //     NavigationItem::make('Melhoria Contínua')
            //         ->url('http://127.0.0.1:8000/admin')
            //         ->icon('heroicon-o-arrow-path-rounded-square'),
            //     NavigationItem::make('Terceiros')
            //         ->url('http://127.0.0.1:8000/admin')
            //         ->icon('heroicon-o-user-group')
            //         ->group('Gestão'),
            //     NavigationItem::make('Documentos')
            //         ->url('http://127.0.0.1:8000/admin')
            //         ->icon('heroicon-o-document')
            //         ->group('Gestão'),
            //     NavigationItem::make('Incidentes')
            //         ->url('http://127.0.0.1:8000/admin')
            //         ->icon('heroicon-o-shield-exclamation')
            //         ->group('Gestão')
            //         ->sort(3),
            // ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                // Pages\Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->widgets([
                Widgets\AccountWidget::class,
                Widgets\FilamentInfoWidget::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
