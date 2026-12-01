<x-app-layout>
    @paddleJS

    <div class="max-w-5xl mx-auto px-6 py-12">
        <div class="bg-white rounded-2xl shadow-sm border p-8">
            <h1 class="text-2xl font-semibold text-slate-900">Complete your Paddle checkout</h1>
            <p class="mt-2 text-sm text-slate-600">This page renders the Paddle checkout using the documented Cashier Paddle flow.</p>

            <div class="mt-8">
                <x-paddle-button :checkout="$checkout" class="inline-flex items-center justify-center rounded-lg bg-teal-600 px-6 py-3 text-sm font-semibold text-white hover:bg-teal-700">
                    Continue to checkout
                </x-paddle-button>
            </div>
        </div>
    </div>
</x-app-layout>
