<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;

class EconomicService
{
    private const BASE_URL = 'https://restapi.e-conomic.com';

    public function __construct(
        private string $appSecretToken,
        private string $agreementGrantToken,
    ) {}

    public static function fromUser(User $user): ?self
    {
        if (! $user->economic_agreement_grant_token) {
            return null;
        }

        return new self(
            config('services.economic.app_secret_token'),
            $user->economic_agreement_grant_token,
        );
    }

    private function client(): PendingRequest
    {
        return Http::withHeaders([
            'X-AppSecretToken' => $this->appSecretToken,
            'X-AgreementGrantToken' => $this->agreementGrantToken,
            'Content-Type' => 'application/json',
        ]);
    }

    private function url(string $path): string
    {
        return self::BASE_URL.'/'.ltrim($path, '/');
    }

    // -------------------------------------------------------------------------
    // Generic HTTP helpers
    // -------------------------------------------------------------------------

    public function get(string $path, array $params = []): Response
    {
        return $this->client()->get($this->url($path), $params);
    }

    public function post(string $path, array $data): Response
    {
        return $this->client()->post($this->url($path), $data);
    }

    public function put(string $path, array $data): Response
    {
        return $this->client()->put($this->url($path), $data);
    }

    public function patch(string $path, array $data): Response
    {
        return $this->client()->patch($this->url($path), $data);
    }

    public function delete(string $path): Response
    {
        return $this->client()->delete($this->url($path));
    }

    // -------------------------------------------------------------------------
    // Connection test
    // -------------------------------------------------------------------------

    public function testConnection(): bool
    {
        try {
            return $this->get('/self')->successful();
        } catch (\Throwable) {
            return false;
        }
    }

    // -------------------------------------------------------------------------
    // Invoices — Drafts
    // -------------------------------------------------------------------------

    /** GET /invoices/drafts */
    public function getDraftInvoices(): Response
    {
        return $this->get('/invoices/drafts');
    }

    /** GET /invoices/drafts/:n */
    public function getDraftInvoice(int $draftInvoiceNumber): Response
    {
        return $this->get("/invoices/drafts/{$draftInvoiceNumber}");
    }

    /** POST /invoices/drafts */
    public function createDraftInvoice(array $invoiceData): Response
    {
        return $this->post('/invoices/drafts', $invoiceData);
    }

    /** DELETE /invoices/drafts/:n */
    public function deleteDraftInvoice(int $draftInvoiceNumber): Response
    {
        return $this->delete("/invoices/drafts/{$draftInvoiceNumber}");
    }

    // -------------------------------------------------------------------------
    // Invoices — Booked
    // -------------------------------------------------------------------------

    /** POST /invoices/booked — books a draft */
    public function bookInvoice(int $draftInvoiceNumber, ?int $bookWithNumber = null, ?string $sendBy = null): Response
    {
        $payload = ['draftInvoice' => ['draftInvoiceNumber' => $draftInvoiceNumber]];
        if ($bookWithNumber !== null) {
            $payload['bookWithNumber'] = $bookWithNumber;
        }
        if ($sendBy !== null) {
            $payload['sendBy'] = $sendBy;
        }

        return $this->post('/invoices/booked', $payload);
    }

    /** GET /invoices/booked (paginated) */
    public function getBookedInvoices(int $skipPages = 0, int $pageSize = 1000): Response
    {
        return $this->get('/invoices/booked', ['skippages' => $skipPages, 'pagesize' => $pageSize]);
    }

    /** GET /invoices/booked/:n */
    public function getBookedInvoice(int $bookedInvoiceNumber): Response
    {
        return $this->get("/invoices/booked/{$bookedInvoiceNumber}");
    }

    /** GET /invoices/booked/:n/pdf */
    public function getBookedInvoicePdf(int $bookedInvoiceNumber): Response
    {
        return $this->get("/invoices/booked/{$bookedInvoiceNumber}/pdf");
    }

    /** GET /invoices/booked/:n/sent */
    public function getBookedInvoiceSentStatus(int $bookedInvoiceNumber): Response
    {
        return $this->get("/invoices/booked/{$bookedInvoiceNumber}/sent");
    }

    // -------------------------------------------------------------------------
    // Invoices — Collections
    // -------------------------------------------------------------------------

    /** GET /invoices/paid (paginated) */
    public function getPaidInvoices(int $skipPages = 0, int $pageSize = 1000): Response
    {
        return $this->get('/invoices/paid', ['skippages' => $skipPages, 'pagesize' => $pageSize]);
    }

    /** GET /invoices/overdue */
    public function getOverdueInvoices(): Response
    {
        return $this->get('/invoices/overdue');
    }

    /** GET /invoices/unpaid */
    public function getUnpaidInvoices(): Response
    {
        return $this->get('/invoices/unpaid');
    }

    /** GET /invoices/sent */
    public function getSentInvoices(): Response
    {
        return $this->get('/invoices/sent');
    }

    /** GET /invoices/not-due */
    public function getNotDueInvoices(): Response
    {
        return $this->get('/invoices/not-due');
    }

    /** GET /invoices/totals */
    public function getInvoiceTotals(): Response
    {
        return $this->get('/invoices/totals');
    }

    // -------------------------------------------------------------------------
    // Customers
    // -------------------------------------------------------------------------

    /** GET /customers (paginated) */
    public function getCustomers(int $skipPages = 0, int $pageSize = 20): Response
    {
        return $this->get('/customers', ['skipPages' => $skipPages, 'pageSize' => $pageSize]);
    }

    /** GET /customers/:n */
    public function getCustomer(int $customerNumber): Response
    {
        return $this->get("/customers/{$customerNumber}");
    }

    /** POST /customers */
    public function createCustomer(array $data): Response
    {
        return $this->post('/customers', $data);
    }

    /** PUT /customers/:n */
    public function updateCustomer(int $customerNumber, array $data): Response
    {
        return $this->put("/customers/{$customerNumber}", $data);
    }

    /** DELETE /customers/:n */
    public function deleteCustomer(int $customerNumber): Response
    {
        return $this->delete("/customers/{$customerNumber}");
    }

    /** GET /customer-groups */
    public function getCustomerGroups(): Response
    {
        return $this->get('/customer-groups');
    }

    /** POST /customer-groups */
    public function createCustomerGroup(array $data): Response
    {
        return $this->post('/customer-groups', $data);
    }

    // -------------------------------------------------------------------------
    // Suppliers
    // -------------------------------------------------------------------------

    /** GET /suppliers (paginated) */
    public function getSuppliers(int $skipPages = 0, int $pageSize = 20): Response
    {
        return $this->get('/suppliers', ['skipPages' => $skipPages, 'pageSize' => $pageSize]);
    }

    /** GET /suppliers/:n */
    public function getSupplier(int $supplierNumber): Response
    {
        return $this->get("/suppliers/{$supplierNumber}");
    }

    /** POST /suppliers */
    public function createSupplier(array $data): Response
    {
        return $this->post('/suppliers', $data);
    }

    /** PUT /suppliers/:n */
    public function updateSupplier(int $supplierNumber, array $data): Response
    {
        return $this->put("/suppliers/{$supplierNumber}", $data);
    }

    /** DELETE /suppliers/:n */
    public function deleteSupplier(int $supplierNumber): Response
    {
        return $this->delete("/suppliers/{$supplierNumber}");
    }

    /** GET /supplier-groups */
    public function getSupplierGroups(): Response
    {
        return $this->get('/supplier-groups');
    }

    // -------------------------------------------------------------------------
    // Products
    // -------------------------------------------------------------------------

    /** GET /products (paginated) */
    public function getProducts(int $skipPages = 0, int $pageSize = 100): Response
    {
        return $this->get('/products', ['skipPages' => $skipPages, 'pageSize' => $pageSize]);
    }

    /** GET /products/:productNumber */
    public function getProduct(string $productNumber): Response
    {
        return $this->get("/products/{$productNumber}");
    }

    /** POST /products */
    public function createProduct(array $data): Response
    {
        return $this->post('/products', $data);
    }

    /** GET /product-groups */
    public function getProductGroups(): Response
    {
        return $this->get('/product-groups');
    }

    // -------------------------------------------------------------------------
    // Employees & Units
    // -------------------------------------------------------------------------

    /** GET /employees */
    public function getEmployees(): Response
    {
        return $this->get('/employees');
    }

    /** GET /employees/:n */
    public function getEmployee(int $employeeNumber): Response
    {
        return $this->get("/employees/{$employeeNumber}");
    }

    /** GET /units */
    public function getUnits(): Response
    {
        return $this->get('/units');
    }

    // -------------------------------------------------------------------------
    // Layouts & Payment Terms
    // -------------------------------------------------------------------------

    /** GET /layouts */
    public function getLayouts(): Response
    {
        return $this->get('/layouts');
    }

    /** GET /payment-terms */
    public function getPaymentTerms(): Response
    {
        return $this->get('/payment-terms');
    }

    /** Alias kept for backward compatibility */
    public function getPaymentTermsList(): Response
    {
        return $this->getPaymentTerms();
    }

    // -------------------------------------------------------------------------
    // Journals & Vouchers
    // -------------------------------------------------------------------------

    /** GET /journals */
    public function getJournals(): Response
    {
        return $this->get('/journals');
    }

    /** GET /journals/:n */
    public function getJournal(int $journalNumber): Response
    {
        return $this->get("/journals/{$journalNumber}");
    }

    /** GET /journals/:n/vouchers */
    public function getJournalVouchers(int $journalNumber): Response
    {
        return $this->get("/journals/{$journalNumber}/vouchers");
    }

    /** POST /journals/:n/vouchers */
    public function createJournalVoucher(int $journalNumber, array $voucherData): Response
    {
        return $this->post("/journals/{$journalNumber}/vouchers", $voucherData);
    }

    /**
     * Convenience: post a single financeVoucher entry to a journal.
     *
     * @param  string  $accountingYear  e.g. "2026"
     * @param  int  $debitAccount  expense / cost account
     * @param  int  $creditAccount  bank / payables account
     * @param  string  $date  YYYY-MM-DD
     * @param  string  $currencyCode  ISO 4217, e.g. "DKK"
     * @param  string  $text  max 250 chars
     */
    public function createExpenseVoucher(
        int $journalNumber,
        string $accountingYear,
        int $debitAccount,
        int $creditAccount,
        float $amount,
        string $date,
        string $currencyCode,
        string $text,
    ): Response {
        return $this->createJournalVoucher($journalNumber, [
            'accountingYear' => ['year' => $accountingYear],
            'journal' => ['journalNumber' => $journalNumber],
            'entries' => [
                'financeVouchers' => [[
                    'date' => $date,
                    'text' => mb_substr($text, 0, 250),
                    'amount' => $amount,
                    'currency' => ['code' => $currencyCode],
                    'account' => ['accountNumber' => $debitAccount],
                    'contraAccount' => ['accountNumber' => $creditAccount],
                ]],
            ],
        ]);
    }

    // -------------------------------------------------------------------------
    // Accounting Years
    // -------------------------------------------------------------------------

    /** GET /accounting-years — returns all years */
    public function getAccountingYears(): Response
    {
        return $this->get('/accounting-years');
    }

    /**
     * Return all accounting years as a plain array of ['year', 'fromDate', 'toDate'].
     */
    public function listAccountingYears(): array
    {
        $resp = $this->getAccountingYears();
        if (! $resp->successful()) {
            return [];
        }

        return array_map(fn ($y) => [
            'year' => $y['year'],
            'fromDate' => $y['fromDate'],
            'toDate' => $y['toDate'],
        ], $resp->json('collection') ?? []);
    }

    /**
     * Return the currently open accounting year, or null if none found.
     */
    public function getCurrentAccountingYear(): ?array
    {
        $years = $this->listAccountingYears();
        if (empty($years)) {
            return null;
        }

        $today = now()->toDateString();
        foreach ($years as $y) {
            if ($today >= $y['fromDate'] && $today <= $y['toDate']) {
                return $y;
            }
        }

        // Fall back to the last year in the list
        return end($years) ?: null;
    }

    /** GET /accounting-years/:year/periods */
    public function getAccountingPeriods(string $year): Response
    {
        return $this->get("/accounting-years/{$year}/periods");
    }

    /** GET /accounting-years/:year/entries */
    public function getAccountingEntries(string $year): Response
    {
        return $this->get("/accounting-years/{$year}/entries");
    }

    // -------------------------------------------------------------------------
    // Accounts
    // -------------------------------------------------------------------------

    /** GET /accounts */
    public function getAccounts(): Response
    {
        return $this->get('/accounts');
    }

    /** GET /accounts/:accountNumber */
    public function getAccount(int $accountNumber): Response
    {
        return $this->get("/accounts/{$accountNumber}");
    }

    // -------------------------------------------------------------------------
    // VAT
    // -------------------------------------------------------------------------

    /** GET /vat-accounts */
    public function getVatAccounts(): Response
    {
        return $this->get('/vat-accounts');
    }

    /** GET /vat-zones */
    public function getVatZones(): Response
    {
        return $this->get('/vat-zones');
    }
}
