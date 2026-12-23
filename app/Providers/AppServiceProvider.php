<?php

namespace App\Providers;

use App\Domain\Invitations\Definitions\AqiqahTypeDefinition;
use App\Domain\Invitations\Definitions\BirthdayTypeDefinition;
use App\Domain\Invitations\Definitions\CorporateTypeDefinition;
use App\Domain\Invitations\Definitions\GraduationTypeDefinition;
use App\Domain\Invitations\Definitions\HalalBihalalTypeDefinition;
use App\Domain\Invitations\Definitions\KhitanTypeDefinition;
use App\Domain\Invitations\Definitions\WeddingTypeDefinition;
use App\Domain\Invitations\InvitationTypeRegistry;
use App\Http\Middleware\EnsureUserIsActive;
use App\Livewire\Themes\AdatBugis02;
use App\Livewire\Themes\AqiqahSerenity;
use App\Livewire\Themes\BirthdayLumiere;
use App\Livewire\Themes\CrimsonBotanical;
use App\Livewire\Themes\FloralRomance;
use App\Livewire\Themes\Generic;
use App\Livewire\Themes\GraduationPrestige;
use App\Livewire\Themes\KhitanRoyalEmerald;
use App\Livewire\Themes\ModernElegance;
use App\Livewire\Themes\RoyalGold;
use App\Livewire\Themes\SilentHaven3d;
use App\Livewire\Themes\WeddingWalasuji;
use App\Support\Database\PatientMySqlConnector;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind('db.connector.mysql', PatientMySqlConnector::class);

        $this->app->singleton(InvitationTypeRegistry::class, function (): InvitationTypeRegistry {
            return new InvitationTypeRegistry([
                new WeddingTypeDefinition,
                new AqiqahTypeDefinition,
                new KhitanTypeDefinition,
                new BirthdayTypeDefinition,
                new GraduationTypeDefinition,
                new HalalBihalalTypeDefinition,
                new CorporateTypeDefinition,
            ]);
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        RateLimiter::for('mobile-auth', function (Request $request): array {
            $ipAddress = $request->ip() ?? 'unknown';
            $email = strtolower(trim((string) $request->input('email')));
            $credentialKey = $email !== '' ? $email : 'anonymous';

            return [
                Limit::perMinute(20)
                    ->by('mobile-auth:ip:'.$ipAddress),
                Limit::perMinute(8)
                    ->by('mobile-auth:credential:'.$credentialKey),
            ];
        });

        RateLimiter::for('mobile-access', function (Request $request): array {
            $ipAddress = $request->ip() ?? 'unknown';
            $accessCode = strtoupper(trim((string) $request->input('access_code')));
            $codeKey = $accessCode !== '' ? $accessCode : 'anonymous';

            return [
                Limit::perMinute(20)
                    ->by('mobile-access:ip:'.$ipAddress),
                Limit::perMinute(8)
                    ->by('mobile-access:code:'.$codeKey),
            ];
        });

        RateLimiter::for('mobile-refresh', function (Request $request): array {
            $ipAddress = $request->ip() ?? 'unknown';
            $refreshToken = trim((string) $request->input('refresh_token'));
            $tokenHash = $refreshToken !== '' ? hash('sha256', $refreshToken) : 'anonymous';

            return [
                Limit::perMinute(30)
                    ->by('mobile-refresh:ip:'.$ipAddress),
                Limit::perMinute(20)
                    ->by('mobile-refresh:token:'.$tokenHash),
            ];
        });

        Livewire::component('themes.royal-gold', RoyalGold::class);
        Livewire::component('themes.floral-romance', FloralRomance::class);
        Livewire::component('themes.modern-elegance', ModernElegance::class);
        Livewire::component('themes.generic', Generic::class);
        Livewire::component('themes.3d-adat-bugis-02', AdatBugis02::class);
        Livewire::component('themes.adat-bugis-02', AdatBugis02::class);
        Livewire::component('themes.wedding-walasuji', WeddingWalasuji::class);
        Livewire::component('themes.crimson-botanical', CrimsonBotanical::class);
        Livewire::component('themes.3d-silent-haven', SilentHaven3d::class);
        Livewire::component('themes.silent-haven', SilentHaven3d::class);
        Livewire::component('themes.aqiqah-serenity', AqiqahSerenity::class);
        Livewire::component('themes.khitan-royal-emerald', KhitanRoyalEmerald::class);
        Livewire::component('themes.birthday-lumiere', BirthdayLumiere::class);
        Livewire::component('themes.graduation-prestige', GraduationPrestige::class);
        Livewire::addPersistentMiddleware([
            EnsureUserIsActive::class,
        ]);

        Paginator::useTailwind();
    }
}
