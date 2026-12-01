@if(session()->has('toast'))
    <div x-data="toastSystem(@js(session('toast')))" x-init="init()" x-show="show" x-transition
        class="fixed bottom-6 right-6 z-50 w-96">
        <div :class="containerClass" class="rounded-2xl shadow-xl p-4 flex gap-3">

            {{-- ICON --}}
            <div class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0" :class="iconBg">

                <span x-text="icon"></span>
            </div>

            {{-- CONTENT --}}
            <div class="flex-1">
                <p class="font-semibold" x-text="data.title"></p>
                <p class="text-sm opacity-80 mt-1" x-text="data.message"></p>
            </div>

            {{-- CLOSE --}}
            <button @click="close()" class="opacity-60 hover:opacity-100">
                ✕
            </button>

        </div>
    </div>

    <script>
        function toastSystem(data) {
            return {
                show: true,
                data,

                init() {
                    setTimeout(() => {
                        this.show = false;
                    }, 5000);
                },

                close() {
                    this.show = false;
                },

                get containerClass() {
                    switch (this.data.type) {
                        case 'success':
                            return 'bg-emerald-600 text-white';
                        case 'warning':
                            return 'bg-amber-500 text-white';
                        case 'security':
                            return 'bg-slate-900 text-white';
                        case 'error':
                            return 'bg-red-600 text-white';
                        default:
                            return 'bg-slate-900 text-white';
                    }
                },

                get iconBg() {
                    switch (this.data.type) {
                        case 'success': return 'bg-white/20';
                        case 'warning': return 'bg-white/20';
                        case 'security': return 'bg-white/10';
                        case 'error': return 'bg-white/20';
                        default: return 'bg-white/10';
                    }
                },

                get icon() {
                    switch (this.data.type) {
                        case 'success': return '✔';
                        case 'warning': return '⚠';
                        case 'security': return '🔐';
                        case 'error': return '✕';
                        default: return 'ℹ';
                    }
                }
            }
        }
    </script>
@endif