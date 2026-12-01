<?php

namespace App\Providers;
use App\Contracts\BankStatementContract;
use App\Contracts\CustomerContract;
use App\Contracts\ExpenseContract;
use App\Contracts\InvoiceContract;
use App\Contracts\NavContract;
use App\Contracts\PendingInvoiceRequestContract;
use App\Contracts\SupportContract;
use App\Http\Controllers\Services\InvoiceService;
use App\MCP\Core\ToolRegistryInterface;
use App\MCP\Registry\ToolRegistry;
use App\MCP\Tools\CreateInvoiceTool;
use App\MCP\Tools\ListInvoicesTool;
use App\Models\PendingInvoiceRequest;
use App\Models\User;
use App\Observers\UserObserver;
use App\Services\BankStatementService;
use App\Services\CustomerService;
use App\Services\ExpenseService;
use App\Services\NavService;
use App\Services\PendingInvoiceRequestService;
use App\Services\SupportService;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use App\Support\Features;
use Laravel\Passport\Passport;
use Illuminate\Support\Facades\Event;
use Illuminate\Auth\Events\Registered;


class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
        $this->app->bind(NavContract::class, NavService::class);
        $this->app->bind(PendingInvoiceRequestContract::class, PendingInvoiceRequestService::class);
        $this->app->bind(BankStatementContract::class, BankStatementService::class);
        $this->app->bind(SupportContract::class, SupportService::class);

        $this->app->bind(ToolRegistryInterface::class, ToolRegistry::class);
        $this->app->bind(InvoiceContract::class, InvoiceService::class);
        $this->app->bind(CustomerContract::class, CustomerService::class);
        $this->app->bind(ExpenseContract::class, ExpenseService::class);

        $this->app->singleton(CreateInvoiceTool::class);
        $this->app->singleton(ListInvoicesTool::class);

        // Passport registers /oauth/* itself; keep them out until the OAuth
        // server is set up (OAUTH_SERVER_ENABLED, see docs/OAUTH.md).
        if (! Features::oauthServer()) {
            Passport::ignoreRoutes();
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
  
        if (Features::oauthServer()) {
            Passport::enablePasswordGrant();
            Passport::enableImplicitGrant();
        }


        // Passport::loadKeysFrom(__DIR__.'/../secrets/oauth');
        User::observe(UserObserver::class);

        // With verification off, record new accounts as verified so that
        // turning it on later doesn't lock out everyone who signed up before.
        Event::listen(Registered::class, function (Registered $event) {
            if (! config('auth.email_verification') && is_null($event->user->email_verified_at)) {
                $event->user->forceFill(['email_verified_at' => now()])->save();
            }
        });
        URL::defaults([
            'locale' => app()->getLocale(),
        ]);

        View::composer(['layouts.custom-nav'], function ($view) {

            $authUser = auth()->user();
            $pendingCount = PendingInvoiceRequest::where('tenant_id', $authUser->tenant_id)->where('is_approved', false)->count();

            $view->with('pendingInvoiceRequestsCount', $pendingCount);
        });
    }
}
