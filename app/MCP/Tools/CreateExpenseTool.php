<?php

namespace App\MCP\Tools;

use App\Contracts\ExpenseContract;
use App\MCP\Core\ToolInterface;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Validator;

class CreateExpenseTool implements ToolInterface
{
    public function __construct(
        protected ExpenseContract $expenseService
    ) {}

    public function name(): string
    {
        return 'create_expense';
    }

    public function description(): string
    {
        return 'Create a new expense. Use when the user wants to record a business expense such as software subscriptions, office supplies, fuel, travel, rent, or contractor payments.';
    }

    public function schema(): array
    {
        return [
            'type' => 'object',
            'properties' => [
                'expense_name' => [
                    'type' => 'string',
                    'description' => 'Expense title',
                ],
                'category' => [
                    'type' => 'string',
                    'description' => 'Expense category name',
                ],
                'amount' => [
                    'type' => 'number',
                    'description' => 'Expense amount',
                ],
                'currency' => [
                    'type' => 'string',
                    'description' => 'Currency code such as USD, EUR, DKK, PHP',
                ],
                'date' => [
                    'type' => 'string',
                    'description' => 'Expense date',
                ],
                'note' => [
                    'type' => 'string',
                    'description' => 'Optional notes',
                ],
                'customer_name' => [
                    'type' => 'string',
                    'description' => 'Associated customer name',
                ],
                'tax_name' => [
                    'type' => 'string',
                    'description' => 'Tax name',
                ],
                'tax2_name' => [
                    'type' => 'string',
                    'description' => 'Secondary tax name',
                ],
                'paymentmode' => [
                    'type' => 'string',
                    'description' => 'Payment method such as Cash, Bank Transfer, Credit Card',
                ],
                'reference_no' => [
                    'type' => 'string',
                ],
            ],
            'required' => [
                'category',
                'amount',
                'currency',
                'date',
            ],
        ];
    }

    public function execute(array $input, $context): array
    {
        $user = $context->user;
        $recurringOptions = array_map('strval', range(1, 12));
        $recurringOptions[] = 'custom';
        $validator = Validator::make($input, [
            'expense_name' => ['nullable', 'string', 'max:255'],
            'note' => ['nullable', 'string', 'max:1000'],
            'category' => ['required', 'string'],
            'amount' => ['required', 'numeric', 'min:0'],
            'date' => ['required', 'date'],
            'customer_name' => ['nullable', 'string'],
            'currency' => ['required', 'string'],
            'tax_name' => ['nullable', 'string'],
            'tax2_name' => ['nullable', 'string'],
            'billable' => ['nullable', 'boolean'],
            'paymentmode' => ['nullable', 'string', 'max:255'],
            'reference_no' => ['nullable', 'string', 'max:255'],
            'recurring' => ['nullable', Rule::in($recurringOptions)],
            'repeat_every_custom' => ['required_if:recurring,custom', 'nullable', 'integer', 'min:1'],
            'repeat_type_custom' => ['required_if:recurring,custom', 'nullable', Rule::in(['day', 'week', 'month', 'year'])],

        ]);

        if ($validator->fails()) {
            throw ValidationException::withMessages(
                $validator->errors()->toArray()
            );
        }

        $validated = $validator->validated();

        $expense = $this->expenseService->create($validated, $user, false, true);

        return [

            'content' => [
                [
                    'type' => 'text',
                    'text' => json_encode([
                        'expense' => $expense,

                    ]),
                ],

            ],
        ];
    }
}
