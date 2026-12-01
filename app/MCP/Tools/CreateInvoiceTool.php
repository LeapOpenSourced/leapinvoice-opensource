<?php

namespace App\MCP\Tools;

use App\Contracts\InvoiceContract;
use App\Contracts\NavContract;
use App\MCP\Core\ToolInterface;
use Illuminate\Validation\ValidationException;
use Validator;

class CreateInvoiceTool implements ToolInterface
{
    public function __construct(
        protected InvoiceContract $invoiceService, protected NavContract $navService
    ) {}

    public function name(): string
    {
        return 'create_invoice';
    }

    public function description(): string
    {
        return 'Search for a customer. Prefer VAT number if provided, otherwise use company name. Use this tool before creating invoices if customer_id is unknown. 
        Default due day may be 14 days from now.';
    }

    public function schema(): array
    {
        return [
            'type' => 'object',
            'properties' => [
                'vat_number' => [
                    'type' => 'string',
                    'description' => 'Customer VAT number (optional)',
                ],

                'company_name' => [
                    'type' => 'string',
                    'description' => 'Customer company name',
                ],

                'payment_mode' => [
                    'type' => 'string',
                    'description' => 'Payment method such as Bank Transfer, Cash, Credit Card, PayPal',
                ],

                'invoice_date' => [
                    'type' => 'string',
                    'description' => 'Invoice date (Y-m-d)',
                ],

                'due_date' => [
                    'type' => 'string',
                    'description' => 'Due date (Y-m-d)',
                ],

                'note' => [
                    'type' => 'string',
                    'description' => 'Optional note',
                ],

                'billing_street' => [
                    'type' => 'string',
                ],

                'billing_city' => [
                    'type' => 'string',
                ],

                'billing_state' => [
                    'type' => 'string',
                ],

                'billing_zip' => [
                    'type' => 'string',
                ],

                'billing_country' => [
                    'type' => 'string',
                ],

                'items' => [
                    'type' => 'array',
                    'description' => 'Invoice line items',
                    'items' => [
                        'type' => 'object',
                        'properties' => [
                            'description' => [
                                'type' => 'string',
                                'description' => 'Item description',
                            ],
                            'qty' => [
                                'type' => 'number',
                                'description' => 'Quantity',
                            ],
                            'rate' => [
                                'type' => 'number',
                                'description' => 'Unit price',
                            ],
                            'tax_id' => [
                                'type' => 'integer',
                                'description' => 'Tax ID (optional)',
                            ],
                        ],
                        'required' => [
                            'description',
                            'qty',
                            'rate',
                        ],
                    ],
                ],
            ],

            'required' => [
                'company_name',
                'payment_mode',
                'invoice_date',
                'billing_street',
                'items',
            ],
        ];
    }

    public function execute(array $input, $context): array
    {
        $user = $context->user;

        $validator = Validator::make($input, [
            'vat_number' => ['nullable', 'string'],

            'company_name' => ['nullable', 'string'],
            'payment_mode' => ['required', 'string'],
            'note' => ['nullable', 'string'],
            'invoice_date' => ['required', 'date'],
            'due_date' => ['nullable', 'date', 'after_or_equal:invoice_date'],

            'billing_street' => ['required', 'string', 'max:255'],
            'billing_city' => ['nullable', 'string', 'max:255'],
            'billing_state' => ['nullable', 'string', 'max:255'],
            'billing_zip' => ['nullable', 'string', 'max:50'],
            'billing_country' => ['nullable', 'string', 'max:50'],

            'include_shipping' => ['nullable', 'boolean'],
            'shipping_street' => ['nullable', 'string', 'max:255'],
            'shipping_city' => ['nullable', 'string', 'max:255'],
            'shipping_state' => ['nullable', 'string', 'max:255'],
            'shipping_zip' => ['nullable', 'string', 'max:50'],
            'shipping_country' => ['nullable', 'string', 'max:50'],

            'items' => ['required', 'array', 'min:1'],
            'items.*.description' => ['nullable', 'string', 'max:255'],
            'items.*.qty' => ['nullable', 'numeric', 'min:0.01'],
            'items.*.rate' => ['nullable', 'numeric', 'min:0'],
            'items.*.tax_id' => ['nullable', 'integer'],
        ]);

        if ($validator->fails()) {
            throw ValidationException::withMessages(
                $validator->errors()->toArray()
            );
        }

        $validated = $validator->validated();

        // Your actual invoice creation
        $result = $this->invoiceService->store(
            $validated,
            $user,
            $this->navService, true
        );

        if (! ($result['success'] ?? false)) {
            return [
                'success' => false,
                'error' => [
                    'message' => $result['message'] ?? 'Error',
                    'code' => 'INVOICE_CREATE_FAILED',
                    'details' => $result['message'] ?? null,
                ],
            ];

        }

        return [

            'content' => [
                [
                    'type' => 'text',
                    'text' => json_encode([
                        'invoice' => $result,

                    ]),
                ],

            ],
        ];
    }
}
