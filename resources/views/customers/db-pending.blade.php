<x-app-layout>
    <div class="min-h-screen flex items-center justify-center bg-gray-50 px-4">
        <div class="bg-white rounded-2xl shadow-lg max-w-md w-full text-center p-6">
            <x-slot name="header">

            </x-slot>


            {{-- Flash messages (optional) --}}
            @if (session('success'))
                <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-4">
                    {{ session('success') }}
                </div>
            @elseif (session('info'))
                <div class="bg-blue-50 border border-blue-200 text-blue-700 px-4 py-3 rounded-lg mb-4">
                    {{ session('info') }}
                </div>
            @endif


            {{-- Main message --}}
            <h1 class="text-2xl font-bold text-gray-800 mb-2">
                Setting Up Your Workspace
            </h1>

            <p class="text-gray-600 mb-4">
                Your database is currently being created and synchronized.
                This usually takes less than a minute.
            </p>

            <p class="text-sm text-gray-500 mb-6">
                You don’t need to do anything. This page will refresh automatically
                once everything is ready.
            </p>

            {{-- Manual refresh --}}
            <button onclick="location.reload()"
                class="w-full px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg shadow-md transition">
                Refresh Status
            </button>

            {{-- Help --}}
            <p class="text-gray-500 mt-4 text-sm">
                Need help?
                <a href="#" class="text-blue-600 hover:underline">Contact Support</a>
            </p>
        </div>
    </div>

    {{-- Auto refresh every 5 seconds --}}
    <script>
        setTimeout(() => location.reload(), 30000);
    </script>
</x-app-layout>
