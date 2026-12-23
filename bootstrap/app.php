<?php

use App\Http\Middleware\EnsureAiEnabled;
use App\Http\Middleware\EnsureClaudeConnectEnabled;
use App\Http\Middleware\EnsureClaudeConnectorAccess;
use App\Http\Middleware\EnsureGamesSubscription;
use App\Http\Middleware\EnsureLessonsEnabled;
use App\Http\Middleware\EnsureLiveLessonsEnabled;
use App\Http\Middleware\EnsureUserCanUseInterestingLessons;
use App\Http\Middleware\EnsureUserHasRole;
use App\Http\Middleware\EnsureUserIsAdmin;
use App\Http\Middleware\EnsureUserIsPlatformMember;
use App\Http\Middleware\EnsureUserIsUniversity;
use App\Http\Middleware\RejectForgedUploads;
use App\Http\Middleware\SecurityHeaders;
use App\Http\Middleware\SetPublicLocale;
use App\Http\Middleware\SetUserLocale;
use App\Http\Middleware\TrackVisit;
use Illuminate\Auth\Middleware\Authenticate;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'admin' => EnsureUserIsAdmin::class,
            'role' => EnsureUserHasRole::class,
            'lessons.enabled' => EnsureLessonsEnabled::class,
            'live.enabled' => EnsureLiveLessonsEnabled::class,
            'claude.connect' => EnsureClaudeConnectEnabled::class,
            'claude.connector' => EnsureClaudeConnectorAccess::class,
            'auth.customer' => Authenticate::class,
            'university' => EnsureUserIsUniversity::class,
            'platform' => EnsureUserIsPlatformMember::class,
            'interesting' => EnsureUserCanUseInterestingLessons::class,
            'games.subscribed' => EnsureGamesSubscription::class,
            'ai.enabled' => EnsureAiEnabled::class,
            'public.locale' => SetPublicLocale::class,
        ]);

        // Kabinet tili: foydalanuvchi tanlagan til (qarang: SetUserLocale, LocaleController).
        $middleware->appendToGroup('web', SetUserLocale::class);

        // Mehmonlar tashrifi statistikasi (admin → Trafik).
        $middleware->appendToGroup('web', TrackVisit::class);

        $middleware->append(SecurityHeaders::class);
        $middleware->append(RejectForgedUploads::class);

        $middleware->redirectGuestsTo(fn () => route('welcome'));

        // Click.uz calls these directly (no session/CSRF token of ours).
        $middleware->validateCsrfTokens(except: [
            'payments/click/prepare',
            'payments/click/complete',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
