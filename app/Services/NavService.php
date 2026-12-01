<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\NavContract;
use App\Enums\HungarianNavStatus;
use App\Enums\Itemables;
use App\Helpers\Nav\ManageInvoice;
use App\Helpers\Nav\TransactionStatus;
use App\Helpers\NavHelper;
use App\Models\NavAccount;
use App\Models\NavCreditNotes;
use App\Models\NavInvoice;
use DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Throwable;

class NavService implements NavContract
{
    use ManageInvoice;
    use NavHelper;
    use TransactionStatus;

    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function testConnection(array $data)
    {
        $baseUrl = config('nav.url');
        $login = $data['nav_login'];
        $password = $data['nav_password'];
        $taxNumber = $data['nav_tax']; // first 8 digits

        $signatureKey = $data['nav_sign_key']; // XML Signature Key
        $exchangeKey = $data['nav_ex_key'];                  // XML Exchange Key (for decoding token later)

        $software = [
            'softwareId' => '123456789123456789',
            'softwareName' => 'string',
            'softwareOperation' => 'LOCAL_SOFTWARE',
            'softwareMainVersion' => 'string',
            'softwareDevName' => 'string',
            'softwareDevContact' => 'string',
            'softwareDevCountryCode' => 'HU',
            'softwareDevTaxNumber' => 'string',
        ];

        $requestId = 'RID'.(string) round(microtime(true) * 1000);
        $timestamp = $this->nav_timestamp_utc();
        $timestampMasked = $this->nav_timestamp_masked($timestamp);

        $passwordHash = $this->sha512_upper_hex($password);
        $signatureBase = $requestId.$timestampMasked.$signatureKey;
        $requestSignature = $this->sha3_512_upper_hex($signatureBase);
        $data = [
            'requestId' => $requestId,
            'timestamp' => $timestamp,
            'login' => $login,
            'passwordHash' => $passwordHash,
            'taxNumber' => $taxNumber,
            'requestSignature' => $requestSignature,
            'software' => $software,
        ];

        $xml = $this->build_token_exchange_xml($data);
        $result = $this->http_post_xml($baseUrl.'/tokenExchange', $xml);

        // -------------------- PARSE RESPONSE (quick) --------------------
        $parsed = $this->xml_to_array($result['body']);
        if (isset($parsed['encodedExchangeToken']) || isset($parsed['ns2:encodedExchangeToken'])) {
            return true;
        }

        return false;
    }

    public function saveToNav(array $invoice_data, array $items, bool $test_run = false, Itemables $item_type = Itemables::INVOICE, $credit_id = null)
    {
        $user = Auth::user();
        // prevent further process if its empty
        if (! $user->nav) {
            return false;
        }
        $slug = Session::get('tenant.slug');

        $invoice_id = $invoice_data['invoice_id'] ?? $invoice_data['id'] ?? null;
        $nav_invoice = null;
        if ($item_type->value == Itemables::CREDIT_NOTE->value) {
            $nav_invoice = NavCreditNotes::where('invoice_id', $nav_invoice)->where('tenant_slug', $slug)->where('status', 'DONE')->first();
        }

        if ($item_type->value == Itemables::INVOICE->value) {
            $nav_invoice = NavInvoice::where('invoice_id', $nav_invoice)->where('tenant_slug', $slug)->where('status', 'DONE')->first();
        }

        // cancel if already published
        // to prevent error
        if ($nav_invoice) {
            return true;
        }

        $tax_id = Auth::user()->identification;
        $baseUrl = config('nav.url'); // <-- change to LIVE if needed
        $login = $user->nav->nav_login;
        $password = $user->nav->nav_password;
        $taxNumber = $user->nav->nav_tax; // first 8 digits

        $signatureKey = $user->nav->nav_sign_key; // XML Signature Key
        $exchangeKey = $user->nav->nav_ex_key;
        $software = [
            'softwareId' => config('nav.software_id'),
            'softwareName' => config('nav.software_name'),
            'softwareOperation' => config('nav.software_operation'),
            'softwareMainVersion' => config('nav.software_main_version'),
            'softwareDevName' => config('nav.software_dev_name'),
            'softwareDevContact' => config('nav.software_dev_contact'),
            'softwareDevCountryCode' => config('nav.software_dev_country'),
            'softwareDevTaxNumber' => config('nav.software_dev_tax'),
        ];
        // -------------------- BUILD SIGNATURES --------------------
        $requestId = 'RID'.(string) round(microtime(true) * 1000);
        $timestamp = $this->nav_timestamp_utc();
        $timestampMasked = $this->nav_timestamp_masked($timestamp);

        $passwordHash = $this->sha512_upper_hex($password);
        $signatureBase = $requestId.$timestampMasked.$signatureKey;
        $requestSignature = $this->sha3_512_upper_hex($signatureBase);
        $data = [
            'requestId' => $requestId,
            'timestamp' => $timestamp,
            'login' => $login,
            'passwordHash' => $passwordHash,
            'taxNumber' => $taxNumber,
            'requestSignature' => $requestSignature,
            'software' => $software,
        ];

        $xml = $this->build_token_exchange_xml($data);
        $result = $this->http_post_xml($baseUrl.'/tokenExchange', $xml);
        $parsed = $this->xml_to_array($result['body']);
        if (isset($parsed['encodedExchangeToken']) || isset($parsed['ns2:encodedExchangeToken']) || isset($parsed['ns3:encodedExchangeToken'])) {
            if ($test_run) {
                return true;
            }
            $encoded = $parsed['encodedExchangeToken'] ?? $parsed['ns2:encodedExchangeToken'] ?? $parsed['ns3:encodedExchangeToken'];
            try {
                $decoded = $this->decode_exchange_token($encoded, $exchangeKey);
                $result = null;
                $operation = 'CREATE';
                if ($item_type === Itemables::INVOICE) {
                    $result = $this->storeInvoice($decoded, $invoice_data, $taxNumber, $items);

                }
                if ($item_type === Itemables::CREDIT_NOTE) {
                    $result = $this->creditNotes($decoded, $invoice_data, $taxNumber, $items, $invoice_id);
                    // Full reverse
                    $operation = HungarianNavStatus::STORNO->value;
                }

                $manageResult = $this->manageInvoice($baseUrl, $login, $password, $taxNumber, $signatureKey, $decoded, $result['encodedInvoice'], $operation);
                $invoice_number = $invoice_data['number'] ?? null;

                $queryResult = $this->queryTransactionStatus($baseUrl, $login, $password, $taxNumber, $signatureKey, $manageResult['transactionId']);
                $status = 'Unknown';
                $synced = false;

                $xml = simplexml_load_string($queryResult['rawResponse'] ?? '');

                $errors = $xml->xpath('//*[local-name()="businessValidationMessages"]');

                $resultMessage = [];

                foreach ($errors as $error) {

                    $code = $error->xpath('./*[local-name()="validationErrorCode"]')[0] ?? null;
                    $message = $error->xpath('./*[local-name()="message"]')[0] ?? null;
                    $pointer = $error->xpath('./*[local-name()="pointer"]/*[local-name()="tag"]')[0] ?? null;

                    $resultMessage[] = [
                        'code' => (string) $code,
                        'message' => (string) $message,
                        'pointer' => (string) $pointer,
                    ];
                }

                if ($queryResult['statuses']) {
                    $slug = Session::get('tenant.slug');
                    $status = $queryResult['statuses'][0];
                    $synced = $status === 'ABORTED' ? false : true;
                    if ($item_type == Itemables::CREDIT_NOTE) {
                        NavCreditNotes::updateOrCreate(
                            ['tenant_slug' => $slug, 'credit_note_id' => $credit_id],
                            [
                                'status' => $status,
                                'synced' => $synced,
                                'credit_number' => $result['creditNumber'],
                                'message' => '',
                                'errors' => $resultMessage,
                                'revision_index' => DB::raw('COALESCE(revision_index,0) + 1'),
                                'invoice_id' => $invoice_id,
                            ]
                        );
                    }

                    if ($item_type == Itemables::INVOICE) {
                        NavInvoice::updateOrCreate(
                            ['tenant_slug' => $slug, 'invoice_id' => $invoice_id],
                            [
                                'status' => $status,
                                'synced' => $synced,
                                'invoice_number' => $result['invoiceNumber'],
                                'errors' => $resultMessage,
                                'revision_index' => DB::raw('COALESCE(revision_index,0) + 1'),
                            ]
                        );
                    }
                } else {
                    Log::warning('NAV transaction status missing invoiceStatus', [
                        'tenant' => Session::get('tenant.slug'),
                        'invoice_id' => $invoice_id,
                        'invoice_number' => $invoice_number,
                        'transactionId' => $manageResult['transactionId'] ?? null,
                    ]);
                }

                return $synced;

            } catch (Throwable $e) {
                Log::error('NAV token decode failed', [
                    'error' => $e->getMessage(),
                ]);
            }
        }

        // if enabled it will check if the credentials able to return a token
        return $test_run;
    }

    private function storeInvoice(string $exchange_key, array $invoice_data, $tax_id, array $items)
    {
        $user = Auth::user();

        // NAV namespaces
        $NS_DATA = 'http://schemas.nav.gov.hu/OSA/3.0/data';
        $NS_BASE = 'http://schemas.nav.gov.hu/OSA/3.0/base';
        // --- TAX NUMBER SPLIT (CRITICAL FIX) ---
        // Accepts: 12345678 OR 12345678-1-42
        $taxIdClean = preg_replace('/[^0-9\-]/', '', (string) $tax_id);
        $taxParts = explode('-', $taxIdClean);

        $taxpayerId = substr($taxParts[0], 0, 8); // MUST be 8 digits
        $vatCode = $taxParts[1] ?? null;
        $countryCode = 'HU';

        $invoiceNumber = 'LP-INV-'.date('ymdHis');
        $issueDate = gmdate('Y-m-d');
        $deliveryDate = gmdate('Y-m-d');

        $dom = new \DOMDocument('1.0', 'UTF-8');
        $dom->formatOutput = false;
        $dom->preserveWhiteSpace = false;

        /* =========================
           Root
           ========================= */
        $root = $dom->createElementNS($NS_DATA, 'data:InvoiceData');
        $dom->appendChild($root);

        $root->appendChild(
            $dom->createElementNS($NS_DATA, 'data:invoiceNumber', $invoiceNumber)
        );
        $root->appendChild(
            $dom->createElementNS($NS_DATA, 'data:invoiceIssueDate', $issueDate)
        );
        $root->appendChild(
            $dom->createElementNS($NS_DATA, 'data:completenessIndicator', 'false')
        );

        /* =========================
           invoiceMain
           ========================= */
        $invoiceMain = $dom->createElementNS($NS_DATA, 'data:invoiceMain');
        $invoice = $dom->createElementNS($NS_DATA, 'data:invoice');
        $invoiceMain->appendChild($invoice);
        $root->appendChild($invoiceMain);

        /* =========================
           invoiceHead
           ========================= */
        $head = $dom->createElementNS($NS_DATA, 'data:invoiceHead');

        /* ---------- supplierInfo ---------- */
        $supplierInfo = $dom->createElementNS($NS_DATA, 'data:supplierInfo');

        $supplierTaxNumber = $dom->createElementNS($NS_DATA, 'data:supplierTaxNumber');
        $supplierTaxNumber->appendChild(
            $dom->createElementNS($NS_BASE, 'base:taxpayerId', $taxpayerId)
        );

        if ($vatCode !== null) {
            $supplierTaxNumber->appendChild(
                $dom->createElementNS($NS_BASE, 'base:vatCode', $vatCode)
            );
        }

        //  $supplierTaxNumber->appendChild(
        //       $dom->createElementNS($NS_BASE, 'base:countryCode', $countryCode)
        //   );

        $supplierInfo->appendChild($supplierTaxNumber);

        $supplierInfo->appendChild(
            $dom->createElementNS($NS_DATA, 'data:supplierName', $user->business_name ?? 'UAT TEST SUPPLIER')
        );

        // supplierAddress (BASE namespace)
        $supplierAddress = $dom->createElementNS($NS_DATA, 'data:supplierAddress');
        $detailedAddress = $dom->createElementNS($NS_BASE, 'base:detailedAddress');

        $detailedAddress->appendChild($dom->createElementNS($NS_BASE, 'base:countryCode', 'HU'));
        $detailedAddress->appendChild($dom->createElementNS($NS_BASE, 'base:postalCode', $user->business_postal_code ?? '0000'));
        $detailedAddress->appendChild($dom->createElementNS($NS_BASE, 'base:city', $user->business_city ?? 'N/A'));
        $detailedAddress->appendChild($dom->createElementNS($NS_BASE, 'base:streetName', $user->business_address ?? 'N/A'));
        $detailedAddress->appendChild($dom->createElementNS($NS_BASE, 'base:publicPlaceCategory', 'STREET'));
        $detailedAddress->appendChild($dom->createElementNS($NS_BASE, 'base:number', '1'));

        $supplierAddress->appendChild($detailedAddress);
        $supplierInfo->appendChild($supplierAddress);
        $head->appendChild($supplierInfo);

        /* ---------- customerInfo ---------- */
        $customerInfo = $dom->createElementNS($NS_DATA, 'data:customerInfo');
        $customerInfo->appendChild(
            $dom->createElementNS($NS_DATA, 'data:customerVatStatus', 'PRIVATE_PERSON')
        );
        $head->appendChild($customerInfo);

        /* ---------- invoiceDetail ---------- */
        $invoiceDetail = $dom->createElementNS($NS_DATA, 'data:invoiceDetail');
        $invoiceDetail->appendChild($dom->createElementNS($NS_DATA, 'data:invoiceCategory', 'NORMAL'));
        $invoiceDetail->appendChild($dom->createElementNS($NS_DATA, 'data:invoiceDeliveryDate', $deliveryDate));
        $invoiceDetail->appendChild($dom->createElementNS($NS_DATA, 'data:currencyCode', 'HUF'));
        $invoiceDetail->appendChild($dom->createElementNS($NS_DATA, 'data:exchangeRate', '1'));
        $invoiceDetail->appendChild($dom->createElementNS($NS_DATA, 'data:invoiceAppearance', 'ELECTRONIC'));
        $head->appendChild($invoiceDetail);
        $invoice->appendChild($head);

        /* =========================
           invoiceLines
           ========================= */
        $invoiceLines = $dom->createElementNS($NS_DATA, 'data:invoiceLines');
        $invoiceLines->appendChild(
            $dom->createElementNS($NS_DATA, 'data:mergedItemIndicator', 'false')
        );
        $totalNet = 0.0;
        $totalVat = 0.0;
        $totalGross = 0.0;
        $vatSummaries = [];

        foreach ($items as $item) {
            $qty = (float) $item['qty'];
            $rate = (float) $item['rate'];
            $vatRateInput = isset($item['tax']) ? (float) $item['tax'] : 0.27;
            $vatRate = $vatRateInput > 1 ? $vatRateInput / 100 : $vatRateInput;
            $vatRateFormatted = number_format($vatRate, 2, '.', '');

            $net = $qty * $rate;
            $vat = $net * $vatRate;
            $gross = $net + $vat;

            $totalNet += $net;
            $totalVat += $vat;
            $totalGross += $gross;
            if (! isset($vatSummaries[$vatRateFormatted])) {
                $vatSummaries[$vatRateFormatted] = [
                    'net' => 0.0,
                    'vat' => 0.0,
                    'gross' => 0.0,
                ];
            }
            $vatSummaries[$vatRateFormatted]['net'] += $net;
            $vatSummaries[$vatRateFormatted]['vat'] += $vat;
            $vatSummaries[$vatRateFormatted]['gross'] += $gross;
            $line = $dom->createElementNS($NS_DATA, 'data:line');

            $line->appendChild(
                $dom->createElementNS($NS_DATA, 'data:lineNumber', (string) $item['item_order'])
            );

            $line->appendChild(
                $dom->createElementNS($NS_DATA, 'data:lineExpressionIndicator', 'true')
            );

            $line->appendChild(
                $dom->createElementNS($NS_DATA, 'data:lineDescription', $item['description'])
            );

            $line->appendChild(
                $dom->createElementNS($NS_DATA, 'data:quantity', (string) $qty)
            );

            $line->appendChild(
                $dom->createElementNS($NS_DATA, 'data:unitOfMeasure', 'PIECE')
            );

            $line->appendChild(
                $dom->createElementNS($NS_DATA, 'data:unitPrice', (string) $rate)
            );
            /* ---------- lineAmountsNormal ---------- */
            $lineAmountsNormal = $dom->createElementNS($NS_DATA, 'data:lineAmountsNormal');

            // Net Amount
            $lineNetAmountData = $dom->createElementNS($NS_DATA, 'data:lineNetAmountData');
            $lineNetAmountData->appendChild($dom->createElementNS($NS_DATA, 'data:lineNetAmount', (string) $net));
            $lineNetAmountData->appendChild($dom->createElementNS($NS_DATA, 'data:lineNetAmountHUF', (string) $net));
            $lineAmountsNormal->appendChild($lineNetAmountData);

            // VAT Rate
            $lineVatRate = $dom->createElementNS($NS_DATA, 'data:lineVatRate');
            $lineVatRate->appendChild($dom->createElementNS($NS_DATA, 'data:vatPercentage', $vatRateFormatted)); // e.g., 0.27
            $lineAmountsNormal->appendChild($lineVatRate);

            // VAT Amount
            $lineVatData = $dom->createElementNS($NS_DATA, 'data:lineVatData');
            $lineVatData->appendChild($dom->createElementNS($NS_DATA, 'data:lineVatAmount', (string) $vat));
            $lineVatData->appendChild($dom->createElementNS($NS_DATA, 'data:lineVatAmountHUF', (string) $vat));
            $lineAmountsNormal->appendChild($lineVatData);

            // Gross Amount
            $lineGrossAmountData = $dom->createElementNS($NS_DATA, 'data:lineGrossAmountData');
            $lineGrossAmountData->appendChild($dom->createElementNS($NS_DATA, 'data:lineGrossAmountNormal', (string) $gross));
            $lineGrossAmountData->appendChild($dom->createElementNS($NS_DATA, 'data:lineGrossAmountNormalHUF', (string) $gross));
            $lineAmountsNormal->appendChild($lineGrossAmountData);

            // Attach to line
            $line->appendChild($lineAmountsNormal);
            $invoiceLines->appendChild($line);

        }

        $invoice->appendChild($invoiceLines);

        /* =========================
         invoiceSummary
         ========================= */
        $invoiceSummary = $dom->createElementNS($NS_DATA, 'data:invoiceSummary');
        $summaryNormal = $dom->createElementNS($NS_DATA, 'data:summaryNormal');

        /* --- summaryByVatRate FIRST --- */
        foreach ($vatSummaries as $vatRateFormatted => $totals) {
            $summaryByVatRate = $dom->createElementNS($NS_DATA, 'data:summaryByVatRate');

            // VAT rate (RateType expects 0..1)
            $vatRateNode = $dom->createElementNS($NS_DATA, 'data:vatRate');
            $vatRateNode->appendChild($dom->createElementNS($NS_DATA, 'data:vatPercentage', $vatRateFormatted));
            $summaryByVatRate->appendChild($vatRateNode);

            // Net amounts
            $vatRateNetData = $dom->createElementNS($NS_DATA, 'data:vatRateNetData');
            $vatRateNetData->appendChild($dom->createElementNS($NS_DATA, 'data:vatRateNetAmount', (string) $totals['net']));
            $vatRateNetData->appendChild($dom->createElementNS($NS_DATA, 'data:vatRateNetAmountHUF', (string) $totals['net']));
            $summaryByVatRate->appendChild($vatRateNetData);

            // VAT amounts
            $vatRateVatData = $dom->createElementNS($NS_DATA, 'data:vatRateVatData');
            $vatRateVatData->appendChild($dom->createElementNS($NS_DATA, 'data:vatRateVatAmount', (string) $totals['vat']));
            $vatRateVatData->appendChild($dom->createElementNS($NS_DATA, 'data:vatRateVatAmountHUF', (string) $totals['vat']));
            $summaryByVatRate->appendChild($vatRateVatData);

            // Gross amounts
            $vatRateGrossData = $dom->createElementNS($NS_DATA, 'data:vatRateGrossData');
            $vatRateGrossData->appendChild($dom->createElementNS($NS_DATA, 'data:vatRateGrossAmount', (string) $totals['gross']));
            $vatRateGrossData->appendChild($dom->createElementNS($NS_DATA, 'data:vatRateGrossAmountHUF', (string) $totals['gross']));
            $summaryByVatRate->appendChild($vatRateGrossData);

            // Attach summaryByVatRate FIRST
            $summaryNormal->appendChild($summaryByVatRate);
        }

        /* --- totals AFTER summaryByVatRate --- */
        $summaryNormal->appendChild($dom->createElementNS($NS_DATA, 'data:invoiceNetAmount', (string) $totalNet));
        $summaryNormal->appendChild($dom->createElementNS($NS_DATA, 'data:invoiceNetAmountHUF', (string) $totalNet));
        $summaryNormal->appendChild($dom->createElementNS($NS_DATA, 'data:invoiceVatAmount', (string) $totalVat));
        $summaryNormal->appendChild($dom->createElementNS($NS_DATA, 'data:invoiceVatAmountHUF', (string) $totalVat));

        $invoiceSummary->appendChild($summaryNormal);
        $invoice->appendChild($invoiceSummary);

        $result = [
            'invoiceNumber' => $invoiceNumber,
            'invoiceIssueDate' => $issueDate,
            'invoiceXml' => $dom->saveXML(),
            'encodedInvoice' => base64_encode($dom->saveXML()),
        ];

        return $result;
    }

    private function creditNotes(string $exchange_key, array $invoice_data, $tax_id, array $items, $invoice_id)
    {
        $user = Auth::user();
        $slug = Session::get('tenant.slug');
        // NAV namespaces
        $NS_DATA = 'http://schemas.nav.gov.hu/OSA/3.0/data';
        $NS_BASE = 'http://schemas.nav.gov.hu/OSA/3.0/base';
        // --- TAX NUMBER SPLIT (CRITICAL FIX) ---
        // Accepts: 12345678 OR 12345678-1-42
        $taxIdClean = preg_replace('/[^0-9\-]/', '', (string) $tax_id);
        $taxParts = explode('-', $taxIdClean);

        $taxpayerId = substr($taxParts[0], 0, 8); // MUST be 8 digits
        $vatCode = $taxParts[1] ?? null;
        $countryCode = 'HU';

        $invoice_nav = NavInvoice::where('tenant_slug', $slug)->where('invoice_id', $invoice_id)->first();

        $credit_note = NavCreditNotes::where('tenant_slug', $slug)->where('invoice_id', $invoice_id)->first();

        $invoiceNumber = $invoice_nav->invoice_number;
        $creditNumber = 'LP-CT-'.date('ymdHis');

        $issueDate = gmdate('Y-m-d');
        $deliveryDate = gmdate('Y-m-d');

        $dom = new \DOMDocument('1.0', 'UTF-8');
        $dom->formatOutput = false;
        $dom->preserveWhiteSpace = false;

        $modificationIndex = $credit_note?->revision_index ?? 1;
        /* =========================
           Root
           ========================= */
        $root = $dom->createElementNS($NS_DATA, 'data:InvoiceData');
        $dom->appendChild($root);

        $root->appendChild(
            $dom->createElementNS($NS_DATA, 'data:invoiceNumber', $creditNumber)
        );
        $root->appendChild(
            $dom->createElementNS($NS_DATA, 'data:invoiceIssueDate', $issueDate)
        );
        $root->appendChild(
            $dom->createElementNS($NS_DATA, 'data:completenessIndicator', 'false')
        );

        /* =========================
           invoiceMain
           ========================= */
        $invoiceMain = $dom->createElementNS($NS_DATA, 'data:invoiceMain');
        $invoice = $dom->createElementNS($NS_DATA, 'data:invoice');

        $invoiceReference = $dom->createElementNS($NS_DATA, 'data:invoiceReference');

        $invoiceReference->appendChild(
            $dom->createElementNS($NS_DATA, 'data:originalInvoiceNumber', $invoiceNumber)
        );

        $invoiceReference->appendChild(
            $dom->createElementNS($NS_DATA, 'data:modifyWithoutMaster', 'false')
        );

        $invoiceReference->appendChild(
            $dom->createElementNS($NS_DATA, 'data:modificationIndex', (string) $modificationIndex)
        );

        $invoice->appendChild($invoiceReference);
        $invoiceMain->appendChild($invoice);
        $root->appendChild($invoiceMain);

        /* =========================
           invoiceHead
           ========================= */
        $head = $dom->createElementNS($NS_DATA, 'data:invoiceHead');

        /* ---------- supplierInfo ---------- */
        $supplierInfo = $dom->createElementNS($NS_DATA, 'data:supplierInfo');

        $supplierTaxNumber = $dom->createElementNS($NS_DATA, 'data:supplierTaxNumber');
        $supplierTaxNumber->appendChild(
            $dom->createElementNS($NS_BASE, 'base:taxpayerId', $taxpayerId)
        );

        if ($vatCode !== null) {
            $supplierTaxNumber->appendChild(
                $dom->createElementNS($NS_BASE, 'base:vatCode', $vatCode)
            );
        }

        $supplierInfo->appendChild($supplierTaxNumber);

        $supplierInfo->appendChild(
            $dom->createElementNS($NS_DATA, 'data:supplierName', $user->business_name ?? 'UAT TEST SUPPLIER')
        );

        // supplierAddress (BASE namespace)
        $supplierAddress = $dom->createElementNS($NS_DATA, 'data:supplierAddress');
        $detailedAddress = $dom->createElementNS($NS_BASE, 'base:detailedAddress');

        $detailedAddress->appendChild($dom->createElementNS($NS_BASE, 'base:countryCode', 'HU'));
        $detailedAddress->appendChild($dom->createElementNS($NS_BASE, 'base:postalCode', $user->business_postal_code ?? '0000'));
        $detailedAddress->appendChild($dom->createElementNS($NS_BASE, 'base:city', $user->business_city ?? 'N/A'));
        $detailedAddress->appendChild($dom->createElementNS($NS_BASE, 'base:streetName', $user->business_address ?? 'N/A'));
        $detailedAddress->appendChild($dom->createElementNS($NS_BASE, 'base:publicPlaceCategory', 'STREET'));
        $detailedAddress->appendChild($dom->createElementNS($NS_BASE, 'base:number', '1'));

        $supplierAddress->appendChild($detailedAddress);
        $supplierInfo->appendChild($supplierAddress);
        $head->appendChild($supplierInfo);

        /* ---------- customerInfo ---------- */
        $customerInfo = $dom->createElementNS($NS_DATA, 'data:customerInfo');
        $customerInfo->appendChild(
            $dom->createElementNS($NS_DATA, 'data:customerVatStatus', 'PRIVATE_PERSON')
        );
        $head->appendChild($customerInfo);

        /* ---------- invoiceDetail ---------- */
        $invoiceDetail = $dom->createElementNS($NS_DATA, 'data:invoiceDetail');
        $invoiceDetail->appendChild($dom->createElementNS($NS_DATA, 'data:invoiceCategory', 'NORMAL'));
        $invoiceDetail->appendChild($dom->createElementNS($NS_DATA, 'data:invoiceDeliveryDate', $deliveryDate));
        $invoiceDetail->appendChild($dom->createElementNS($NS_DATA, 'data:currencyCode', 'HUF'));
        $invoiceDetail->appendChild($dom->createElementNS($NS_DATA, 'data:exchangeRate', '1'));
        $invoiceDetail->appendChild($dom->createElementNS($NS_DATA, 'data:invoiceAppearance', 'ELECTRONIC'));

        $head->appendChild($invoiceDetail);
        $invoice->appendChild($head);

        /* =========================
           invoiceLines
           ========================= */
        $invoiceLines = $dom->createElementNS($NS_DATA, 'data:invoiceLines');
        $invoiceLines->appendChild(
            $dom->createElementNS($NS_DATA, 'data:mergedItemIndicator', 'false')
        );
        $totalNet = 0.0;
        $totalVat = 0.0;
        $totalGross = 0.0;
        $vatSummaries = [];
        $idx = 0;
        $counts = count($items);
        foreach ($items as $item) {
            $idx++;
            $qty = (float) $item['qty'];
            $rate = (float) $item['rate'];
            $vatRateInput = isset($item['tax']) ? (float) $item['tax'] : 0.27;
            $vatRate = $vatRateInput > 1 ? $vatRateInput / 100 : $vatRateInput;
            $vatRateFormatted = number_format($vatRate, 2, '.', '');

            $net = -($qty * $rate);
            $vat = $net * $vatRate;
            $gross = $net + $vat;

            $totalNet += $net;
            $totalVat += $vat;
            $totalGross += $gross;
            if (! isset($vatSummaries[$vatRateFormatted])) {
                $vatSummaries[$vatRateFormatted] = [
                    'net' => 0.0,
                    'vat' => 0.0,
                    'gross' => 0.0,
                ];
            }
            $vatSummaries[$vatRateFormatted]['net'] += $net;
            $vatSummaries[$vatRateFormatted]['vat'] += $vat;
            $vatSummaries[$vatRateFormatted]['gross'] += $gross;
            $line = $dom->createElementNS($NS_DATA, 'data:line');

            $modRef = $dom->createElementNS($NS_DATA, 'data:lineModificationReference');

            $modRef->appendChild(
                $dom->createElementNS($NS_DATA, 'data:lineNumberReference', (string) ($counts + $idx))
            );

            $modRef->appendChild(
                $dom->createElementNS($NS_DATA, 'data:lineOperation', 'CREATE')
            );

            $line->appendChild(
                $dom->createElementNS($NS_DATA, 'data:lineNumber', (string) $idx)
            );

            $line->appendChild($modRef);

            $line->appendChild(
                $dom->createElementNS($NS_DATA, 'data:lineExpressionIndicator', 'true')
            );

            $line->appendChild(
                $dom->createElementNS($NS_DATA, 'data:lineDescription', $item['description'])
            );

            $line->appendChild(
                $dom->createElementNS($NS_DATA, 'data:quantity', (string) $qty)
            );

            $line->appendChild(
                $dom->createElementNS($NS_DATA, 'data:unitOfMeasure', 'PIECE')
            );

            $line->appendChild(
                $dom->createElementNS($NS_DATA, 'data:unitPrice', (string) $rate)
            );
            /* ---------- lineAmountsNormal ---------- */
            $lineAmountsNormal = $dom->createElementNS($NS_DATA, 'data:lineAmountsNormal');

            // Net Amount
            $lineNetAmountData = $dom->createElementNS($NS_DATA, 'data:lineNetAmountData');
            $lineNetAmountData->appendChild($dom->createElementNS($NS_DATA, 'data:lineNetAmount', (string) $net));
            $lineNetAmountData->appendChild($dom->createElementNS($NS_DATA, 'data:lineNetAmountHUF', (string) $net));
            $lineAmountsNormal->appendChild($lineNetAmountData);

            // VAT Rate
            $lineVatRate = $dom->createElementNS($NS_DATA, 'data:lineVatRate');
            $lineVatRate->appendChild($dom->createElementNS($NS_DATA, 'data:vatPercentage', $vatRateFormatted)); // e.g., 0.27
            $lineAmountsNormal->appendChild($lineVatRate);

            // VAT Amount
            $lineVatData = $dom->createElementNS($NS_DATA, 'data:lineVatData');
            $lineVatData->appendChild($dom->createElementNS($NS_DATA, 'data:lineVatAmount', (string) $vat));
            $lineVatData->appendChild($dom->createElementNS($NS_DATA, 'data:lineVatAmountHUF', (string) $vat));
            $lineAmountsNormal->appendChild($lineVatData);

            // Gross Amount
            $lineGrossAmountData = $dom->createElementNS($NS_DATA, 'data:lineGrossAmountData');
            $lineGrossAmountData->appendChild($dom->createElementNS($NS_DATA, 'data:lineGrossAmountNormal', (string) $gross));
            $lineGrossAmountData->appendChild($dom->createElementNS($NS_DATA, 'data:lineGrossAmountNormalHUF', (string) $gross));
            $lineAmountsNormal->appendChild($lineGrossAmountData);

            // Attach to line
            $line->appendChild($lineAmountsNormal);
            $invoiceLines->appendChild($line);

        }

        $invoice->appendChild($invoiceLines);

        /* =========================
         invoiceSummary
         ========================= */
        $invoiceSummary = $dom->createElementNS($NS_DATA, 'data:invoiceSummary');
        $summaryNormal = $dom->createElementNS($NS_DATA, 'data:summaryNormal');

        /* --- summaryByVatRate FIRST --- */
        foreach ($vatSummaries as $vatRateFormatted => $totals) {
            $summaryByVatRate = $dom->createElementNS($NS_DATA, 'data:summaryByVatRate');

            // VAT rate (RateType expects 0..1)
            $vatRateNode = $dom->createElementNS($NS_DATA, 'data:vatRate');
            $vatRateNode->appendChild($dom->createElementNS($NS_DATA, 'data:vatPercentage', $vatRateFormatted));
            $summaryByVatRate->appendChild($vatRateNode);

            // Net amounts
            $vatRateNetData = $dom->createElementNS($NS_DATA, 'data:vatRateNetData');
            $vatRateNetData->appendChild($dom->createElementNS($NS_DATA, 'data:vatRateNetAmount', (string) $totals['net']));
            $vatRateNetData->appendChild($dom->createElementNS($NS_DATA, 'data:vatRateNetAmountHUF', (string) $totals['net']));
            $summaryByVatRate->appendChild($vatRateNetData);

            // VAT amounts
            $vatRateVatData = $dom->createElementNS($NS_DATA, 'data:vatRateVatData');
            $vatRateVatData->appendChild($dom->createElementNS($NS_DATA, 'data:vatRateVatAmount', (string) $totals['vat']));
            $vatRateVatData->appendChild($dom->createElementNS($NS_DATA, 'data:vatRateVatAmountHUF', (string) $totals['vat']));
            $summaryByVatRate->appendChild($vatRateVatData);

            // Gross amounts
            $vatRateGrossData = $dom->createElementNS($NS_DATA, 'data:vatRateGrossData');
            $vatRateGrossData->appendChild($dom->createElementNS($NS_DATA, 'data:vatRateGrossAmount', (string) $totals['gross']));
            $vatRateGrossData->appendChild($dom->createElementNS($NS_DATA, 'data:vatRateGrossAmountHUF', (string) $totals['gross']));
            $summaryByVatRate->appendChild($vatRateGrossData);

            // Attach summaryByVatRate FIRST
            $summaryNormal->appendChild($summaryByVatRate);
        }

        /* --- totals AFTER summaryByVatRate --- */
        $summaryNormal->appendChild($dom->createElementNS($NS_DATA, 'data:invoiceNetAmount', (string) $totalNet));
        $summaryNormal->appendChild($dom->createElementNS($NS_DATA, 'data:invoiceNetAmountHUF', (string) $totalNet));
        $summaryNormal->appendChild($dom->createElementNS($NS_DATA, 'data:invoiceVatAmount', (string) $totalVat));
        $summaryNormal->appendChild($dom->createElementNS($NS_DATA, 'data:invoiceVatAmountHUF', (string) $totalVat));

        $invoiceSummary->appendChild($summaryNormal);
        $invoice->appendChild($invoiceSummary);

        $result = [
            'creditNumber' => $creditNumber,
            'invoiceNumber' => $invoiceNumber,
            'invoiceIssueDate' => $issueDate,
            'invoiceXml' => $dom->saveXML(),
            'encodedInvoice' => base64_encode($dom->saveXML()),
        ];

        return $result;
    }

    public function checkNavSetup(int $userid)
    {
        $navAccount = NavAccount::where('user_id', $userid)
            ->whereNotNull('nav_login')
            ->whereNotNull('nav_password')
            ->whereNotNull('nav_tax')
            ->whereNotNull('nav_sign_key')
            ->whereNotNull('nav_url')
            ->whereNotNull('nav_ex_key')
            ->first();

        return $navAccount;
    }
}
