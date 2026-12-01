
        <form method="POST" x-cloak
              enctype="multipart/form-data"
              action="{{ route('file_expenses.store') }}"
              class="space-y-5">

            @csrf

            <div class="border-2 border-dashed border-gray-200 rounded-xl p-6 text-center hover:border-teal-400 transition">

                <input
                    type="file"
                    name="file"
                    class="block w-full text-sm text-gray-600
                           file:mr-4 file:py-2 file:px-4
                           file:rounded-lg file:border-0
                           file:text-sm file:font-medium
                           file:bg-teal-50 file:text-teal-700
                           hover:file:bg-teal-100"
                />

                <p class="text-xs text-gray-400 mt-3">
                   {{ __('Supported formats: PDF,PNG, JPG • Max size: 5MB') }}
                </p>

            </div>


            <div class="bg-gray-50 border border-gray-200 rounded-lg p-4 text-sm">
                <p class="font-medium text-gray-700 mb-2">
                    {{ __('Recommendations') }}
                </p>

                <ul class="space-y-1 text-gray-600 list-disc list-inside">
                    <li> {{ __('Use clear scans or photos') }}</li>
                    <li>{{ __('Upload receipts promptly') }}</li>
                </ul>
            </div>

            <button
                type="submit"
                class="group inline-flex items-center gap-2
                          px-4 sm:px-6 py-2.5 sm:py-3
                          rounded-xl
                          bg-teal-500 text-white
                          hover:bg-teal-600
                          font-medium text-sm sm:text-base
                          transition-all duration-300
                          shadow-md hover:shadow-lg
                          hover:scale-[1.03]">
               {{ __('Upload') }}
            </button>

        </form>