<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4">
            <x-breadcrumbs :items="[
                ['label' => 'Dashboard', 'url' => route('dashboard', ['locale' => app()->getLocale()])],
                ['label' => 'Tickets', 'url' => route('profile.support.tickets', ['locale' => app()->getLocale()])],
                ['label' => 'Submit Ticket'],
            ]" />
        </div>
    </x-slot>

    {{-- PAGE WRAPPER --}}
    <div class="flex justify-center py-12 px-4">
        <div class="w-full max-w-2xl">

            {{-- CARD --}}
            <div class="bg-white border border-gray-100 rounded-2xl shadow-lg overflow-hidden">

                {{-- TOP ACCENT BAR --}}
                <div class="h-2 bg-gradient-to-r from-teal-400 to-teal-600"></div>

                <div class="p-8 space-y-6">
                    @if (session('error'))
                        <div class="mb-6 rounded-lg border border-red-200 bg-red-50 p-4 text-red-700">
                            <div class="flex items-center gap-2">
                                <svg class="w-5 h-5 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v4a1 1 0 002 0V7zm-1 8a1.5 1.5 0 100-3 1.5 1.5 0 000 3z"
                                        clip-rule="evenodd" />
                                </svg>

                                <span class="font-medium">
                                    {{ session('error') }}
                                </span>
                            </div>
                        </div>
                    @endif
                    @if (session('success'))
                        <div class="bg-white border border-gray-100 rounded-2xl shadow-lg p-10 text-center">

                            <div
                                class="mx-auto w-14 h-14 bg-teal-100 rounded-full flex items-center justify-center mb-4">
                                <svg class="w-7 h-7 text-teal-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.707a1 1 0 00-1.414-1.414L9 10.172 7.707 8.879a1 1 0 10-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                        clip-rule="evenodd" />
                                </svg>
                            </div>

                            <h2 class="text-xl font-semibold text-gray-900">
                                Ticket Submitted
                            </h2>

                            <p class="mt-2 text-sm text-gray-500">
                                We’ve received your request and will get back to you shortly.
                            </p>

                            <a href="{{ url()->current() }}"
                                class="inline-block mt-6 px-5 py-2 bg-teal-600 text-white rounded-lg hover:bg-teal-700 transition">
                                Submit Another Ticket
                            </a>
                        </div>
                    @else
                        <form method="POST" action="{{ route('profile.support.submit') }}" class="space-y-6"
                            enctype="multipart/form-data">
                            @csrf

                            {{-- SUBJECT --}}
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">
                                    Subject
                                </label>
                                <input type="text" name="subject" required
                                    class="w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500 shadow-sm"
                                    placeholder="e.g. I can't access my account">
                            </div>

                            {{-- MESSAGE --}}
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">
                                    Message
                                </label>
                                <textarea name="message" rows="6" required
                                    class="w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500 shadow-sm"
                                    placeholder="Describe your issue in detail..."></textarea>
                            </div>

                            <div x-data="fileUpload()" class="space-y-2">

                                <label class="block text-sm font-semibold text-gray-700 mb-1">
                                    Attachment (optional)
                                </label>

                                <input type="file" name="attachment" x-ref="file" @change="previewFile"
                                    class="hidden">

                                {{-- Upload Button --}}
                                <button type="button" @click="$refs.file.click()"
                                    class="w-full flex items-center justify-center gap-2 px-4 py-3 rounded-lg border border-dashed border-gray-300 hover:border-teal-400 hover:bg-teal-50 transition">

                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="size-6">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5" />
                                    </svg>


                                    <span class="text-sm text-gray-600">
                                        Click to upload a file
                                    </span>
                                </button>

                                {{-- Preview --}}
                                <template x-if="fileName">
                                    <div
                                        class="flex items-center justify-between bg-gray-50 border rounded-lg px-3 py-2">

                                        <div class="flex items-center gap-2 text-sm text-gray-700">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                                stroke-width="1.5" stroke="currentColor" class="size-6">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5" />
                                            </svg>


                                            <span x-text="fileName"></span>
                                        </div>

                                        <button type="button" @click="clearFile"
                                            class="text-xs text-red-500 hover:text-red-700">
                                            Remove
                                        </button>
                                    </div>
                                </template>

                            </div>



                            {{-- BUTTON --}}
                            <div class="flex justify-end">
                                <button type="submit"
                                    class="px-6 py-2.5 bg-teal-600 text-white font-medium rounded-lg shadow-sm hover:bg-teal-700 focus:ring-2 focus:ring-teal-500 focus:ring-offset-2 transition">
                                    Submit Ticket
                                </button>
                            </div>

                        </form>
                    @endif

                </div>
            </div>

        </div>
    </div>
    <script>
        function fileUpload() {
            return {
                fileName: null,

                previewFile(event) {
                    const file = event.target.files[0];
                    if (!file) return;

                    this.fileName = file.name;
                },

                clearFile() {
                    this.fileName = null;
                    this.$refs.file.value = '';
                }
            }
        }
    </script>
</x-app-layout>
