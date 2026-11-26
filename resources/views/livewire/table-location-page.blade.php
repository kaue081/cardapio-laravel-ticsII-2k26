<div class="min-h-screen flex flex-col bg-sb-cream overflow-x-hidden">
    <!-- Topbar Pública -->
    <header class="sticky top-0 z-40 bg-sb-dark text-white border-b border-white/10 shadow-md">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 py-3.5 flex flex-wrap items-center justify-between gap-3">
            <a href="{{ route('home') }}" wire:navigate class="flex items-center gap-3 group">
                <div class="w-10 h-10 rounded-full bg-sb-green flex items-center justify-center text-white border-2 border-sb-mint shadow">
                    <x-icon name="qr-code" class="w-5 h-5" />
                </div>
                <div>
                    <span class="font-display text-xl font-extrabold tracking-tight text-white leading-none block">CARDAPIO</span>
                    <span class="text-[10px] font-bold uppercase tracking-widest text-sb-mint">Guia Visual da Mesa</span>
                </div>
            </a>

            <div class="flex items-center gap-2">
                @auth
                    <a href="{{ route('painel') }}" wire:navigate
                       class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-sb-green hover:bg-sb-emerald text-white text-xs font-extrabold transition">
                        <x-icon name="layout-dashboard" class="w-4 h-4" />
                        Ir para o Painel
                    </a>
                @else
                    <a href="{{ route('home') }}" wire:navigate
                       class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-sb-green hover:bg-sb-emerald text-white text-xs font-extrabold transition">
                        <x-icon name="arrow-right" class="w-4 h-4" />
                        Reservar ou Pedir
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <main class="max-w-5xl mx-auto w-full px-4 sm:px-6 py-6 sm:py-10 flex-1 space-y-6 sm:space-y-8 screen-transition">
        <!-- Cabeçalho da Mesa -->
        <div class="bg-gradient-to-br from-sb-green via-sb-bright to-sb-dark rounded-3xl p-6 sm:p-8 text-white shadow-sb">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div class="space-y-3">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="px-3 py-1 rounded-full bg-white/20 text-sb-mint text-xs font-extrabold uppercase tracking-wider">
                            Mesa #{{ str_pad((string) $table->number, 2, '0', STR_PAD_LEFT) }}
                        </span>
                        <span class="px-3 py-1 rounded-full text-xs font-extrabold uppercase {{ $table->status === 'available' ? 'bg-emerald-400 text-slate-950' : 'bg-amber-300 text-slate-950' }}">
                            {{ $table->status === 'available' ? 'Disponível para Reserva' : ($table->status === 'reserved' ? 'Reservada' : 'Ocupada') }}
                        </span>
                        <span class="px-3 py-1 rounded-full bg-white/10 text-white text-xs font-bold flex items-center gap-1">
                            <x-icon name="users" class="w-3.5 h-3.5" /> Até {{ $table->capacity }} lugares
                        </span>
                    </div>

                    <h1 class="font-display text-2xl sm:text-4xl font-extrabold leading-tight">
                        {{ $table->name }}
                    </h1>

                    <p class="text-sm sm:text-base text-emerald-100 flex items-start gap-2">
                        <x-icon name="map-pin" class="w-5 h-5 text-sb-mint shrink-0 mt-0.5" />
                        <span><strong>Localização:</strong> {{ $table->location }}</span>
                    </p>
                </div>

                <!-- QR Code da Mesa -->
                <div class="bg-white text-slate-900 rounded-2xl p-4 shadow-xl text-center self-start md:self-center shrink-0 mx-auto md:mx-0">
                    <img src="{{ $table->qr_code_image_url }}" alt="QR Code Mesa {{ $table->number }}" class="w-32 h-32 sm:w-36 sm:h-36 mx-auto rounded-lg">
                    <p class="font-mono text-[10px] font-bold text-slate-500 mt-2">{{ $table->qr_token }}</p>
                </div>
            </div>
        </div>

        <!-- Referências de Como Encontrar a Mesa -->
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-emerald-950/10 shadow-sb-sm space-y-3">
            <div class="flex items-center gap-2.5">
                <div class="w-10 h-10 rounded-xl bg-sb-mint text-sb-green flex items-center justify-center shrink-0">
                    <x-icon name="compass" class="w-5 h-5" />
                </div>
                <div>
                    <span class="text-[11px] font-extrabold uppercase tracking-wider text-sb-green">Pontos de Referência</span>
                    <h2 class="font-display text-xl font-bold text-sb-dark">Como localizar esta mesa no restaurante</h2>
                </div>
            </div>

            <div class="p-4 sm:p-5 rounded-2xl bg-sb-soft border border-sb-green/15 text-sm text-slate-700 leading-relaxed">
                @if($table->location_reference)
                    {{ $table->location_reference }}
                @else
                    Localizada em <strong>{{ $table->location }}</strong>. Procure a placa identificadora <strong>Mesa #{{ str_pad((string) $table->number, 2, '0', STR_PAD_LEFT) }}</strong> ou solicite apoio de um garçom na recepção.
                @endif
            </div>
        </div>

        <!-- Galeria de Fotos do Local da Mesa (Somente Visualização) -->
        <div class="space-y-4">
            <div>
                <span class="text-xs font-extrabold uppercase tracking-wider text-sb-green">Galeria do Ambiente</span>
                <h2 class="font-display text-2xl font-bold text-sb-dark">Fotos e Referências Visuais do Local</h2>
            </div>

            @if($table->photos->isEmpty())
                <div class="bg-white rounded-3xl p-10 text-center border border-emerald-950/10">
                    <x-icon name="map-pin" class="w-10 h-10 text-slate-300 mx-auto" />
                    <p class="font-bold text-slate-700 mt-3 text-sm">Nenhuma foto cadastrada para esta mesa ainda.</p>
                    <p class="text-xs text-slate-500 mt-1">Use a referência de setor acima para localizar a mesa.</p>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                    @foreach($table->photos as $photo)
                        <div class="bg-white rounded-3xl overflow-hidden border border-emerald-950/10 shadow-sm hover:shadow-md transition flex flex-col">
                            <div class="h-56 sm:h-60 bg-slate-100 overflow-hidden">
                                <img src="{{ $photo->photo_url }}"
                                     alt="{{ $photo->caption ?: $table->name }}"
                                     class="w-full h-full object-cover">
                            </div>
                            @if($photo->caption)
                                <div class="p-4">
                                    <p class="text-xs sm:text-sm font-bold text-slate-800 flex items-start gap-1.5">
                                        <x-icon name="map-pin" class="w-4 h-4 text-sb-green shrink-0 mt-0.5" />
                                        <span>{{ $photo->caption }}</span>
                                    </p>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </main>

    <footer class="bg-sb-dark text-emerald-100/70 py-5 px-4 text-center text-xs mt-8">
        CARDAPIO • Localizador QR de Mesas ({{ $table->name }})
    </footer>
</div>
