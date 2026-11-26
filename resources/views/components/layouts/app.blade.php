<!DOCTYPE html>
<html lang="pt-BR" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'CARDAPIO • SaaS Cardápio Digital & Mesas Inteligentes' }}</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700;9..144,800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN for instant rich styling -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        display: ['"Fraunces"', 'serif'],
                    },
                    colors: {
                        sb: {
                            green: '#006241',
                            bright: '#00754A',
                            emerald: '#00A862',
                            dark: '#1E3932',
                            deep: '#0F241E',
                            mint: '#D4E9E2',
                            soft: '#EBF5F0',
                            cream: '#F9F6F0',
                            gold: '#CBA258',
                        }
                    },
                    boxShadow: {
                        'sb': '0 20px 50px -12px rgba(0, 98, 65, 0.22)',
                        'sb-sm': '0 8px 24px -6px rgba(30, 57, 50, 0.12)',
                        'toast': '0 18px 38px -8px rgba(15, 36, 30, 0.25), 0 0 0 1px rgba(0, 98, 65, 0.12)',
                    }
                }
            }
        }
    </script>

    @livewireStyles

    <style>
        [x-cloak] { display: none !important; }

        /* Transições suaves de troca de tela e abas */
        @keyframes screenFadeSlide {
            0% {
                opacity: 0;
                transform: translateY(14px) scale(0.99);
            }
            100% {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        @keyframes pulseRing {
            0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(0, 168, 98, 0.7); }
            70% { transform: scale(1); box-shadow: 0 0 0 10px rgba(0, 168, 98, 0); }
            100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(0, 168, 98, 0); }
        }

        @keyframes toastProgress {
            from { width: 100%; }
            to { width: 0%; }
        }

        .screen-transition {
            animation: screenFadeSlide 0.38s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        .pulse-emerald {
            animation: pulseRing 2s infinite;
        }

        .toast-bar {
            animation: toastProgress 4.2s linear forwards;
        }

        /* Scrollbar personalizada */
        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-track { background: #F2EFE9; }
        ::-webkit-scrollbar-thumb { background: #006241; border-radius: 9999px; }
        ::-webkit-scrollbar-thumb:hover { background: #1E3932; }
    </style>
</head>
<body class="bg-sb-cream text-slate-800 antialiased selection:bg-sb-green selection:text-white min-h-screen flex flex-col overflow-x-hidden">

    <!-- React-style Toast Notification Container (Sonner / React Hot Toast Inspired) -->
    <div x-data="{
            toasts: [],
            addToast(detail) {
                const payload = Array.isArray(detail) ? detail[0] : detail;
                const id = Date.now() + Math.random();
                const toast = {
                    id,
                    type: payload.type || 'success',
                    title: payload.title || 'Notificação',
                    message: payload.message || '',
                    visible: true
                };
                this.toasts.unshift(toast);
                if (this.toasts.length > 4) this.toasts.pop();
                setTimeout(() => this.removeToast(id), 4200);
            },
            removeToast(id) {
                const idx = this.toasts.findIndex(t => t.id === id);
                if (idx !== -1) {
                    this.toasts[idx].visible = false;
                    setTimeout(() => {
                        this.toasts = this.toasts.filter(t => t.id !== id);
                    }, 300);
                }
            }
        }"
        @toast.window="addToast($event.detail)"
        class="fixed top-4 inset-x-0 sm:inset-x-auto sm:top-5 sm:right-5 z-[9999] flex flex-col gap-3 w-full max-w-sm mx-auto sm:mx-0 pointer-events-none px-4 sm:px-0">

        <template x-for="toast in toasts" :key="toast.id">
            <div x-show="toast.visible"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-[-16px] scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-90 translate-x-6"
                 class="pointer-events-auto relative overflow-hidden rounded-2xl bg-white/95 backdrop-blur-xl shadow-toast border border-emerald-900/10 p-4 flex items-start gap-3.5">

                <!-- Ícone estilo React Toast -->
                <div class="shrink-0 mt-0.5">
                    <template x-if="toast.type === 'success'">
                        <div class="w-9 h-9 rounded-xl bg-emerald-100 text-sb-green flex items-center justify-center shadow-inner">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 6 9 17l-5-5"/></svg>
                        </div>
                    </template>
                    <template x-if="toast.type === 'error'">
                        <div class="w-9 h-9 rounded-xl bg-red-100 text-red-600 flex items-center justify-center shadow-inner">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M18 6 6 18M6 6l12 12"/></svg>
                        </div>
                    </template>
                    <template x-if="toast.type === 'warning'">
                        <div class="w-9 h-9 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center shadow-inner">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/></svg>
                        </div>
                    </template>
                    <template x-if="toast.type === 'info'">
                        <div class="w-9 h-9 rounded-xl bg-sb-mint text-sb-dark flex items-center justify-center shadow-inner">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 16v-4m0-4h.01"/></svg>
                        </div>
                    </template>
                </div>

                <!-- Conteúdo do Alerta -->
                <div class="flex-1 min-w-0 pr-2">
                    <div class="flex items-center gap-2">
                        <span class="text-[11px] font-extrabold uppercase tracking-wider px-2 py-0.5 rounded-full"
                              :class="{
                                  'bg-emerald-50 text-sb-green': toast.type === 'success',
                                  'bg-red-50 text-red-600': toast.type === 'error',
                                  'bg-amber-50 text-amber-700': toast.type === 'warning',
                                  'bg-sb-mint/60 text-sb-dark': toast.type === 'info'
                              }"
                              x-text="toast.type === 'success' ? 'Sucesso' : (toast.type === 'error' ? 'Atenção' : (toast.type === 'warning' ? 'Aviso' : 'Info'))"></span>
                        <span class="text-[11px] text-slate-400 font-medium">agora</span>
                    </div>
                    <p class="text-sm font-bold text-slate-900 mt-1 leading-snug" x-text="toast.title"></p>
                    <p class="text-xs text-slate-600 mt-0.5 leading-relaxed" x-show="toast.message" x-text="toast.message"></p>
                </div>

                <!-- Botão fechar -->
                <button @click="removeToast(toast.id)" class="text-slate-400 hover:text-slate-700 transition p-1 rounded-lg hover:bg-slate-100">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M18 6 6 18M6 6l12 12"/></svg>
                </button>

                <!-- Barra de progresso estilo React Toastify -->
                <div class="absolute bottom-0 left-0 h-1 toast-bar"
                     :class="{
                         'bg-sb-green': toast.type === 'success',
                         'bg-red-500': toast.type === 'error',
                         'bg-amber-500': toast.type === 'warning',
                         'bg-sb-dark': toast.type === 'info'
                     }"></div>
            </div>
        </template>
    </div>

    @if(session('toast'))
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                setTimeout(() => {
                    window.dispatchEvent(new CustomEvent('toast', {
                        detail: @json(session('toast'))
                    }));
                }, 150);
            });
        </script>
    @endif

    <main class="flex-1 flex flex-col">
        {{ $slot }}
    </main>

    @livewireScripts
</body>
</html>

