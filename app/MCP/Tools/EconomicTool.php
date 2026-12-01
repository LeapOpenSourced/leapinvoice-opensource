<?php

namespace App\MCP\Tools;

use App\Contracts\InvoiceContract;
use App\Contracts\NavContract;
use Illuminate\Validation\ValidationException;
use Validator;

class EconomicTool
{
    /**
     * Create a new class instance.
     */
    public function __construct(protected InvoiceContract $invoiceService, protected NavContract $navService
    ) {
        //
    }

    public function name(): string
    {
        return 'create_e-conomic_invoice';
    }

    public function description(): string
    {
        return 'Create a new invoice in e-conomic for the authenticated company. The invoice can optionally be booked immediately.';
    }

    public function schema(): array
    {
        return [
            'type' => 'object',
            'properties' => [
                'customer_id' => [
                    'type' => 'integer',
                    'description' => 'The customer ID in e-conomic.',
                ],

                'payment_mode' => [
                    'type' => 'integer',
                    'description' => 'Payment term or payment mode number.',
                ],

                'note' => [
                    'type' => 'string',
                    'description' => 'Optional internal note for the invoice.',
                ],

                'invoice_date' => [
                    'type' => 'string',
                    'format' => 'date',
                    'description' => 'Invoice date (YYYY-MM-DD).',
                ],

                'due_date' => [
                    'type' => 'string',
                    'format' => 'date',
                    'description' => 'Optional due date. Must be on or after the invoice date.',
                ],

                'billing_street' => [
                    'type' => 'string',
                    'description' => 'Billing street address.',
                ],

                'billing_city' => [
                    'type' => 'string',
                    'description' => 'Billing city.',
                ],

                'billing_zip' => [
                    'type' => 'string',
                    'description' => 'Billing ZIP or postal code.',
                ],

                'billing_country' => [
                    'type' => 'string',
                    'description' => 'Billing country.',
                ],

                'layout_number' => [
                    'type' => 'integer',
                    'description' => 'Invoice layout number from e-conomic.',
                ],

                'vat_zone_number' => [
                    'type' => 'integer',
                    'description' => 'VAT zone number.',
                ],

                'book_invoice' => [
                    'type' => 'boolean',
                    'description' => 'Whether the invoice should be booked immediately after creation.',
                    'default' => false,
                ],

                'items' => [
                    'type' => 'array',
                    'description' => 'Invoice line items.',
                    'minItems' => 1,
                    'items' => [
                        'type' => 'object',
                        'properties' => [
                            'description' => [
                                'type' => 'string',
                                'description' => 'Description of the line item.',
                            ],
                            'qty' => [
                                'type' => 'number',
                                'description' => 'Quantity.',
                            ],
                            'rate' => [
                                'type' => 'number',
                                'description' => 'Unit price excluding VAT.',
                            ],
                            'product_number' => [
                                'type' => 'string',
                                'description' => 'Optional product number from e-conomic.',
                            ],
                        ],
                        'required' => [
                            'description',
                            'qty',
                            'rate',
                        ],
                        'additionalProperties' => false,
                    ],
                ],
            ],

            'required' => [
                'customer_id',
                'payment_mode',
                'invoice_date',
                'billing_street',
                'layout_number',
                'vat_zone_number',
                'items',
            ],

            'additionalProperties' => false,
        ];
    }

    public function execute(array $input, $context): array
    {
        $user = $context->user;
        if (! $user->hasEconomic()) {
            return [
                'content' => [
                    [
                        'type' => 'text',
                        'text' => 'The e-conomic integration has not been configured for this account yet. Please ask the user to connect their e-conomic account from Settings or Profile Settings before attempting to create or manage invoices.',
                    ],
                ],
            ];
        }
        $validator = Validator::make($input, [
            'customer_id' => ['required', 'integer'],
            'payment_mode' => ['required', 'integer'],
            'note' => ['nullable', 'string', 'max:1000'],
            'invoice_date' => ['required', 'date'],
            'due_date' => ['nullable', 'date', 'after_or_equal:invoice_date'],
            'billing_street' => ['required', 'string', 'max:255'],
            'billing_city' => ['nullable', 'string', 'max:255'],
            'billing_zip' => ['nullable', 'string', 'max:50'],
            'billing_country' => ['nullable', 'string', 'max:50'],
            'layout_number' => ['required', 'integer'],
            'vat_zone_number' => ['required', 'integer'],
            'book_invoice' => ['nullable', 'boolean'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.description' => ['required', 'string', 'max:2500'],
            'items.*.qty' => ['required', 'numeric', 'min:0.01'],
            'items.*.rate' => ['required', 'numeric', 'min:0'],
            'items.*.product_number' => ['nullable', 'string', 'max:25'],
        ]);

        if ($validator->fails()) {
            throw ValidationException::withMessages(
                $validator->errors()->toArray()
            );
        }

        $validated = $validator->validated();

        $this->invoiceService->economicStore($validated, $user);

        return [
            'content' => [

            ],
        ];
    }
}
