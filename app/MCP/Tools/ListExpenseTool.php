<?php

namespace App\MCP\Tools;

use App\Contracts\ExpenseContract;
use App\Helpers\InvoiceDbHelper;
use App\MCP\Core\ToolInterface;

class ListExpenseTool implements ToolInterface
{
    use InvoiceDbHelper;

    public function __construct(protected ExpenseContract $expenseService)
    {
        //
    }

    public function name(): string
    {
        return 'list_expenses';
    }

    public function description(): string
    {
        return 'List the most recent expenses belonging to the authenticated account. Use when the user asks to view, list, show, retrieve, or search expenses.';
    }

    public function schema(): array
    {
        return [
            'type' => 'object',
            'properties' => [
                'search' => [
                    'type' => 'string',
                    'description' => 'Search expenses by supplier, description, category, reference, or receipt number.',
                ],
                'dateFrom' => [
                    'type' => 'string',
                    'description' => 'Filter expenses from this date (YYYY-MM-DD).',
                ],
                'dateTo' => [
                    'type' => 'string',
                    'description' => 'Filter expenses up to this date (YYYY-MM-DD).',
                ],
                'limit' => [
                    'type' => 'integer',
                    'description' => 'Maximum number of expenses to return.',
                    'default' => 5,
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
        $limit = $input['limit'] ?? 5;

        $user = $context->user;
        if ($user->hasEconomic()) {
            return [
                'content' => [
                    [
                        'type' => 'text',
                        'text' => json_encode([
                            'expenses' => $this->expenseService->fetchEconomicExpenses($user, $limit),
                            'type' => 'e-conomic',
                        ]),
                    ],
                ],
            ];
        }

        $expenses = $this->expenseService->list(
            $user,
            $search,
            $dateTo,
            $dateFrom
        );

        // Apply limit here if the service doesn't already support it.
        if (is_iterable($expenses)) {
            $expenses = collect($expenses)->take($limit)->values();
        }

        return [
            'content' => [
                [
                    'type' => 'text',
                    'text' => json_encode([
                        'expenses' => $expenses,
                        'type' => 'leapinvoice',
                    ]),
                ],
            ],
        ];
    }
}
