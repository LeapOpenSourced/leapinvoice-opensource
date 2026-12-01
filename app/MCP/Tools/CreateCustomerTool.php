<?php

namespace App\MCP\Tools;

use App\Support\Countries;
use App\Contracts\CustomerContract;
use App\Helpers\CustomerDbHelper;
use App\MCP\Core\ToolInterface;
use Illuminate\Validation\ValidationException;
use Validator;

class CreateCustomerTool implements ToolInterface
{
    use CustomerDbHelper;

    public function __construct(protected CustomerContract $customerService)
    {
        //
    }

    public function name(): string
    {
        return 'create_customer';
    }

    public function description(): string
    {
        return 'Create a new customer. Use when the user wants to add a company or customer account. Requires company name, email, and address information.';
    }

    public function schema(): array
    {
        return [
            'type' => 'object',
            'properties' => [
                'name' => [
                    'type' => 'string',
                    'description' => 'Company name',
                ],
                'vat_number' => [
                    'type' => 'string',
                    'description' => 'VAT number',
                ],
                'currency' => [
                    'type' => 'string',
                    'description' => 'Currency code such as DKK, USD, EUR , Default DKK',
                ],
                'address' => [
                    'type' => 'string',
                ],
                'city' => [
                    'type' => 'string',
                ],
                'zip' => [
                    'type' => 'string',
                ],
                'country' => [
                    'type' => 'string',
                ],
                'email' => [
                    'type' => 'string',
                    'description' => 'Company email address',
                ],
            ],
            'required' => [
                'name',
                'country',

            ],
        ];
    }

    public function execute(array $input, $context): array
    {

        $validator = Validator::make($input, [
            'name' => ['required', 'string', 'max:255'],
            'vat_number' => ['nullable', 'string', 'max:50'],
            'currency' => ['nullable', 'string'],
            'address' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:255'],
            'zip' => ['nullable', 'string', 'max:20'],
            'country' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'string', 'email', 'max:255'],
        ]);

        if ($validator->fails()) {
            throw ValidationException::withMessages(
                $validator->errors()->toArray()
            );
        }

        $validated = $validator->validated();

        $perfexData = [
            'company' => $validated['name'],
            'vat' => $validated['vat_number'] ?? '',
            'default_currency' => $validated['currency'] ?? 1,
            'address' => $validated['address'],
            'city' => $validated['city'],
            'zip' => $validated['zip'],
            'datecreated' => now(),
            'country' => Countries::resolveId($validated['country']),
            'company_email' => $validated['email'],
        ];
        $user = $context->user;

        $this->customerService->create($perfexData, $user, true);

        $customer = $this->customerService->get($user, $validated['name']);

        return [

            'content' => [
                [
                    'type' => 'text',
                    'text' => json_encode([
                        'customer' => $customer,

                    ]),
                ],

            ],
        ];
    }
}
