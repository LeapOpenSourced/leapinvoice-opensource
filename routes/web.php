<?php

use App\Enums\Language\Translation;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\BankStatementFileController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ClientMemberController;
use App\Http\Controllers\ContentController;
use App\Http\Controllers\CountrySeoPageController;
use App\Http\Controllers\CreditController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashBoardController;
use App\Http\Controllers\ExpenseAttachmentController;
use App\Http\Controllers\ExpenseCategoriesController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\InvoiceShareLinkController;
use App\Http\Controllers\LeapInvitationController;
use App\Http\Controllers\NavCreditNotesController;
use App\Http\Controllers\NavInvoiceController;
use App\Http\Controllers\OnBoardingController;
use App\Http\Controllers\PaymentModeController;
use App\Http\Controllers\PendingInvoiceRequestController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\SupportController;
use App\Http\Controllers\TaxController;
use App\Http\Controllers\TemplateController;
use App\Http\Controllers\TokenController;
use App\Http\Controllers\VatReportController;
use App\Http\Middleware\OnboardingMiddleWare;
use App\Http\Middleware\PartnerMiddleware;
use App\Http\Middleware\SetLocale;
use App\Http\Middleware\SuperAdminMiddleWare;
use App\Http\Controllers\DesktopSetupController;
use App\Http\Middleware\EnsureFeatureEnabled;
use App\Http\Middleware\EnsureMarketingSite;
use App\Http\Middleware\EnsureRunningNatively;
use App\Http\Middleware\TenantDbCheck;
use App\Http\Middleware\TenantMiddleware;
use Illuminate\Http\Request;
use App\Http\Controllers\FileExpenseController;
use Illuminate\Support\Facades\Route;

$locales = implode('|', Translation::values()); // "en|da|pl|hu|sv|no"

Route::group([
    'prefix' => '{locale}',
    'where' => ['locale' => $locales],
    'middleware' => [SetLocale::class], // include your SetLocale middleware
], function () {

    Route::middleware(EnsureMarketingSite::class)->group(function () {
        Route::get('/', function () {
            return view('welcome');
        })->name('landing');

         Route::get('/generate-invoice', [InvoiceController::class, 'public_create'])->name('public.invoices.create');
         Route::post('/generate-invoice', [InvoiceController::class, 'public_store'])->name('public.invoices.store');

         // SEO landing pages
         Route::view('/best-invoice-software', 'public.best-invoice-software')->name('seo.best_invoice_software');
         Route::view('/free-invoice-software', 'public.free-invoice-software')->name('seo.free_invoice_software');
         Route::view('/invoice-generator', 'public.invoice-generator')->name('seo.invoice_generator');
         Route::view('/multi-currency-invoicing', 'public.multi-currency-invoicing')->name('seo.multi_currency_invoicing');

         // Public tools
         Route::view('/vat-calculator', 'public.vat-calculator')->name('tools.vat_calculator');
         Route::view('/late-payment-interest-calculator', 'public.late-payment-calculator')->name('tools.late_payment_calculator');
         Route::view('/freelance-hourly-rate-calculator', 'public.freelance-rate-calculator')->name('tools.freelance_rate_calculator');
    });


    Route::middleware(['auth'])->group(function () {
        Route::middleware([TenantMiddleware::class, TenantDbCheck::class, OnboardingMiddleWare::class])->group(function () {
            
            // Bank Statements

            /*
            Route::get('/file-expenses/index', [FileExpenseController::class, 'index'])->name('file_expenses.index');
            Route::post('/file-expenses/store', [FileExpenseController::class, 'store'])->name('file_expenses.store');

            Route::delete('/file-expenses/destroy/{fileExpense}', [FileExpenseController::class, 'destroy'])->name('file_expenses.destroy');
            Route::get('/file-expenses/view/{fileExpense}', [FileExpenseController::class, 'show'])->name('file_expenses.show');
            Route::post('/file-expenses/parse/{fileExpense}', [FileExpenseController::class, 'parse'])->name('file_expenses.parse');
            Route::get('/file-expenses/review/{fileExpense}', [FileExpenseController::class, 'review'])->name('file_expenses.review');
            */

            Route::get('/bank-statement/index', [BankStatementFileController::class, 'index'])->name('bank_statements.index');
            Route::post('/bank-statement/store', [BankStatementFileController::class, 'store'])->name('bank_statements.store');
            Route::post('/bank-statement/parse/{bankStatementFile}', [BankStatementFileController::class, 'parse'])->name('bank_statements.parse');
            Route::post('/bank-statement/parse/p/{bankStatementFile}', [BankStatementFileController::class, 'to_expense'])->name('bank_statements.submit');

            Route::post('/bank-statement/match/{bankStatementFile}', [BankStatementFileController::class, 'to_expense_match'])->name('bank_statements.match');

            Route::get('/bank-statement/view/{bankStatementFile}', [BankStatementFileController::class, 'show'])->name('bank_statements.show');
            Route::get('/bank-statement/review/{bankStatementFile}', [BankStatementFileController::class, 'review'])->name('bank_statements.review');
            Route::delete('/bank-statement/review/d/{bankStatementExpense}', [BankStatementFileController::class, 'remove'])->name('bank_statements.expense.remove');

            Route::delete('/bank-statement/view/{bankStatementFile}', [BankStatementFileController::class, 'destroy'])->name('bank_statements.destroy');

            Route::get('/invitations', [LeapInvitationController::class, 'index'])->name('invitations.index');
            Route::post('/invitations/{invitation}', [LeapInvitationController::class, 'accept'])->name('invitations.accept');
            Route::delete('/invitations/{invitation}', [LeapInvitationController::class, 'decline'])->name('invitations.decline');
            Route::delete('/invitations/p/{invitation}', [LeapInvitationController::class, 'remove'])->name('invitations.remove');

            Route::get('/invitations-sent', [LeapInvitationController::class, 'sent_invitations'])->name('invitations.partner.index');

            // /
            Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
            Route::get('/onboard-complete', [ProfileController::class, 'onboard_done'])->name('onboard.done');

            Route::get('/customers/create', [CustomerController::class, 'create'])->name('customers.create');
            Route::post('/customers', [CustomerController::class, 'store'])->name('customers.store');
            Route::get('/customers/{customer}/edit', [CustomerController::class, 'edit'])->name('customers.edit');
            Route::patch('/customers/{customer}', [CustomerController::class, 'update'])->name('customers.update');

            Route::get('/invoices', [InvoiceController::class, 'index'])->name('invoices.index');
            Route::get('/invoices/create', [InvoiceController::class, 'create'])->name('invoices.create');

            Route::post('/invoices', [InvoiceController::class, 'store'])->name('invoices.store');
            Route::get('/invoices/economic/{number}/pdf', [InvoiceController::class, 'downloadEconomicPdf'])->name('invoices.economic.pdf');
            Route::get('/invoices/{invoice}/pdf', [InvoiceController::class, 'downloadPdf'])->name('invoices.pdf');
            Route::post('/invoices/{invoice}/mark-paid', [InvoiceController::class, 'markPaid'])->name('invoices.mark-paid');
            Route::get('/invoices/{invoice}', [InvoiceController::class, 'view_invoice'])->name('invoices.view');
            Route::patch('/invoices/{invoice}', [InvoiceController::class, 'update'])->name('invoices.update');
            Route::post('/invoices/{invoice}/reverse', [InvoiceController::class, 'to_credit_notes'])->name('invoices.reverse');

            Route::post('/invoices/{invoice}/email', [InvoiceController::class, 'email_user'])->name('invoices.email');
            Route::post('/invoices/{invoice}/sync', [InvoiceController::class, 'sync_nav'])->name('invoices.sync');
            Route::post('/invoices/{invoice}/duplicate', [InvoiceController::class, 'duplicate'])->name('invoices.duplicate');
            Route::post('/invoices/{invoice}/recurring', [InvoiceController::class, 'recurring'])->name('invoices.recur');
            Route::post('/invoices/{invoice}/clear/recurring', [InvoiceController::class, 'clear_recur'])->name('invoices.recur.clear');

            Route::post('/invoices/p/payment-reminders', [InvoiceController::class, 'payment_reminders'])->name('invoices.reminders');

            Route::post('/invoices/p/bulk-credit', [InvoiceController::class, 'bulk_credit'])->name('invoices.bulk-credit');
            Route::post('/invoices/p/bulk-email', [InvoiceController::class, 'bulk_email'])->name('invoices.bulk-email');

            Route::get('/nav/invoice/{invoice}', [NavInvoiceController::class, 'show_nav'])->name('invoices.nav.show');
            Route::get('/nav/credits/{credit}', [NavCreditNotesController::class, 'show_nav'])->name('credits.nav.show');

            Route::get('/invoices/g/export', [InvoiceController::class, 'export'])->name('invoices.export');

            Route::get('/credits', [CreditController::class, 'index'])->name('credits.index');
            Route::get('/credits/g/{credit}', [CreditController::class, 'show'])->name('credits.show');
            Route::get('/credits/g/{credit}/pdf', [CreditController::class, 'show_pdf'])->name('credits.pdf');

            Route::get('/credits/i/{invoice}', [CreditController::class, 'redirect_to_credit'])->name('credits.redirect.show');

            // Route::get('/credits/create', [CreditController::class, 'create'])->name('credits.create');
            // Route::post('/credits', [CreditController::class, 'store'])->name('credits.store');
            Route::patch('/credits/u/{credit}', [CreditController::class, 'update'])->name('credits.update');
            Route::patch('/credits/r/{credit}', [CreditController::class, 'refund'])->name('credits.refund');

            Route::delete('/invoices/{invoice}', [InvoiceController::class, 'delete_invoice'])->name('invoices.delete');

            Route::get('/expenses/create', [ExpenseController::class, 'create'])->name('expenses.create');
            Route::get('/expenses/economic/{journal}/{year}-{voucher}/pdf', [ExpenseController::class, 'downloadEconomicPdf'])->name('expenses.economic.pdf');
            Route::post('/expenses/scan', [ExpenseController::class, 'scan'])->name('expenses.scan');
            Route::post('/expenses', [ExpenseController::class, 'store'])->name('expenses.store');
            Route::get('/expenses/category/create', [ExpenseController::class, 'create_category'])->name('expenses.category.create');
            Route::post('/expenses/category/', [ExpenseController::class, 'store_category'])->name('expenses.category.store');
            Route::get('/expenses', [ExpenseController::class, 'index'])->name('expenses.index');
            Route::get('/expenses/{expense}/edit', [ExpenseController::class, 'edit'])->name('expenses.edit');
            Route::patch('/expenses/{expense}', [ExpenseController::class, 'update'])->name('expenses.update');
            Route::delete('/expenses/{expense}', [ExpenseController::class, 'destroy'])->name('expenses.delete');

            Route::get('/expenses/g/export', [ExpenseController::class, 'export'])->name('expenses.export');

            Route::get('/pending/expenses', [PendingInvoiceRequestController::class, 'index'])->name('expenses.pending');
            Route::patch('/pending/expenses/{pendingInvoiceRequest}', [PendingInvoiceRequestController::class, 'update'])->name('expenses.pending.update');
            Route::delete('/pending/expenses/{pendingInvoiceRequest}', [PendingInvoiceRequestController::class, 'destroy'])->name('expenses.pending.destroy');

            Route::get('/expenses/category/g/{expense}', [ExpenseCategoriesController::class, 'edit'])->name('expenses.category.edit');
            Route::patch('/expenses/category/g/{expense}', [ExpenseCategoriesController::class, 'update'])->name('expenses.category.update');

            Route::get('/modes', [PaymentModeController::class, 'index'])->name('modes.index');
            Route::get('/modes/g/{mode}', [PaymentModeController::class, 'edit'])->name('modes.edit');
            Route::patch('/modes/g/{mode}', [PaymentModeController::class, 'update'])->name('modes.update');

            Route::get('/modes/create', [PaymentModeController::class, 'create'])->name('modes.create');
            Route::post('/modes', [PaymentModeController::class, 'store'])->name('modes.store');
            Route::delete('/modes/{mode}', [PaymentModeController::class, 'destroy'])->name('modes.destroy');

            Route::get('/expense-categories', [ExpenseCategoriesController::class, 'index'])->name('expense.categories.index');
            Route::post('/expense-categories/import-economic', [ExpenseCategoriesController::class, 'importFromEconomic'])->name('expense.categories.import-economic');
            Route::delete('/expense-categories/{category}', [ExpenseCategoriesController::class, 'destroy'])->name('expense.categories.destroy');

            Route::get('/tax', [TaxController::class, 'index'])->name('tax.index');
            Route::post('/tax/import-economic', [TaxController::class, 'importFromEconomic'])->name('tax.import-economic');
            Route::get('/tax/{tax}', [TaxController::class, 'edit'])->name('tax.edit');
            Route::patch('/tax/{tax}', [TaxController::class, 'update'])->name('tax.update');

            Route::get('/tax/create/new', [TaxController::class, 'create'])->name('tax.create');
            Route::post('/tax', [TaxController::class, 'store'])->name('tax.store');

            Route::delete('/tax/{tax}', [TaxController::class, 'destroy'])->name('tax.destroy');

            Route::get('/vat', [VatReportController::class, 'index'])->name('vats.index');

            Route::get('/vat/export/{currency}/{name}', [VatReportController::class, 'export'])->name('vats.export');

            Route::get('/expenses/attachments/{attachment}', [ExpenseAttachmentController::class, 'show'])
                ->name('expenses.attachments.show');

            Route::get('/expenses/{expense}/attachments', [ExpenseAttachmentController::class, 'index'])
                ->name('expenses.attachments.fetch');

            Route::get('/dashboard', [DashBoardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

        });
        Route::get('/tenant/sync', [CustomerController::class, 'syncTenantRequest'])->name('tenant.sync');
        Route::get('/tenant/pending', [CustomerController::class, 'db_pending'])->name('tenant.pending');

        Route::post('/tenant/sync', [CustomerController::class, 'syncTenant'])->name('tenant.sync.acc');

        Route::get('/templates', [TemplateController::class, 'index'])->name('template.index');

        Route::middleware([SuperAdminMiddleWare::class])->group(function () {

            Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');
            Route::get('/admin/analytics', [AnalyticsController::class, 'index'])->name('admin.analytics');
            Route::post('/clients/login/admin/{targetUser}', [ClientMemberController::class, 'admin_login'])->name('clients.admin.login');

        });

        // Support tickets used the old CRM backend's helpdesk; disabled unless configured.
        if (config('app.support_tickets')) {
            Route::get('/customer-support', [ProfileController::class, 'support'])->name('profile.support.form');
            Route::post('/customer-support', [ProfileController::class, 'support_submit'])->middleware('throttle:5,1')->name('profile.support.submit');
            Route::get('/customer-tickets', [SupportController::class, 'customer_tickets'])->name('profile.support.tickets');
            Route::get('/customer-tickets/{ticket}', [SupportController::class, 'ticket'])->name('profile.support.show-ticket');
            Route::post('/customer-tickets/{ticket}', [SupportController::class, 'ticket_reply'])->middleware('throttle:5,1')->name('profile.support.reply');

            Route::patch('/admin/support/{ticket}/status', [SupportController::class, 'update_ticket'])
                ->name('admin.support.update-status');

            Route::delete('/admin/support/{ticket}', [SupportController::class, 'remove_ticket'])
                ->name('admin.support.delete');
        }
    });

    Route::middleware([OnboardingMiddleWare::class])->group(function () {
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::patch('/profile-vat', [ProfileController::class, 'vat_update'])->name('profile.vat.update');
        Route::post('/profile/users', [ProfileController::class, 'storeCompanyUser'])->name('profile.users.store');
        Route::delete('/profile/users/{member}', [ProfileController::class, 'destroyCompanyUser'])->name('profile.users.destroy');
        Route::post('/profile/users/{member}/transfer-ownership', [ProfileController::class, 'transferCompanyOwnership'])->name('profile.users.transfer-ownership');
        Route::patch('/profile-nav', [ProfileController::class, 'nav_update'])->name('profile.nav.update');
        Route::get('/economic/connect', [ProfileController::class, 'economic_connect'])->name('profile.economic.connect');
        Route::get('/economic/callback', [ProfileController::class, 'economic_callback'])->name('profile.economic.callback');
        Route::delete('/profile-economic', [ProfileController::class, 'economic_disconnect'])->name('profile.economic.disconnect');
        Route::patch('/profile-economic-expenses', [ProfileController::class, 'economic_expense_update'])->name('profile.economic.expense.update');
        Route::patch('/profile-partner', [ProfileController::class, 'toggle_partner'])->name('profile.partner.update');
        Route::patch('/profile-invoicing', [ProfileController::class, 'invoicing'])->name('profile.invoicing.update');
        Route::patch('/profile-currency', [ProfileController::class, 'currency_update'])->name('profile.currency.update');
        Route::patch('/profile-business', [ProfileController::class, 'business_update'])->name('profile.business.update');

        Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
        Route::post('/profile/reset', [ProfileController::class, 'reset'])->name('profile.reset');
        Route::delete('/profile/partner/{member}', [ProfileController::class, 'remove_partner'])->name('profile.partner.remove');


        Route::patch('/profile/token', [TokenController::class, 'regenerate'])
            ->middleware(EnsureFeatureEnabled::class.':oauth_server')
            ->name('profile.mcp.token.toggle');

    });

    Route::middleware([PartnerMiddleware::class])->group(function () {
        // /
        Route::get('/clients', [ClientMemberController::class, 'index'])->name('clients.index');
        Route::get('/client-request', [LeapInvitationController::class, 'client_requests'])->name('client-requests.index');
        Route::post('/client-request/{invitation}', [LeapInvitationController::class, 'client_requests_accept'])->name('client-requests.accept');
        Route::delete('/client-request/decline/{invitation}', [LeapInvitationController::class, 'client_requests_decline'])->name('client-requests.decline');

        Route::get('/clients/create', [ClientMemberController::class, 'create'])->name('clients.create');
        Route::post('/clients/register', [ClientMemberController::class, 'store'])->name('clients.register');
        Route::delete('/clients/delete/{clientMember}', [ClientMemberController::class, 'destroy'])->name('clients.destroy');
        Route::post('/clients/login/{clientMember}', [ClientMemberController::class, 'login'])->name('clients.login');

    });

    Route::get('/onboarding', [OnBoardingController::class, 'index'])->name('onboarding.index');
    Route::get('/onboarding/complete', [OnBoardingController::class, 'done'])->name('onboarding.complete');

    Route::post('/clients/leave', [ClientMemberController::class, 'leave'])->name('clients.leave');

    Route::get('/invoices/customer/{invoice}/{owner}/{slug}', [InvoiceController::class, 'downloadPdfCustomer'])
        ->name('invoices.customer.pdf')
        ->middleware('signed');

    Route::get('/invoices/customer/{expense}', [InvoiceController::class, 'downloadPdfCustomerView'])
        ->name('invoices.customer.pdfview');

    require __DIR__.'/auth.php';

    Route::middleware(EnsureMarketingSite::class)->group(function () {
        Route::get('/blog', fn () => redirect('/blog', 301));
        Route::get('/blog/{slug}', fn (string $locale, string $slug) => redirect("/blog/{$slug}", 301))
            ->where('slug', '[a-z0-9-]+');
    });

    Route::get('/shared-link/{token}', [InvoiceShareLinkController::class, 'show'])->name('shared-link.show');
    Route::get('/invoices/shared/{token}/export', [InvoiceShareLinkController::class, 'export'])->name('invoices.shared.export');
    Route::get('/invoices/shared/{invoiceId}/{token}/view-pdf', [InvoiceShareLinkController::class, 'downloadPdfCustomer'])->name('invoices.shared.view-pdf');


    Route::get('/terms-of-services', [ContentController::class, 'terms_of_service'])->name('terms.show');
    Route::get('/privacy-policy', [ContentController::class, 'privacy_policy'])->name('policy.show');

});

// Desktop app (NativePHP) first-launch setup; 404 in the web version.
Route::middleware(EnsureRunningNatively::class)->prefix('desktop')->group(function () {
    Route::get('/setup', [DesktopSetupController::class, 'show'])->name('desktop.setup');
    Route::post('/setup', [DesktopSetupController::class, 'store'])->name('desktop.setup.store');
});

Route::get('/', function () {
    return redirect()->route('landing', [
        'locale' => app()->getLocale(),
    ]);
});

// OAuth discovery and code exchange for AI assistants (MCP); only once the
// OAuth server is set up (OAUTH_SERVER_ENABLED).
Route::middleware(EnsureFeatureEnabled::class.':oauth_server')->group(function () {
    Route::get('/.well-known/oauth-authorization-server', function () {
        return response()->json([
            'issuer' => config('app.url'),

            'authorization_endpoint' => url('/oauth/authorize'),

            'token_endpoint' => url('/oauth/token'),

            'response_types_supported' => [
                'code',
            ],

            'grant_types_supported' => [
                'authorization_code',
                'refresh_token',
            ],

            'code_challenge_methods_supported' => [
                'S256',
            ],
        ]);
    });

    Route::get('/oauth/callback', function (Request $request) {

        $code = $request->query('code');

        if (! $code) {
            return response()->json(['error' => 'Missing code']);
        }

        $tokenRequest = Request::create('/oauth/token', 'POST', [
            'grant_type' => config('services.passport.grant_type'),
            'client_id' => config('services.passport.client_id'),
            'client_secret' => config('services.passport.client_secret'),
            'code' => $code,
        ]);

        $response = app()->handle($tokenRequest);

        return $response;
    });
});


Route::middleware(EnsureMarketingSite::class)->group(function () {
    Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
    Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');

    Route::get('/best-invoice-software-in/{country}', [CountrySeoPageController::class, 'best'])
        ->where('country', '[a-z0-9-]+')
        ->name('seo.best_invoice_software.country');
    Route::get('/free-invoice-software-in/{country}', [CountrySeoPageController::class, 'free'])
        ->where('country', '[a-z0-9-]+')
        ->name('seo.free_invoice_software.country');


    Route::get('/sitemap.xml', SitemapController::class)
        ->name('sitemap');
});
