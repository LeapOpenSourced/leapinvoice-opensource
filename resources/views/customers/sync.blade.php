<x-app-layout>
    <div class="min-h-screen flex items-center justify-center bg-gray-50 px-4">
        <div class="bg-white rounded-2xl shadow-lg max-w-md w-full  text-center p-4">

            {{-- Icon / Illustration --}}
            <x-slot name="header">

            </x-slot>


            {{-- Flash message --}}
            @if (session('info'))
                <div class="bg-blue-50 border border-blue-200 text-blue-700 px-4 py-3 rounded-lg mb-4">
                    {{ session('info') }}
                </div>
            @endif

            @if (session('success'))
                <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-4">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-4">
                    {{ session('error') }}
                </div>
            @endif

            {{-- Main message --}}
            @if (Session::get('tenant_synced') && auth()->user()->tenant_id !== null)
                <h1 class="text-2xl font-bold text-gray-800 mb-2">Account Synced!</h1>
                <p class="text-gray-600 mb-6">
                    Successfully synced your account.
                </p>
            @else
                <h1 class="text-2xl font-bold text-gray-800 mb-2">Account Not Yet Synced</h1>
                <p class="text-gray-600 mb-6">
                    Your account is not yet synced to the CRM. Please continue to complete the syncing process.
                </p>
                {{-- Continue button --}}
                <form method="POST" action="{{ route('tenant.sync.acc', ['locale' => app()->getLocale()]) }}">
                    @csrf
                    <button type="submit"
                        class="w-full inline-block px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg shadow-md transition transform hover:scale-105">
                        Continue to Sync
                    </button>
                </form>
            @endif



            {{-- Optional link for help --}}
            <p class="text-gray-500 mt-4 text-sm">
                Need help? <a href="" class="text-blue-600 hover:underline">Contact Support</a>
            </p>
        </div>
    </div>
</x-app-layout>
