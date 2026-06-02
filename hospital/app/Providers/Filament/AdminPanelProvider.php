<?php

namespace App\Providers\Filament;

// Middleware de autenticação e segurança
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;

// Classes principais do Filament
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets;

// Middlewares do Laravel
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    /**
     * Configuração principal do painel administrativo
     */
    public function panel(Panel $panel): Panel
    {
        return $panel

            /*
            |--------------------------------------------------------------------------
            | CONFIGURAÇÕES BÁSICAS
            |--------------------------------------------------------------------------
            */

            // Define este painel como padrão
            ->default()

            // Identificador interno do painel
            ->id('admin')

            // URL de acesso
            // Exemplo: http://localhost:8000/admin
            ->path('admin')

            // Ativa tela de login
            ->login()

            /*
            |--------------------------------------------------------------------------
            | IDENTIDADE VISUAL
            |--------------------------------------------------------------------------
            */

            // Nome exibido no topo do sistema
            ->brandName('Hospital Care')

            // Logo do sistema
            // Coloque o arquivo em:
            // public/images/logo.png
            // Caso não tenha logo, comente estas linhas
            ->brandLogo(asset('imagens/logo.png'))

            // Altura do logo
            ->brandLogoHeight('3rem')

            /*
            |--------------------------------------------------------------------------
            | NAVEGAÇÃO
            |--------------------------------------------------------------------------
            */

            // Coloca o menu na parte superior
            // Sem isso o menu fica na lateral
            ->topNavigation()

            /*
            |--------------------------------------------------------------------------
            | LARGURA DAS PÁGINAS
            |--------------------------------------------------------------------------
            */

            // Define largura máxima do conteúdo
            // Opções:
            // sm, md, lg, xl, 2xl, 7xl, full
            ->maxContentWidth('7xl')

            /*
            |--------------------------------------------------------------------------
            | CORES DO SISTEMA
            |--------------------------------------------------------------------------
            */

            // Cor principal do sistema
            ->colors([
                'primary' => Color::hex('#415d43'),
            ])

            /*
            |--------------------------------------------------------------------------
            | RESOURCES
            |--------------------------------------------------------------------------
            */

            // Procura automaticamente todos os Resources
            // dentro da pasta:
            // app/Filament/Resources
            ->discoverResources(
                in: app_path('Filament/Resources'),
                for: 'App\\Filament\\Resources'
            )
            ->widgets([
                \App\Filament\Widgets\EstatisticasHospital::class,
                \App\Filament\Resources\GraficoResource\Widgets\ManutencoesPorMes::class,
            ])

            /*
            |--------------------------------------------------------------------------
            | PÁGINAS
            |--------------------------------------------------------------------------
            */

            // Procura automaticamente páginas personalizadas
            ->discoverPages(
                in: app_path('Filament/Pages'),
                for: 'App\\Filament\\Pages'
            )

            // Página inicial do sistema
            ->pages([
                Pages\Dashboard::class,
            ])

            /*
            |--------------------------------------------------------------------------
            | WIDGETS
            |--------------------------------------------------------------------------
            */

            // Procura widgets personalizados
            ->discoverWidgets(
                in: app_path('Filament/Widgets'),
                for: 'App\\Filament\\Widgets'
            )

            // Widgets padrão do Filament
            ->widgets([

                // Exibe informações do usuário logado
                Widgets\AccountWidget::class,

            ])

            /*
            |--------------------------------------------------------------------------
            | MIDDLEWARES
            |--------------------------------------------------------------------------
            */

            ->middleware([

                // Criptografa cookies
                EncryptCookies::class,

                // Adiciona cookies na resposta
                AddQueuedCookiesToResponse::class,

                // Inicia a sessão do usuário
                StartSession::class,

                // Mantém o usuário autenticado
                AuthenticateSession::class,

                // Compartilha erros de validação
                ShareErrorsFromSession::class,

                // Proteção contra ataques CSRF
                VerifyCsrfToken::class,

                // Resolve parâmetros das rotas
                SubstituteBindings::class,

                // Otimização dos ícones Blade
                DisableBladeIconComponents::class,

                // Dispara eventos internos do Filament
                DispatchServingFilamentEvent::class,
            ])

            /*
            |--------------------------------------------------------------------------
            | AUTENTICAÇÃO
            |--------------------------------------------------------------------------
            */

            ->authMiddleware([

                // Exige login para acessar o painel
                Authenticate::class,
            ]);
    }
}