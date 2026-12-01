<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use App\Support\TenantQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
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

        $slug = $this->tenantSlug($request);
        if ($slug === null) {
            return $this->noTenantResponse();
        }

        $payload = $this->expensePayload($validator->validated());
        $payload['addedfrom'] = $request->user()->id;
        $payload['dateadded'] = now();

        $id = TenantQuery::table('expenses', $slug)->insertGetId($payload);

        return response()->json([
            'status' => true,
            'message' => 'Expense Added Successfully',
            'id' => $id,
        ]);
    }

    public function show(Request $request, string $expenseId): JsonResponse
    {
        $slug = $this->tenantSlug($request);
        if ($slug === null) {
            return $this->noTenantResponse();
        }

        $expense = TenantQuery::table('expenses', $slug)->where('id', (int) $expenseId)->first();

        if (! $expense) {
            return response()->json(['status' => false, 'message' => 'No data were found.'], 404);
        }

        return response()->json($expense);
    }

    public function destroy(Request $request, string $expenseId): JsonResponse
    {
        $slug = $this->tenantSlug($request);
        if ($slug === null) {
            return $this->noTenantResponse();
        }

        $deleted = TenantQuery::table('expenses', $slug)->where('id', (int) $expenseId)->delete();

        if (! $deleted) {
            return response()->json(['status' => false, 'message' => 'Expense Delete Fail'], 404);
        }

        return response()->json(['status' => true, 'message' => 'Expense Deleted Successfully']);
    }

    private function tenantSlug(Request $request): ?string
    {
        $tenantId = $request->user()?->tenant_id;

        return $tenantId ? Tenant::whereKey($tenantId)->value('slug') : null;
    }

    private function noTenantResponse(): JsonResponse
    {
        return response()->json([
            'status' => false,
            'message' => 'Your account is not linked to a company yet.',
        ], 409);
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
