<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <x-breadcrumbs :items="[
        ['label' => __('bank_expense.Dashboard'), 'url' => route('dashboard', ['locale' => app()->getLocale()])],
        ['label' => __('bank_expense.bank_statement'), 'url' => route('bank_statements.index', ['locale' => app()->getLocale()])],
        ['label' => $bankStatementFile->original_name],

    ]" />
        </div>
    </x-slot>

    @livewire('bank-statement-expense-livewire', ['bankStatement_id' => $bankStatementFile->id])
</x-app-layout>