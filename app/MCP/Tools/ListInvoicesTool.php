<?php

namespace App\MCP\Tools;

use App\Contracts\InvoiceContract;
use App\Helpers\InvoiceDbHelper;
use App\MCP\Core\ToolInterface;

class ListInvoicesTool implements ToolInterface
{
    use InvoiceDbHelper;

    public function __construct(protected InvoiceContract $invoiceService)
    {
        //
    }

    public function name(): string
    {
        return 'list_invoices';
    }

    public function description(): string
    {
        return 'List the most recent invoices belonging to the authenticated account. Use when the user asks to view, list, show, or retrieve invoices.';
    }

    public function schema(): array
    {
        return [
            'type' => 'object',
            'properties' => [
                'search' => [
                    'type' => 'string',
                    'description' => 'Search invoice by client name, invoice number, or reference.',
                ],
                'dateFrom' => [
                    'type' => 'string',
                    'description' => 'Filter invoices starting from this date (YYYY-MM-DD).',
                ],
                'dateTo' => [
                    'type' => 'string',
                    'description' => 'Filter invoices up to this date (YYYY-MM-DD).',
                ],
                'status' => [
                    'type' => 'string',
                    'description' => 'Invoice status filter (paid, unpaid, overdue, draft, etc).',
                ],
                'limit' => [
                    'type' => 'integer',
                    'description' => 'Limit number of invoices returned.',
                ],
            ],
            'additionalProperties' => false,
        ];
    }

    public function execute(array $input, $context): array
    {
        $search = $input['search'] ?? '';
        $dateFrom = $input['dateFrom'] ?? null;
        $dateTo = $input['dateTo'] ?? null;
        $status = $input['status'] ?? null;
        $limit = $input['limit'] ?? 5;

        $user = $context->user;
        if ($user->hasEconomic()) {
            $invoices = $this->invoiceService->fetchAllEconomicInvoices($status, $dateFrom, $user, $limit);
            logger($invoices);

            return [
                'content' => [
                    [
                        'type' => 'text',
                        'text' => json_encode([
                            'invoices' => $invoices,
                            'type' => 'e-conomic',
                        ]),
                    ],

                ],
            ];
        }

        logger($user);

        $invoices = $this->retrieveInvoicesFromPerfexAI(
            tempSlug: $user->slug,
            search: $search,
            dateFrom: $dateFrom,
            dateTo: $dateTo
        )
            ->map(function ($inv) {
                return [
                    'id' => $inv->id,
                    'status' => $inv->status_label,
                    'date' => $inv->date,
                    'duedate' => $inv->duedate,
                    'currency_code' => $inv->currency_code,
                    'client_name' => $inv->client_name,
                    'is_due' => $inv->is_due,
                    'total' => $inv->total,
                    'subtotal' => $inv->subtotal,
                    'total_tax' => $inv->total_tax,
                    'formatted_number' => $inv->formatted_number,
                ];
            })
            ->values()
            ->toArray();

        return [
            'content' => [
                [
                    'type' => 'text',
                    'text' => json_encode([
                        'invoices' => $invoices,
                        'type' => 'leapinvoice',
                    ]),
                ],
            ],
        ];
    }
}
