<?php

namespace App\Providers\Filament;

use Filament\Pages;
use Filament\Panel;
use Filament\Widgets;
use Filament\PanelProvider;
use Filament\Navigation\MenuItem;
use Filament\Support\Colors\Color;
use Filament\Http\Middleware\Authenticate;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Filament\Http\Middleware\AuthenticateSession;
use BezhanSalleh\FilamentShield\FilamentShieldPlugin;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Joaopaulolndev\FilamentEditProfile\Pages\EditProfilePage;
use Joaopaulolndev\FilamentEditProfile\FilamentEditProfilePlugin;
use App\Filament\Widgets\TicketsPorTecnico;
use App\Filament\Widgets\TicketsReparados;

class DashboardPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->brandName('Soporte Técnico')
            ->favicon(asset('assets/image/icono.png'))
            ->brandLogoHeight('65px')
            ->brandLogo(asset('assets/image/Logo ST.png'))
            ->id('dashboard')
            ->path('dashboard')
            ->login()
            ->colors([
                'primary' =>  '#005461',
                'secondary' => '#018790',
                'danger' => '#00B7B5',
                'success' => '#2fa8b0ff',
                'warning' => '#00B7B5',
                'info' => '#018790',
            ])
            ->font('Lora')
            ->darkMode(false)
            ->renderHook('panels::body.start', fn() => '
                <style>
                    .fi-section-content-ctn{
                        background-color:#CBCBCB
                    }
                    .fi-sidebar{
                        background-color:#274344
                    }
                    .fi-sidebar-item-label{
                        color: white !important;
                    }
                    .fi-sidebar-group-label{
                        color: #fff;
                    }
                    .fi-sidebar-item-active .fi-sidebar-item-label{
                        color:black !important;
                    }
                    .fi-sidebar-item a>span:hover{
                        color:black !important;
                    }
                </style>
            ')
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                Pages\Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            
            ->widgets([
    Widgets\AccountWidget::class,
    Widgets\FilamentInfoWidget::class,

    // 🔽 TUS WIDGETS
    TicketsReparados::class,
    TicketsPorTecnico::class,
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
            ->userMenuItems([
                'profile' => MenuItem::make()
                    ->label(fn() => auth()->user()->name)
                    ->url(fn(): string => EditProfilePage::getUrl())
                    ->icon('heroicon-m-user-circle')
                    ->visible(function (): bool {
                        return auth()->user()->exists();
                    }),
            ])
            ->plugins([
                FilamentShieldPlugin::make(),
                FilamentEditProfilePlugin::make()
                    ->setTitle('Mi Perfil')
                    ->setNavigationLabel('Mi Perfil')
                    ->setNavigationGroup('Configuración')
                    ->setIcon('heroicon-o-user')
                    ->shouldShowAvatarForm(
                        value: true,
                        directory: 'avatars',
                        rules: 'mimes:jpeg,png|max:1024'
                    )
            ])
            ->authMiddleware([
                Authenticate::class,
            ])
            ->databaseNotifications();

            
    }
}
