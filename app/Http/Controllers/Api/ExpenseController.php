<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;

class ExpenseController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'expense_name' => ['nullable', 'string', 'max:255'],
            'note' => ['nullable', 'string', 'max:1000'],
            'category' => ['required', 'integer'],
            'amount' => ['required', 'numeric'],
            'date' => ['required', 'date'],
            'clientid' => ['nullable', 'integer'],
            'currency' => ['required', 'integer'],
            'tax' => ['nullable', 'integer'],
            'tax2' => ['nullable', 'integer'],
            'paymentmode' => ['nullable', 'integer'],
            'reference_no' => ['nullable', 'string', 'max:255'],
            'recurring' => ['nullable', 'string', 'max:50'],
            'repeat_every_custom' => ['nullable', 'integer'],
            'repeat_type_custom' => ['nullable', 'string', 'max:50'],
        ]);

        if ($validator->fails()) {
            return $this->validationErrorResponse($validator->errors()->toArray(), 'Expense Add Fail');
        }

        $crmConfig = $this->crmConfig();
        if ($crmConfig['missing']) {
            return response()->json([
                'status' => false,
                'message' => 'CRM integration is not configured.',
            ], 500);
        }

        $token = trim((string) $request->header('authtoken'));
        if ($token === '') {
            return response()->json([
                'status' => false,
                'message' => 'Authentication token is required.',
            ], 401);
        }

        $payload = $this->expensePayload($validator->validated());
        $response = Http::withHeaders([
            'authtoken' => $token,
        ])->post($crmConfig['base_url'].'/api/expenses', $payload);

        return $this->proxyResponse($response, 'Expense Add Fail');
    }

    public function show(Request $request, string $expenseId): JsonResponse
    {
        $crmConfig = $this->crmConfig();
        if ($crmConfig['missing']) {
            return response()->json([
                'status' => false,
                'message' => 'CRM integration is not configured.',
            ], 500);
        }

        $token = trim((string) $request->header('authtoken'));
        if ($token === '') {
            return response()->json([
                'status' => false,
                'message' => 'Authentication token is required.',
            ], 401);
        }

        $response = Http::withHeaders([
            'authtoken' => $token,
        ])->get($crmConfig['base_url'].'/api/expenses/'.$expenseId);

        return $this->proxyResponse($response, 'No data were found.');
    }

    public function destroy(Request $request, string $expenseId): JsonResponse
    {
        $crmConfig = $this->crmConfig();
        if ($crmConfig['missing']) {
            return response()->json([
                'status' => false,
                'message' => 'CRM integration is not configured.',
            ], 500);
        }

        $token = trim((string) $request->header('authtoken'));
        if ($token === '') {
            return response()->json([
                'status' => false,
                'message' => 'Authentication token is required.',
            ], 401);
        }

        $response = Http::withHeaders([
            'authtoken' => $token,
        ])->delete($crmConfig['base_url'].'/api/expenses/'.$expenseId);

        return $this->proxyResponse($response, 'Expense Delete Fail');
    }

    private function crmConfig(): array
    {
        $baseUrl = trim((string) config('services.perfex_crm.base_url'));

        return [
            'base_url' => rtrim($baseUrl, '/'),
            'missing' => $baseUrl === '',
        ];
    }

    private function expensePayload(array $validated): array
    {
        $payload = [
            'expense_name' => $validated['expense_name'] ?? null,
            'note' => $validated['note'] ?? null,
            'category' => $validated['category'],
            'amount' => $validated['amount'],
            'date' => $validated['date'],
            'clientid' => $validated['clientid'] ?? null,
            'currency' => $validated['currency'],
            'tax' => $validated['tax'] ?? null,
            'tax2' => $validated['tax2'] ?? null,
            'paymentmode' => $validated['paymentmode'] ?? null,
            'reference_no' => $validated['reference_no'] ?? null,
            'recurring' => $validated['recurring'] ?? null,
            'repeat_every_custom' => $validated['repeat_every_custom'] ?? null,
            'repeat_type_custom' => $validated['repeat_type_custom'] ?? null,
        ];

        return array_filter($payload, static fn ($value) => $value !== null && $value !== '');
    }

    private function proxyResponse($response, string $fallbackMessage): JsonResponse
    {
        $statusCode = $response->status();
        $json = $response->json();

        if ($response->ok() && is_array($json)) {
            if (data_get($json, 'status') === false) {
                $errorStatus = $fallbackMessage === 'No data were found.' ? 404 : 400;

                return response()->json($json, $errorStatus);
            }

            return response()->json($json, $statusCode);
        }

        return response()->json([
            'status' => false,
            'message' => (string) data_get($json, 'message', $fallbackMessage),
        ], $statusCode >= 400 ? $statusCode : 400);
    }

    private function validationErrorResponse(array $errors, string $message): JsonResponse
    {
        $flatErrors = [];

        foreach ($errors as $field => $fieldErrors) {
            $flatErrors[$field] = is_array($fieldErrors) && $fieldErrors !== []
                ? $fieldErrors[0]
                : 'Invalid value.';
        }

        return response()->json(array_merge([
            'status' => false,
            'message' => $message,
        ], $flatErrors), 422);
    }
}
