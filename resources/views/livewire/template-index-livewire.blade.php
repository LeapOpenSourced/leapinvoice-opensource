<div class="relative min-h-screen bg-gray-50">

    <!-- Page Header -->
    <div class="sticky top-0 z-5 bg-gray-50/90 backdrop-blur border-b">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight">
                    {{ __('templates.title') }}
                </h1>
                <p class="text-sm text-gray-500">
                    {{ __('templates.subtitle') }}
                </p>
            </div>
            @if (auth()->user()->is_admin)
                <button wire:click="openForm" class="group inline-flex items-center gap-2
                                   px-5 sm:px-6 py-2.5
                                   rounded-xl
                                   bg-teal-500 text-white
                                   hover:bg-teal-600
                                   text-sm sm:text-base font-semibold
                                   transition-all duration-300
                                   shadow-md hover:shadow-lg
                                   hover:scale-[1.03]
                                   focus:outline-none
                                   focus:ring-2 focus:ring-teal-500/30">

                    <svg class="w-5 h-5 transition-transform duration-300
                                   group-hover:rotate-90" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>

                    {{ __('templates.new_template') }}
                </button>
            @endif
        </div>
    </div>

    <!-- Content -->
    <div class="max-w-7xl mx-auto px-6 py-6">

        <!-- Templates Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @forelse ($templates as $template)
                <div x-data="{ open: false }" wire:key="template-{{ $template->id }}"
                    class="p-4 bg-white rounded-xl shadow-sm hover:shadow-md transition relative">

                    <div class="flex justify-between items-start">

                        <!-- Template Info -->
                        <div class="flex-1 pr-4">
                            <h3 class="font-semibold text-lg text-gray-900">{{ $template->name }}</h3>
                            @if ($template->description)
                                <p class="text-sm text-gray-500 mt-1">{{ $template->description }}</p>
                            @endif

                            <!-- Open modal button -->
                            <button @click="open = true" class="mt-2 text-xs text-teal-600 hover:underline">
                                {{ __('templates.show_details') }}
                            </button>
                        </div>

                        <!-- Action Badges -->
                        @if (auth()->user()->is_admin)
                            <div class="flex flex-col sm:flex-row gap-2">
                                <button x-on:click="@this.editTemplate({{ $template->id }})"
                                    class="px-3 py-1.5 text-sm font-medium rounded-full bg-blue-50 text-blue-600 hover:bg-blue-100 transition">
                                    {{ __('templates.edit') }}
                                </button>

                                <button x-on:click="@this.confirmDelete({{ $template->id }})"
                                    class="px-3 py-1.5 text-sm font-medium rounded-full bg-red-50 text-red-600 hover:bg-red-100 transition">
                                    {{ __('templates.delete') }}
                                </button>
                            </div>
                        @endif
                    </div>

                    <!-- Modal -->
                    <div x-show="open" x-cloak x-transition.opacity @keydown.escape.window="open = false"
                        class="fixed inset-0 z-50 flex items-center justify-center bg-black/40">
                        <!-- Backdrop click -->
                        <div @click="open = false" class="absolute inset-0"></div>

                        <!-- Modal box -->
                        <div x-transition
                            class="relative bg-white rounded-xl shadow-lg w-full max-w-md p-6 overflow-y-auto max-h-[80vh]">
                            <h3 class="font-semibold text-lg mb-4">{{ $template->name }}
                                {{ __('templates.details_title') }}
                            </h3>

                            <div class="text-sm text-gray-700 space-y-4">
                                <!-- Payment Modes -->
                                @if (!empty($template->payment_modes))
                                    <div>
                                        <span class="font-medium">{{ __('templates.payment_modes') }}</span>
                                        <ul class="mt-1 list-disc list-inside text-gray-600">
                                            @foreach ($template->payment_modes as $mode)
                                                <li>
                                                    <span class="font-medium">{{ $mode['name'] }}</span>
                                                    @if (!empty($mode['description']))
                                                        — {{ $mode['description'] }}
                                                    @endif
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                <!-- Expense Categories -->
                                @if (!empty($template->expense_categories))
                                    <div>
                                        <span class="font-medium">{{ __('templates.expense_categories') }}</span>
                                        <ul class="mt-1 list-disc list-inside text-gray-600">
                                            @foreach ($template->expense_categories as $cat)
                                                <li>
                                                    <span class="font-medium">{{ $cat['name'] }}</span>
                                                    @if (!empty($cat['description']))
                                                        — {{ $cat['description'] }}
                                                    @endif
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                <!-- Taxes -->
                                @if (!empty($template->taxes))
                                    <div>
                                        <span class="font-medium">{{ __('templates.taxes') }}</span>
                                        <ul class="mt-1 list-disc list-inside text-gray-600">
                                            @foreach ($template->taxes as $tax)
                                                <li>
                                                    <span class="font-medium">{{ $tax['name'] }}</span>
                                                    @if (isset($tax['rate']))
                                                        — {{ $tax['rate'] }}%
                                                    @endif
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                            </div>

                            <!-- Actions -->
                            <div class="mt-6 flex justify-between items-center">
                                <button @click="open = false"
                                    class="px-4 py-2 rounded-lg bg-gray-100 text-gray-700 hover:bg-gray-200 transition">
                                    {{ __('templates.close') }}
                                </button>
                                <button x-on:click=" @this.applyTemplate({{ $template->id }});"
                                    class="px-4 py-2 rounded-lg bg-teal-50 text-teal-600 hover:bg-teal-100 transition">
                                    {{ __('templates.apply_template') }}
                                </button>
                            </div>

                            <!-- Notification -->
                            @if (session()->has('success'))
                                <div class="mt-3 p-3 bg-teal-100 text-teal-700 rounded transition">
                                    {{ session('success') }}
                                </div>
                            @endif
                        </div>
                    </div>

                </div>
            @empty
                <div class="col-span-full flex flex-col items-center justify-center py-20 text-center">
                    <div class="w-12 h-12 rounded-full bg-gray-200 flex items-center justify-center mb-4">
                        📄
                    </div>
                    <h3 class="text-lg font-semibold">{{ __('templates.no_templates_title') }}</h3>
                    <p class="text-sm text-gray-500 max-w-sm mt-1">{{ __('templates.no_templates_desc') }}</p>

                    @if (auth()->user()->is_admin)
                        <button wire:click="openForm" class="mt-6 px-4 py-2 bg-black text-teal-500 rounded-lg text-sm">
                            {{ __('templates.create_template') }}
                        </button>
                    @endif
                </div>
            @endforelse

        </div>

        {{-- Overlay --}}
        @if ($showForm && auth()->user()->is_admin)
            <div class="fixed inset-0 bg-black/40 backdrop-blur-sm z-40" wire:click="closeForm"></div>
        @endif

        {{-- Slide-over Panel --}}
        @if ($showForm && auth()->user()->is_admin)
            <div class="fixed top-0 right-0 h-full w-full max-w-2xl
                            bg-white shadow-2xl z-50 flex flex-col">

                <!-- Slide Header -->
                <div class="sticky top-0 bg-white border-b px-6 py-4 flex justify-between items-center">
                    <div>
                        <h2 class="text-lg font-semibold">{{ __('templates.slide_header_title') }}</h2>
                        <p class="text-sm text-gray-500">{{ __('templates.slide_header_subtitle') }}</p>
                    </div>

                    <button wire:click="closeForm"
                        class="w-9 h-9 rounded-full hover:bg-gray-100 flex items-center justify-center">
                        ✕
                    </button>
                </div>

                <!-- Form Body -->
                <div class="flex-1 overflow-y-auto px-6 py-12" style="max-height: 100vh">
                    <livewire:template-form :templateId="$editingTemplateId"
                        wire:key="template-form-{{ $editingTemplateId ?? 'new' }}" />
                </div>

                <!-- Footer (future actions) -->
                <div class="border-t px-6 py-4 bg-gray-50 text-sm text-gray-500">
                    {{ __('templates.footer_info') }}
                </div>
            </div>
        @endif

        @if ($deleteId && auth()->user()->is_admin)
            <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/40">
                <div class="bg-white rounded-xl shadow-lg w-full max-w-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-900">{{ __('templates.delete_modal_title') }}</h3>
                    <p class="text-sm text-gray-600 mt-2">{{ __('templates.delete_modal_desc') }}</p>

                    <div class="mt-6 flex justify-end gap-3">
                        <button wire:click="cancelDelete" class="px-4 py-2 text-sm rounded-lg border">
                            {{ __('templates.cancel') }}
                        </button>

                        <button wire:click="deleteTemplate"
                            class="px-4 py-2 text-sm rounded-lg bg-red-600 text-white hover:bg-red-700">
                            {{ __('templates.delete') }}
                        </button>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>