<div class="min-h-screen flex flex-col bg-sb-cream overflow-x-hidden">
    <!-- Topbar Administrativa / Portal do Cliente -->
    <header class="sticky top-0 z-40 bg-sb-dark text-white border-b border-white/10 shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-18 py-3 flex flex-wrap items-center justify-between gap-4">
            <!-- Logo CARDAPIO + Badge de Perfil -->
            <div class="flex items-center gap-4">
                <a href="{{ route('home') }}" wire:navigate class="flex items-center gap-3 group">
                    <div class="w-10 h-10 rounded-full bg-sb-green flex items-center justify-center text-white border-2 border-sb-mint shadow-md group-hover:scale-105 transition">
                        <x-icon name="crown" class="w-5 h-5" />
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="font-display text-xl font-extrabold tracking-tight text-white">CARDAPIO</span>
                            @php
                                $badgeColor = match($user->role) {
                                    'admin' => 'bg-sb-gold text-sb-deep',
                                    'kitchen' => 'bg-orange-400 text-slate-950',
                                    'waiter' => 'bg-sky-400 text-slate-950',
                                    default => 'bg-sb-emerald text-white',
                                };
                                $roleSubtitle = match($user->role) {
                                    'admin' => 'Central Administrativa SaaS & Controle de Operação',
                                    'kitchen' => 'Painel da Cozinha • Mesas, Pedidos, Garçons & Utensílios',
                                    'waiter' => 'Painel do Garçom • Entregas da Cozinha para as Mesas',
                                    default => 'Reserva de Mesa com QR Code & Cardápio Digital',
                                };
                            @endphp
                            <span class="text-[10px] font-extrabold uppercase tracking-wider px-2.5 py-0.5 rounded-full {{ $badgeColor }}">
                                Perfil {{ $user->roleLabel() }}
                            </span>
                        </div>
                        <p class="text-[11px] text-emerald-200/75 hidden sm:block">
                            {{ $roleSubtitle }}
                        </p>
                    </div>
                </a>
            </div>

            <!-- Indicador de Mesa Reservada (se houver) + Favoritos/Avaliações + Perfil + Logout -->
            <div class="flex items-center gap-3">
                @if(!$user->isWaiter())
                    <a href="{{ route('favoritos') }}" wire:navigate
                       class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-sb-gold/95 hover:bg-sb-gold text-sb-deep text-xs font-extrabold transition shadow-sm">
                        <x-icon :name="$user->isClient() ? 'heart' : 'bar-chart'" class="w-4 h-4" />
                        <span>{{ $user->isClient() ? 'Favoritos & Avaliações' : 'Gráfico Favoritos & Avaliações' }}</span>
                    </a>
                @endif

                @if($myReservedTable)
                    <button type="button"
                            wire:click="openQrModal({{ $myReservedTable->id }})"
                            class="hidden md:inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-sb-green/90 hover:bg-sb-emerald text-white text-xs font-bold border border-sb-mint/30 transition shadow-sm cursor-pointer">
                        <x-icon name="qr-code" class="w-4 h-4 text-sb-mint" />
                        <span>Mesa #{{ $myReservedTable->number }} • {{ Str::limit($myReservedTable->location, 22) }}</span>
                        <span class="bg-white/20 px-1.5 py-0.5 rounded text-[10px]">Ver QR</span>
                    </button>
                @endif

                <div class="hidden sm:flex flex-col text-right border-l border-white/15 pl-3">
                    <span class="text-xs font-bold text-white leading-tight">{{ $user->name }}</span>
                    <span class="text-[11px] text-emerald-200/70">{{ $user->email }}</span>
                </div>

                <button type="button"
                        wire:click="logout"
                        title="Sair da conta"
                        class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-red-500/20 hover:bg-red-500 text-red-100 hover:text-white border border-red-400/25 text-xs font-bold transition cursor-pointer">
                    <x-icon name="log-out" class="w-4 h-4" />
                    <span class="hidden sm:inline">Sair</span>
                </button>
            </div>
        </div>

        <!-- Barra de Navegação de Abas (Apenas para Admin quando não está nas visões de cliente/cozinha/garçom) -->
        @if($user->isAdmin() && !in_array($activeTab, ['client_view', 'kitchen_view', 'waiter_view']))
            <div class="bg-sb-deep/80 border-t border-white/10">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center gap-1.5 overflow-x-auto py-2 no-scrollbar">
                    @php
                        $adminTabs = [
                            'overview' => ['label' => 'Visão Geral', 'icon' => 'layout-dashboard', 'badge' => null],
                            'orders' => ['label' => 'Pedidos & Garçons', 'icon' => 'concierge-bell', 'badge' => $stats['pending_orders'] ?: null],
                            'dishes' => ['label' => 'CRUD Pratos', 'icon' => 'coffee', 'badge' => $stats['dishes_count']],
                            'categories' => ['label' => 'CRUD Categorias', 'icon' => 'tag', 'badge' => null],
                            'tables' => ['label' => 'CRUD Mesas & QR', 'icon' => 'qr-code', 'badge' => $stats['occupied_tables'] . '/' . $stats['total_tables']],
                            'notices' => ['label' => 'CRUD Avisos', 'icon' => 'megaphone', 'badge' => null],
                            'users' => ['label' => 'Usuários', 'icon' => 'users', 'badge' => null],
                        ];
                    @endphp

                    @foreach($adminTabs as $tabKey => $tabInfo)
                        <button type="button"
                                wire:click="switchTab('{{ $tabKey }}')"
                                class="px-4 py-2 rounded-xl text-xs font-extrabold whitespace-nowrap flex items-center gap-2 transition-all duration-200 cursor-pointer {{ $activeTab === $tabKey ? 'bg-sb-green text-white shadow-md scale-[1.02]' : 'text-emerald-100/75 hover:text-white hover:bg-white/5' }}">
                            <x-icon :name="$tabInfo['icon']" class="w-4 h-4" />
                            <span>{{ $tabInfo['label'] }}</span>
                            @if($tabInfo['badge'])
                                <span class="px-1.5 py-0.5 rounded-full text-[10px] {{ $activeTab === $tabKey ? 'bg-white text-sb-green' : 'bg-white/15 text-emerald-100' }}">
                                    {{ $tabInfo['badge'] }}
                                </span>
                            @endif
                        </button>
                    @endforeach

                    <a href="{{ route('favoritos') }}" wire:navigate
                       class="px-4 py-2 rounded-xl text-xs font-extrabold whitespace-nowrap flex items-center gap-2 transition-all duration-200 text-sb-gold hover:text-white hover:bg-white/10">
                        <x-icon name="bar-chart" class="w-4 h-4" />
                        <span>Gráfico Favoritos & Avaliações</span>
                    </a>
                </div>
            </div>
        @endif
    </header>

    <!-- CONTEÚDO PRINCIPAL COM TRANSIÇÃO DE TELA -->
    <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 py-8 flex-1">

        {{-- ==================================================================== --}}
        {{-- MODO 1: PAINEL DO ADMINISTRADOR (CRUD COMPLETO DE TODAS AS FUNÇÕES) --}}
        {{-- ==================================================================== --}}
        @if($user->isAdmin() && !in_array($activeTab, ['client_view', 'kitchen_view', 'waiter_view']))

            {{-- ABA 1: OVERVIEW / DASHBOARD EXECUTIVO --}}
            @if($activeTab === 'overview')
                <div wire:key="admin-tab-overview" class="space-y-8 screen-transition">
                    <!-- Banner de Boas-vindas Admin -->
                    <div class="bg-gradient-to-r from-sb-green via-sb-bright to-sb-dark rounded-3xl p-6 sm:p-8 text-white shadow-sb relative overflow-hidden">
                        <div class="absolute -right-10 -bottom-10 w-52 h-52 rounded-full border-[24px] border-white/10"></div>
                        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
                            <div>
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 text-sb-mint text-xs font-extrabold uppercase tracking-wider">
                                    <x-icon name="sparkles" class="w-3.5 h-3.5" /> Painel Administrativo Master
                                </span>
                                <h1 class="font-display text-2xl sm:text-3xl font-extrabold mt-2">
                                    Olá, {{ $user->name }}!
                                </h1>
                                <p class="text-sm text-emerald-100/90 mt-1 max-w-2xl">
                                    Gerencie pratos, categorias, mesas com QR Code para garçons, avisos promocionais e acompanhe os pedidos em tempo real.
                                </p>
                            </div>
                            <div class="flex flex-wrap gap-3">
                                <button wire:click="switchTab('dishes')" class="px-4 py-2.5 rounded-xl bg-white text-sb-green font-extrabold text-xs shadow hover:bg-sb-mint transition flex items-center gap-2 cursor-pointer">
                                    <x-icon name="plus" class="w-4 h-4" /> Novo Prato
                                </button>
                                <button wire:click="switchTab('tables')" class="px-4 py-2.5 rounded-xl bg-sb-dark/70 hover:bg-sb-dark text-white border border-white/20 font-extrabold text-xs transition flex items-center gap-2 cursor-pointer">
                                    <x-icon name="qr-code" class="w-4 h-4" /> Mesas & QR Codes
                                </button>
                                <button wire:click="switchTab('notices')" class="px-4 py-2.5 rounded-xl bg-sb-dark/70 hover:bg-sb-dark text-white border border-white/20 font-extrabold text-xs transition flex items-center gap-2 cursor-pointer">
                                    <x-icon name="megaphone" class="w-4 h-4" /> Publicar Aviso
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- KPIs -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                        <div class="bg-white rounded-2xl p-5 border border-emerald-950/10 shadow-sb-sm">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-extrabold uppercase tracking-wider text-slate-400">Faturamento</span>
                                <div class="w-10 h-10 rounded-xl bg-sb-mint/70 text-sb-green flex items-center justify-center">
                                    <x-icon name="receipt" class="w-5 h-5" />
                                </div>
                            </div>
                            <p class="font-display text-2xl font-extrabold text-sb-dark mt-3">
                                R$ {{ number_format($stats['revenue'], 2, ',', '.') }}
                            </p>
                            <p class="text-xs text-slate-500 mt-1">{{ $stats['orders_count'] }} pedidos registrados</p>
                        </div>

                        <div class="bg-white rounded-2xl p-5 border border-emerald-950/10 shadow-sb-sm">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-extrabold uppercase tracking-wider text-slate-400">Mesas Ocupadas/Reservadas</span>
                                <div class="w-10 h-10 rounded-xl bg-sb-green text-white flex items-center justify-center">
                                    <x-icon name="qr-code" class="w-5 h-5" />
                                </div>
                            </div>
                            <p class="font-display text-2xl font-extrabold text-sb-dark mt-3">
                                {{ $stats['occupied_tables'] }} / {{ $stats['total_tables'] }}
                            </p>
                            <p class="text-xs text-emerald-700 font-semibold mt-1">Todas com QR Code ativo para garçons</p>
                        </div>

                        <div class="bg-white rounded-2xl p-5 border border-emerald-950/10 shadow-sb-sm">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-extrabold uppercase tracking-wider text-slate-400">Pedidos em Preparo</span>
                                <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center">
                                    <x-icon name="clock" class="w-5 h-5" />
                                </div>
                            </div>
                            <p class="font-display text-2xl font-extrabold text-sb-dark mt-3">
                                {{ $stats['pending_orders'] }}
                            </p>
                            <p class="text-xs text-slate-500 mt-1">Na fila da cozinha / barista</p>
                        </div>

                        <div class="bg-white rounded-2xl p-5 border border-emerald-950/10 shadow-sb-sm">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-extrabold uppercase tracking-wider text-slate-400">Pratos no Cardápio</span>
                                <div class="w-10 h-10 rounded-xl bg-sb-dark text-sb-mint flex items-center justify-center">
                                    <x-icon name="coffee" class="w-5 h-5" />
                                </div>
                            </div>
                            <p class="font-display text-2xl font-extrabold text-sb-dark mt-3">
                                {{ $stats['dishes_count'] }}
                            </p>
                            <p class="text-xs text-slate-500 mt-1">Em {{ $categories->count() }} categorias ativas</p>
                        </div>
                    </div>

                    <!-- Alertas da Cozinha: Utensílios Alimentares em Falta -->
                    @if($supplyAlerts->isNotEmpty())
                        <div class="bg-white rounded-3xl p-6 border-2 {{ $stats['pending_supply_alerts'] > 0 ? 'border-red-300' : 'border-emerald-950/10' }} shadow-sb-sm">
                            <div class="flex flex-wrap items-center justify-between gap-4 mb-4">
                                <div>
                                    <span class="text-xs font-extrabold uppercase tracking-wider text-red-600">Comunicação Cozinha → Admin</span>
                                    <h2 class="font-display text-xl font-bold text-sb-dark">
                                        Utensílios & Materiais Alimentares em Falta ({{ $stats['pending_supply_alerts'] }} pendentes)
                                    </h2>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                @foreach($supplyAlerts->take(6) as $alert)
                                    <div class="rounded-2xl p-4 border flex items-start justify-between gap-3 {{ $alert->status === 'pending' ? 'bg-red-50/70 border-red-200' : 'bg-emerald-50/50 border-emerald-200' }}">
                                        <div>
                                            <div class="flex items-center gap-2">
                                                <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold uppercase {{ $alert->status === 'pending' ? 'bg-red-200 text-red-900' : 'bg-emerald-200 text-emerald-900' }}">
                                                    {{ $alert->status === 'pending' ? 'Em Falta' : 'Resolvido' }}
                                                </span>
                                                @if($alert->order)
                                                    <span class="text-[11px] font-bold text-slate-600">
                                                        Pedido #{{ $alert->order->id }} (Mesa #{{ $alert->order->diningTable->number }})
                                                    </span>
                                                @endif
                                            </div>
                                            <p class="font-bold text-sm text-slate-900 mt-1.5">{{ $alert->item_name }}</p>
                                            @if($alert->notes)
                                                <p class="text-xs text-slate-600 mt-0.5">{{ $alert->notes }}</p>
                                            @endif
                                            <p class="text-[11px] text-slate-400 mt-1">
                                                Reportado por {{ $alert->user->name }} às {{ $alert->created_at->format('H:i') }}
                                            </p>
                                        </div>
                                        @if($alert->status === 'pending')
                                            <button type="button" wire:click="resolveSupplyAlert({{ $alert->id }})"
                                                    class="px-3 py-1.5 rounded-xl bg-sb-green hover:bg-sb-dark text-white text-xs font-extrabold shrink-0 cursor-pointer">
                                                Resolver
                                            </button>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- Mapa Ao Vivo das Mesas & QR Codes para Garçons -->
                    <div class="bg-white rounded-3xl p-6 border border-emerald-950/10 shadow-sb-sm">
                        <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
                            <div>
                                <span class="text-xs font-extrabold uppercase tracking-wider text-sb-green">Localizador de Garçons</span>
                                <h2 class="font-display text-xl font-bold text-sb-dark">Status das Mesas & Códigos QR</h2>
                            </div>
                            <button wire:click="switchTab('tables')" class="text-xs font-extrabold text-sb-green hover:underline flex items-center gap-1 cursor-pointer">
                                Gerenciar Mesas <x-icon name="arrow-right" class="w-3.5 h-3.5" />
                            </button>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach($tables as $table)
                                <div class="rounded-2xl p-4 border transition flex flex-col justify-between {{ $table->status === 'available' ? 'bg-emerald-50/40 border-emerald-200' : 'bg-amber-50/50 border-amber-300' }}">
                                    <div>
                                        <div class="flex items-start justify-between gap-2">
                                            <div>
                                                <span class="inline-flex items-center gap-1 text-[11px] font-extrabold uppercase px-2.5 py-0.5 rounded-full {{ $table->status === 'available' ? 'bg-emerald-100 text-sb-green' : 'bg-amber-200 text-amber-900' }}">
                                                    {{ $table->status === 'available' ? 'Livre' : ($table->status === 'reserved' ? 'Reservada' : 'Ocupada') }}
                                                </span>
                                                <h3 class="font-bold text-slate-900 mt-1.5">{{ $table->name }}</h3>
                                            </div>
                                            <button wire:click="openQrModal({{ $table->id }})"
                                                    class="p-2 rounded-xl bg-white border border-slate-200 hover:border-sb-green text-sb-green shadow-sm transition cursor-pointer"
                                                    title="Ver QR Code da Mesa">
                                                <x-icon name="qr-code" class="w-5 h-5" />
                                            </button>
                                        </div>
                                        <p class="text-xs text-slate-600 mt-2 flex items-center gap-1.5">
                                            <x-icon name="map-pin" class="w-3.5 h-3.5 text-sb-green shrink-0" />
                                            <span>{{ $table->location }}</span>
                                        </p>
                                        @if($table->reservedBy)
                                            <div class="mt-3 p-2.5 rounded-xl bg-white border border-amber-200 text-xs">
                                                <p class="font-bold text-slate-800">Cliente: {{ $table->reservedBy->name }}</p>
                                                <p class="text-slate-500">{{ $table->guests_count ?? 2 }} pessoas • {{ $table->reservation_notes }}</p>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="mt-4 pt-3 border-t border-slate-200/60 flex items-center justify-between text-xs">
                                        <span class="font-mono text-[11px] text-slate-500">{{ $table->qr_token }}</span>
                                        @if($table->status !== 'available')
                                            <button wire:click="forceReleaseTable({{ $table->id }})" class="font-bold text-red-600 hover:underline cursor-pointer">
                                                Liberar Mesa
                                            </button>
                                        @else
                                            <span class="text-slate-400">{{ $table->capacity }} lugares</span>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

            {{-- ABA 2: CRUD COMPLETO DE PRATOS (DISHES) --}}
            @if($activeTab === 'dishes')
                <div wire:key="admin-tab-dishes" class="grid grid-cols-1 lg:grid-cols-12 gap-8 screen-transition">
                    <!-- Formulário de Cadastro / Edição de Prato -->
                    <div class="lg:col-span-4">
                        <div class="bg-white rounded-3xl p-6 border border-emerald-950/10 shadow-sb-sm sticky top-28">
                            <div class="flex items-center justify-between mb-4">
                                <div>
                                    <span class="text-xs font-extrabold uppercase tracking-wider text-sb-green">Cardápio Digital</span>
                                    <h2 class="font-display text-xl font-bold text-sb-dark">
                                        {{ $editingDishId ? 'Editar Prato' : 'Cadastrar Novo Prato' }}
                                    </h2>
                                </div>
                                @if($editingDishId)
                                    <button wire:click="resetDishForm" class="text-xs font-bold text-slate-500 hover:text-red-600 cursor-pointer">
                                        Cancelar
                                    </button>
                                @endif
                            </div>

                            <form wire:submit="saveDish" class="space-y-4">
                                <div>
                                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Nome do Prato / Bebida</label>
                                    <input type="text" wire:model="dishName" required placeholder="Ex: Latte Pistache Reserve"
                                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-sb-green outline-none">
                                    @error('dishName') <span class="text-xs text-red-600 font-semibold">{{ $message }}</span> @enderror
                                </div>

                                <div class="grid grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Categoria</label>
                                        <select wire:model="dishCategoryId" class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-sb-green outline-none bg-white">
                                            @foreach($categories as $cat)
                                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Preço (R$)</label>
                                        <input type="number" step="0.01" wire:model="dishPrice" required placeholder="24.90"
                                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-sb-green outline-none">
                                    </div>
                                </div>

                                <div class="grid grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Preparo (min)</label>
                                        <input type="number" wire:model="dishPrepTime" required
                                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-sb-green outline-none">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Tags</label>
                                        <input type="text" wire:model="dishTags" placeholder="Vegano, Destaque"
                                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-sb-green outline-none">
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">URL da Foto (opcional)</label>
                                    <input type="url" wire:model="dishImageUrl" placeholder="https://images.unsplash.com/..."
                                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-sb-green outline-none">
                                </div>

                                <div>
                                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Descrição Detalhada</label>
                                    <textarea wire:model="dishDescription" rows="3" required placeholder="Ingredientes, modo de preparo e harmonização..."
                                              class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-sb-green outline-none"></textarea>
                                    @error('dishDescription') <span class="text-xs text-red-600 font-semibold">{{ $message }}</span> @enderror
                                </div>

                                <div class="flex items-center gap-5 pt-1">
                                    <label class="inline-flex items-center gap-2 text-xs font-bold text-slate-700 cursor-pointer">
                                        <input type="checkbox" wire:model="dishAvailable" class="rounded text-sb-green focus:ring-sb-green w-4 h-4">
                                        Disponível
                                    </label>
                                    <label class="inline-flex items-center gap-2 text-xs font-bold text-slate-700 cursor-pointer">
                                        <input type="checkbox" wire:model="dishFeatured" class="rounded text-sb-green focus:ring-sb-green w-4 h-4">
                                        Destaque na Home
                                    </label>
                                </div>

                                <button type="submit" class="w-full py-3 rounded-xl bg-sb-green hover:bg-sb-dark text-white font-extrabold text-sm shadow-md transition flex items-center justify-center gap-2 cursor-pointer">
                                    <x-icon name="check" class="w-4 h-4" />
                                    {{ $editingDishId ? 'Salvar Alterações' : 'Adicionar ao Cardápio' }}
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Lista de Pratos Cadastrados -->
                    <div class="lg:col-span-8 space-y-4">
                        <div class="bg-white rounded-2xl p-4 border border-emerald-950/10 flex flex-wrap items-center justify-between gap-3">
                            <div class="relative flex-1 min-w-[220px]">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400">
                                    <x-icon name="search" class="w-4 h-4" />
                                </span>
                                <input type="text" wire:model.live.debounce.250ms="searchDish" placeholder="Buscar prato por nome ou ingrediente..."
                                       class="w-full pl-9 pr-4 py-2 rounded-xl border border-slate-200 text-sm focus:border-sb-green outline-none">
                            </div>
                            <span class="text-xs font-bold text-slate-500">{{ $dishes->count() }} pratos listados</span>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach($dishes as $dish)
                                <div class="bg-white rounded-2xl overflow-hidden border border-emerald-950/10 shadow-sm flex flex-col justify-between">
                                    <div>
                                        <div class="h-40 bg-sb-soft relative overflow-hidden">
                                            @if($dish->image_url)
                                                <img src="{{ $dish->image_url }}" alt="{{ $dish->name }}" class="w-full h-full object-cover">
                                            @endif
                                            <div class="absolute top-2.5 left-2.5 flex gap-1.5">
                                                <span class="bg-sb-dark/90 text-white text-[10px] font-bold px-2.5 py-1 rounded-full">
                                                    {{ $dish->category->name ?? 'Geral' }}
                                                </span>
                                                @if($dish->featured)
                                                    <span class="bg-sb-gold text-sb-deep text-[10px] font-extrabold px-2.5 py-1 rounded-full">
                                                        ★ Destaque
                                                    </span>
                                                @endif
                                            </div>
                                            <span class="absolute bottom-2.5 right-2.5 bg-white text-sb-green font-extrabold text-sm px-3 py-1 rounded-xl shadow">
                                                R$ {{ number_format($dish->price, 2, ',', '.') }}
                                            </span>
                                        </div>
                                        <div class="p-4">
                                            <div class="flex items-center justify-between gap-2">
                                                <h3 class="font-bold text-slate-900">{{ $dish->name }}</h3>
                                                <span class="text-xs text-slate-400 flex items-center gap-1">
                                                    <x-icon name="clock" class="w-3.5 h-3.5" /> {{ $dish->prep_time }}m
                                                </span>
                                            </div>
                                            <p class="text-xs text-slate-500 mt-1 line-clamp-2">{{ $dish->description }}</p>
                                        </div>
                                    </div>

                                    <div class="px-4 py-3 bg-slate-50 border-t border-slate-100 flex items-center justify-between gap-2">
                                        <button wire:click="toggleDishAvailable({{ $dish->id }})"
                                                class="text-xs font-extrabold px-2.5 py-1 rounded-lg cursor-pointer {{ $dish->available ? 'bg-emerald-100 text-sb-green' : 'bg-red-100 text-red-600' }}">
                                            {{ $dish->available ? '● Ativo' : '○ Pausado' }}
                                        </button>
                                        <div class="flex items-center gap-1.5">
                                            <button wire:click="toggleDishFeatured({{ $dish->id }})" title="Alternar Destaque"
                                                    class="p-2 rounded-lg border border-slate-200 hover:bg-amber-50 text-amber-600 cursor-pointer">
                                                <x-icon name="star" class="w-4 h-4" />
                                            </button>
                                            <button wire:click="editDish({{ $dish->id }})" title="Editar"
                                                    class="p-2 rounded-lg border border-slate-200 hover:bg-sb-soft text-sb-green cursor-pointer">
                                                <x-icon name="edit" class="w-4 h-4" />
                                            </button>
                                            <button wire:click="deleteDish({{ $dish->id }})" title="Excluir"
                                                    class="p-2 rounded-lg border border-slate-200 hover:bg-red-50 text-red-600 cursor-pointer">
                                                <x-icon name="trash" class="w-4 h-4" />
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

            {{-- ABA 3: CRUD COMPLETO DE CATEGORIAS --}}
            @if($activeTab === 'categories')
                <div wire:key="admin-tab-categories" class="grid grid-cols-1 lg:grid-cols-12 gap-8 screen-transition">
                    <div class="lg:col-span-4">
                        <div class="bg-white rounded-3xl p-6 border border-emerald-950/10 shadow-sb-sm">
                            <h2 class="font-display text-xl font-bold text-sb-dark mb-4">
                                {{ $editingCategoryId ? 'Editar Categoria' : 'Nova Categoria' }}
                            </h2>
                            <form wire:submit="saveCategory" class="space-y-4">
                                <div>
                                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Nome da Categoria</label>
                                    <input type="text" wire:model="categoryName" required placeholder="Ex: Bebidas Quentes"
                                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-sb-green outline-none">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Ícone Estilo Lucide</label>
                                    <select wire:model="categoryIcon" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm bg-white">
                                        <option value="coffee">☕ Coffee (Cafés)</option>
                                        <option value="cup-soda">🥤 Cup Soda (Gelados / Frappuccinos)</option>
                                        <option value="utensils">🍴 Utensils (Pratos & Brunch)</option>
                                        <option value="croissant">🥐 Croissant (Padaria & Doces)</option>
                                        <option value="sparkles">✨ Sparkles (Especiais)</option>
                                        <option value="star">⭐ Star (Favoritos)</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Descrição</label>
                                    <input type="text" wire:model="categoryDescription" placeholder="Breve descrição da seção..."
                                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-sb-green outline-none">
                                </div>
                                <button type="submit" class="w-full py-3 rounded-xl bg-sb-green hover:bg-sb-dark text-white font-extrabold text-sm transition cursor-pointer">
                                    {{ $editingCategoryId ? 'Atualizar Categoria' : 'Criar Categoria' }}
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="lg:col-span-8 grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach($categories as $cat)
                            <div class="bg-white rounded-2xl p-5 border border-emerald-950/10 shadow-sm flex items-start justify-between gap-4">
                                <div class="flex items-start gap-3.5">
                                    <div class="w-12 h-12 rounded-2xl bg-sb-mint/70 text-sb-green flex items-center justify-center shrink-0">
                                        <x-icon :name="$cat->icon" class="w-6 h-6" />
                                    </div>
                                    <div>
                                        <h3 class="font-bold text-slate-900">{{ $cat->name }}</h3>
                                        <p class="text-xs text-slate-500 mt-1">{{ $cat->description }}</p>
                                        <span class="inline-block mt-2 text-[11px] font-bold text-sb-green bg-sb-soft px-2.5 py-0.5 rounded-full">
                                            {{ $cat->dishes_count }} pratos vinculados
                                        </span>
                                    </div>
                                </div>
                                <div class="flex items-center gap-1">
                                    <button wire:click="editCategory({{ $cat->id }})" class="p-2 rounded-lg hover:bg-slate-100 text-sb-green cursor-pointer">
                                        <x-icon name="edit" class="w-4 h-4" />
                                    </button>
                                    <button wire:click="deleteCategory({{ $cat->id }})" class="p-2 rounded-lg hover:bg-red-50 text-red-600 cursor-pointer">
                                        <x-icon name="trash" class="w-4 h-4" />
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- ABA 4: CRUD COMPLETO DE MESAS & QR CODES PARA GARÇONS --}}
            @if($activeTab === 'tables')
                <div wire:key="admin-tab-tables" class="grid grid-cols-1 lg:grid-cols-12 gap-8 screen-transition">
                    <div class="lg:col-span-4">
                        <div class="bg-white rounded-3xl p-6 border border-emerald-950/10 shadow-sb-sm sticky top-28">
                            <span class="text-xs font-extrabold uppercase tracking-wider text-sb-green">Geolocalização Interna</span>
                            <h2 class="font-display text-xl font-bold text-sb-dark mt-1 mb-4">
                                {{ $editingTableId ? 'Editar Mesa #' . $tableNumber : 'Cadastrar Nova Mesa + QR' }}
                            </h2>

                            <form wire:submit="saveTable" class="space-y-4">
                                <div class="grid grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Nº da Mesa</label>
                                        <input type="number" wire:model="tableNumber" required
                                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Capacidade</label>
                                        <input type="number" wire:model="tableCapacity" required
                                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm">
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Identificação da Mesa</label>
                                    <input type="text" wire:model="tableName" required placeholder="Ex: Mesa 07 • Jardim de Inverno"
                                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm">
                                </div>

                                <div>
                                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Setor / Localização para o Garçom</label>
                                    <input type="text" wire:model="tableLocation" required placeholder="Ex: Setor C - Próximo à Fonte Verde"
                                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm">
                                </div>

                                <div>
                                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Referência Visual p/ Cliente (Página QR)</label>
                                    <textarea wire:model="tableLocationReference" rows="2" placeholder="Ex: Ao lado do jardim vertical, próximo às tomadas..."
                                              class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm"></textarea>
                                </div>

                                <div>
                                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Status Inicial</label>
                                    <select wire:model="tableStatus" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm bg-white">
                                        <option value="available">Livre / Disponível</option>
                                        <option value="reserved">Reservada</option>
                                        <option value="occupied">Ocupada</option>
                                    </select>
                                </div>

                                <button type="submit" class="w-full py-3 rounded-xl bg-sb-green hover:bg-sb-dark text-white font-extrabold text-sm shadow-md transition flex items-center justify-center gap-2 cursor-pointer">
                                    <x-icon name="qr-code" class="w-4 h-4" />
                                    {{ $editingTableId ? 'Atualizar Mesa e QR' : 'Gerar Mesa com QR Code' }}
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="lg:col-span-8 grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach($tables as $t)
                            <div class="bg-white rounded-2xl p-5 border border-emerald-950/10 shadow-sm flex flex-col justify-between">
                                <div class="flex items-start justify-between gap-4">
                                    <div>
                                        <span class="inline-block text-[10px] font-extrabold uppercase px-2.5 py-0.5 rounded-full {{ $t->status === 'available' ? 'bg-emerald-100 text-sb-green' : 'bg-amber-100 text-amber-800' }}">
                                            {{ $t->status === 'available' ? 'Disponível' : 'Reservada / Ocupada' }}
                                        </span>
                                        <h3 class="font-bold text-slate-900 text-base mt-1.5">{{ $t->name }}</h3>
                                        <p class="text-xs text-slate-600 mt-1 flex items-center gap-1">
                                            <x-icon name="map-pin" class="w-3.5 h-3.5 text-sb-green shrink-0" />
                                            {{ $t->location }}
                                        </p>
                                        <p class="text-xs text-slate-400 mt-1">Capacidade: {{ $t->capacity }} pessoas</p>
                                    </div>

                                    <!-- Miniatura do QR Code Real -->
                                    <button wire:click="openQrModal({{ $t->id }})" class="shrink-0 p-2 rounded-2xl bg-sb-soft border border-sb-green/20 hover:scale-105 transition cursor-pointer" title="Ampliar QR Code para Garçom">
                                        <img src="{{ $t->qr_code_image_url }}" alt="QR Mesa {{ $t->number }}" class="w-20 h-20 rounded-lg">
                                    </button>
                                </div>

                                @if($t->reservedBy)
                                    <div class="mt-3 p-3 rounded-xl bg-amber-50 border border-amber-200 text-xs">
                                        <p class="font-bold text-amber-900">Reservada por: {{ $t->reservedBy->name }}</p>
                                        <p class="text-amber-700 mt-0.5">{{ $t->reservation_notes }}</p>
                                    </div>
                                @endif

                                <div class="mt-4 pt-3 border-t border-slate-100 flex flex-wrap items-center justify-between gap-2">
                                    <div class="flex flex-wrap items-center gap-2.5">
                                        <button wire:click="openQrModal({{ $t->id }})" class="text-xs font-extrabold text-sb-green hover:underline flex items-center gap-1 cursor-pointer">
                                            <x-icon name="printer" class="w-3.5 h-3.5" /> Placa QR
                                        </button>
                                        <button wire:click="selectTableForPhotos({{ $t->id }})" class="text-xs font-extrabold text-sky-700 hover:underline flex items-center gap-1 cursor-pointer">
                                            <x-icon name="eye" class="w-3.5 h-3.5" /> Fotos ({{ $t->photos->count() }})
                                        </button>
                                        <a href="{{ route('mesa.show', $t->qr_token) }}" target="_blank" class="text-xs font-bold text-slate-500 hover:text-sb-green hover:underline">
                                            Página QR ↗
                                        </a>
                                    </div>
                                    <div class="flex items-center gap-1.5">
                                        @if($t->status !== 'available')
                                            <button wire:click="forceReleaseTable({{ $t->id }})" class="text-xs font-bold text-amber-700 bg-amber-100 px-2.5 py-1 rounded-lg cursor-pointer">
                                                Liberar
                                            </button>
                                        @endif
                                        <button wire:click="editTable({{ $t->id }})" class="p-1.5 rounded-lg hover:bg-slate-100 text-sb-green cursor-pointer">
                                            <x-icon name="edit" class="w-4 h-4" />
                                        </button>
                                        <button wire:click="deleteTable({{ $t->id }})" class="p-1.5 rounded-lg hover:bg-red-50 text-red-600 cursor-pointer">
                                            <x-icon name="trash" class="w-4 h-4" />
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    @if($photoManagerTable)
                        <div class="lg:col-span-12 bg-white rounded-3xl p-5 sm:p-6 border-2 border-sky-300 shadow-sb space-y-5">
                            <div class="flex flex-wrap items-center justify-between gap-4">
                                <div>
                                    <span class="text-xs font-extrabold uppercase tracking-wider text-sky-700">CRUD de Fotos & Referências (Somente Admin)</span>
                                    <h3 class="font-display text-xl font-bold text-sb-dark">
                                        Galeria da {{ $photoManagerTable->name }}
                                    </h3>
                                </div>
                                <button type="button" wire:click="closePhotoManager" class="px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-xs font-bold text-slate-700 cursor-pointer">
                                    Fechar Galeria
                                </button>
                            </div>

                            <form wire:submit="saveTablePhoto" class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end bg-slate-50 p-4 rounded-2xl border border-slate-200">
                                <div class="md:col-span-5">
                                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">URL da Foto *</label>
                                    <input type="url" wire:model="photoUrl" required placeholder="https://images.unsplash.com/..."
                                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white text-sm">
                                    @error('photoUrl') <span class="text-xs text-red-600 font-semibold">{{ $message }}</span> @enderror
                                </div>
                                <div class="md:col-span-5">
                                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Referência / Legenda da Foto</label>
                                    <input type="text" wire:model="photoCaption" placeholder="Ex: Vista próxima ao jardim vertical"
                                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white text-sm">
                                </div>
                                <div class="md:col-span-2 flex gap-2">
                                    <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-sb-green hover:bg-sb-dark text-white font-extrabold text-xs cursor-pointer">
                                        {{ $editingPhotoId ? 'Salvar' : 'Adicionar' }}
                                    </button>
                                    @if($editingPhotoId)
                                        <button type="button" wire:click="resetPhotoForm" class="py-2.5 px-3 rounded-xl bg-slate-200 text-slate-700 font-bold text-xs cursor-pointer">
                                            X
                                        </button>
                                    @endif
                                </div>
                            </form>

                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                                @forelse($photoManagerTable->photos as $photo)
                                    <div class="rounded-2xl overflow-hidden border border-slate-200 bg-white flex flex-col justify-between">
                                        <img src="{{ $photo->photo_url }}" alt="{{ $photo->caption ?: $photoManagerTable->name }}" class="w-full h-40 object-cover bg-slate-100">
                                        <div class="p-3.5 flex items-start justify-between gap-2">
                                            <p class="text-xs font-semibold text-slate-700">{{ $photo->caption ?: 'Sem legenda' }}</p>
                                            <div class="flex items-center gap-1 shrink-0">
                                                <button type="button" wire:click="editTablePhoto({{ $photo->id }})" class="p-1.5 rounded-lg hover:bg-slate-100 text-sb-green cursor-pointer">
                                                    <x-icon name="edit" class="w-4 h-4" />
                                                </button>
                                                <button type="button" wire:click="deleteTablePhoto({{ $photo->id }})" class="p-1.5 rounded-lg hover:bg-red-50 text-red-600 cursor-pointer">
                                                    <x-icon name="trash" class="w-4 h-4" />
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <p class="text-xs text-slate-500 italic col-span-full">Nenhuma foto cadastrada ainda para esta mesa.</p>
                                @endforelse
                            </div>
                        </div>
                    @endif
                </div>
            @endif

            {{-- ABA 5: CRUD COMPLETO DE AVISOS (NOTICES) --}}
            @if($activeTab === 'notices')
                <div wire:key="admin-tab-notices" class="grid grid-cols-1 lg:grid-cols-12 gap-8 screen-transition">
                    <div class="lg:col-span-4">
                        <div class="bg-white rounded-3xl p-6 border border-emerald-950/10 shadow-sb-sm">
                            <span class="text-xs font-extrabold uppercase tracking-wider text-sb-green">Comunicação Instantânea</span>
                            <h2 class="font-display text-xl font-bold text-sb-dark mt-1 mb-4">
                                {{ $editingNoticeId ? 'Editar Aviso' : 'Novo Aviso ou Promoção' }}
                            </h2>

                            <form wire:submit="saveNotice" class="space-y-4">
                                <div>
                                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Título do Aviso</label>
                                    <input type="text" wire:model="noticeTitle" required placeholder="Ex: Happy Hour 2x1 nos Frappuccinos!"
                                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm">
                                </div>

                                <div>
                                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Tipo de Alerta</label>
                                    <select wire:model="noticeType" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm bg-white">
                                        <option value="promo">🎁 Promoção Especial</option>
                                        <option value="highlight">✨ Destaque da Casa</option>
                                        <option value="info">ℹ️ Comunicado Informativo</option>
                                        <option value="warning">⚠️ Aviso Importante</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Mensagem Completa</label>
                                    <textarea wire:model="noticeContent" rows="3" required placeholder="Escreva o conteúdo que aparecerá para os clientes..."
                                              class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm"></textarea>
                                </div>

                                <label class="inline-flex items-center gap-2 text-xs font-bold text-slate-700 cursor-pointer">
                                    <input type="checkbox" wire:model="noticeIsActive" class="rounded text-sb-green w-4 h-4">
                                    Visível imediatamente para os clientes
                                </label>

                                <button type="submit" class="w-full py-3 rounded-xl bg-sb-green hover:bg-sb-dark text-white font-extrabold text-sm transition cursor-pointer">
                                    {{ $editingNoticeId ? 'Salvar Aviso' : 'Publicar Aviso no Mural' }}
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="lg:col-span-8 space-y-4">
                        @foreach($notices as $n)
                            <div class="bg-white rounded-2xl p-5 border border-emerald-950/10 shadow-sm flex items-start justify-between gap-4">
                                <div>
                                    <div class="flex items-center gap-2">
                                        <span class="text-[10px] font-extrabold uppercase px-2.5 py-0.5 rounded-full {{ $n->is_active ? 'bg-emerald-100 text-sb-green' : 'bg-slate-100 text-slate-500' }}">
                                            {{ $n->is_active ? 'Ativo no Mural' : 'Oculto' }}
                                        </span>
                                        <span class="text-xs font-bold text-slate-400 uppercase">{{ $n->type }}</span>
                                    </div>
                                    <h3 class="font-bold text-slate-900 text-base mt-1.5">{{ $n->title }}</h3>
                                    <p class="text-xs text-slate-600 mt-1 leading-relaxed">{{ $n->content }}</p>
                                </div>
                                <div class="flex items-center gap-1.5 shrink-0">
                                    <button wire:click="toggleNotice({{ $n->id }})" class="text-xs font-bold px-2.5 py-1.5 rounded-lg border border-slate-200 hover:bg-slate-50 cursor-pointer">
                                        {{ $n->is_active ? 'Ocultar' : 'Ativar' }}
                                    </button>
                                    <button wire:click="editNotice({{ $n->id }})" class="p-2 rounded-lg hover:bg-slate-100 text-sb-green cursor-pointer">
                                        <x-icon name="edit" class="w-4 h-4" />
                                    </button>
                                    <button wire:click="deleteNotice({{ $n->id }})" class="p-2 rounded-lg hover:bg-red-50 text-red-600 cursor-pointer">
                                        <x-icon name="trash" class="w-4 h-4" />
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- ABA 6: GESTÃO DE PEDIDOS & LOCALIZAÇÃO PARA GARÇONS --}}
            @if($activeTab === 'orders')
                <div wire:key="admin-tab-orders" class="space-y-6 screen-transition">
                    <div class="flex flex-wrap items-center justify-between gap-4">
                        <div>
                            <span class="text-xs font-extrabold uppercase tracking-wider text-sb-green">Operação de Salão & Cozinha</span>
                            <h2 class="font-display text-2xl font-bold text-sb-dark">Fila de Pedidos Vinculados às Mesas QR</h2>
                        </div>
                    </div>

                    @if($orders->isEmpty())
                        <div class="bg-white rounded-3xl p-12 text-center border border-emerald-950/10">
                            <x-icon name="shopping-bag" class="w-12 h-12 text-slate-300 mx-auto" />
                            <h3 class="font-bold text-slate-700 mt-3">Nenhum pedido registrado ainda</h3>
                            <p class="text-xs text-slate-500 mt-1">Assim que um cliente reservar uma mesa e pedir, o pedido aparecerá aqui com a localização exata para o garçom.</p>
                        </div>
                    @else
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            @foreach($orders as $order)
                                <div class="bg-white rounded-3xl p-6 border-2 transition {{ $order->waiter_called ? 'border-amber-400 shadow-lg' : 'border-emerald-950/10 shadow-sm' }}">
                                    @if($order->waiter_called)
                                        <div class="mb-4 p-3 rounded-2xl bg-amber-100 border border-amber-300 flex items-center justify-between">
                                            <div class="flex items-center gap-2 text-amber-900 text-xs font-extrabold">
                                                <x-icon name="concierge-bell" class="w-4 h-4" />
                                                GARÇOM SOLICITADO NA MESA #{{ $order->diningTable->number }}!
                                            </div>
                                            <button wire:click="resolveWaiterCall({{ $order->id }})" class="px-2.5 py-1 rounded-lg bg-amber-900 text-white text-[11px] font-bold cursor-pointer">
                                                Marcar Atendido
                                            </button>
                                        </div>
                                    @endif

                                    <div class="flex items-start justify-between gap-4">
                                        <div>
                                            <div class="flex items-center gap-2">
                                                <span class="px-3 py-1 rounded-full bg-sb-dark text-white font-extrabold text-xs">
                                                    Pedido #{{ $order->id }}
                                                </span>
                                                <span class="px-3 py-1 rounded-full bg-sb-mint text-sb-green font-extrabold text-xs flex items-center gap-1">
                                                    <x-icon name="qr-code" class="w-3.5 h-3.5" />
                                                    Mesa #{{ $order->diningTable->number }}
                                                </span>
                                            </div>
                                            <p class="text-xs font-bold text-slate-700 mt-2 flex items-center gap-1">
                                                <x-icon name="map-pin" class="w-3.5 h-3.5 text-sb-green" />
                                                Localização Garçom: {{ $order->diningTable->location }}
                                            </p>
                                            <p class="text-xs text-slate-500 mt-0.5">
                                                Cliente: <strong>{{ $order->user->name }}</strong> • Pagamento: {{ $order->payment_method }}
                                            </p>
                                        </div>
                                        <div class="text-right">
                                            <p class="font-display text-xl font-extrabold text-sb-green">
                                                R$ {{ number_format($order->total, 2, ',', '.') }}
                                            </p>
                                            <span class="text-[11px] text-slate-400">{{ $order->created_at->format('H:i') }}</span>
                                        </div>
                                    </div>

                                    <!-- Itens do Pedido -->
                                    @php
                                        $adminOrderPrepTime = $order->items->max(fn ($i) => $i->dish->prep_time ?? 15) ?? 15;
                                    @endphp
                                    <div class="mt-4 pt-4 border-t border-slate-100 space-y-2">
                                        <div class="flex items-center justify-between text-[11px] font-bold text-slate-500 pb-1">
                                            <span>Itens do Pedido</span>
                                            <span class="inline-flex items-center gap-1 text-sb-green">
                                                <x-icon name="clock" class="w-3.5 h-3.5" /> Preparo estimado: {{ $adminOrderPrepTime }} min
                                            </span>
                                        </div>
                                        @foreach($order->items as $item)
                                            <div class="flex items-center justify-between text-xs">
                                                <span class="font-bold text-slate-800">
                                                    {{ $item->quantity }}x {{ $item->dish->name ?? 'Item' }}
                                                    <span class="text-slate-400 font-semibold">({{ $item->dish->prep_time ?? 15 }} min)</span>
                                                </span>
                                                <span class="text-slate-500">
                                                    R$ {{ number_format($item->unit_price * $item->quantity, 2, ',', '.') }}
                                                </span>
                                            </div>
                                        @endforeach
                                        @if($order->notes)
                                            <p class="text-xs bg-slate-50 p-2.5 rounded-xl text-slate-600 italic">
                                                Obs: "{{ $order->notes }}"
                                            </p>
                                        @endif
                                    </div>

                                    <!-- Controle de Status pelo Admin / Garçom -->
                                    <div class="mt-5 pt-4 border-t border-slate-100 flex flex-wrap items-center gap-2">
                                        @foreach(['pending' => 'Pendente', 'preparing' => 'Preparando', 'ready' => 'Pronto p/ Garçom', 'delivered' => 'Entregue na Mesa', 'cancelled' => 'Cancelar'] as $stKey => $stLabel)
                                            <button wire:click="updateOrderStatus({{ $order->id }}, '{{ $stKey }}')"
                                                    class="px-3 py-1.5 rounded-xl text-xs font-extrabold transition cursor-pointer {{ $order->status === $stKey ? 'bg-sb-green text-white shadow' : 'bg-slate-100 hover:bg-slate-200 text-slate-700' }}">
                                                {{ $stLabel }}
                                            </button>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endif

            {{-- ABA 7: GESTÃO DE USUÁRIOS (ADMIN, COZINHA, GARÇOM & CLIENTES) --}}
            @if($activeTab === 'users')
                <div wire:key="admin-tab-users" class="bg-white rounded-3xl p-6 border border-emerald-950/10 shadow-sb-sm screen-transition">
                    <div class="mb-6">
                        <span class="text-xs font-extrabold uppercase tracking-wider text-sb-green">Controle de Acesso</span>
                        <h2 class="font-display text-2xl font-bold text-sb-dark">Usuários Cadastrados (Admin, Cozinha, Garçom & Cliente)</h2>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="border-b border-slate-200 text-[11px] font-extrabold uppercase text-slate-400">
                                    <th class="py-3 px-4">Nome</th>
                                    <th class="py-3 px-4">E-mail</th>
                                    <th class="py-3 px-4">Perfil</th>
                                    <th class="py-3 px-4">Pedidos</th>
                                    <th class="py-3 px-4 text-right">Ações</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-sm">
                                @foreach($users as $u)
                                    @php
                                        $uBadge = match($u->role) {
                                            'admin' => 'bg-sb-gold/25 text-sb-dark',
                                            'kitchen' => 'bg-orange-100 text-orange-800',
                                            'waiter' => 'bg-sky-100 text-sky-800',
                                            default => 'bg-emerald-100 text-sb-green',
                                        };
                                    @endphp
                                    <tr class="hover:bg-slate-50/80">
                                        <td class="py-3.5 px-4 font-bold text-slate-900">{{ $u->name }}</td>
                                        <td class="py-3.5 px-4 text-slate-600 font-mono text-xs">{{ $u->email }}</td>
                                        <td class="py-3.5 px-4">
                                            <span class="px-2.5 py-1 rounded-full text-xs font-extrabold {{ $uBadge }}">
                                                {{ $u->roleLabel() }}
                                            </span>
                                        </td>
                                        <td class="py-3.5 px-4 text-xs font-semibold text-slate-500">{{ $u->orders_count }} pedidos</td>
                                        <td class="py-3.5 px-4 text-right space-x-2">
                                            @if($u->id !== $user->id)
                                                <select wire:change="setUserRole({{ $u->id }}, $event.target.value)"
                                                        class="px-2.5 py-1 rounded-lg border border-slate-200 text-xs font-bold text-slate-700 bg-white">
                                                    <option value="client" @selected($u->role === 'client')>Cliente</option>
                                                    <option value="kitchen" @selected($u->role === 'kitchen')>Cozinha</option>
                                                    <option value="waiter" @selected($u->role === 'waiter')>Garçom</option>
                                                    <option value="admin" @selected($u->role === 'admin')>Administrador</option>
                                                </select>
                                                <button wire:click="deleteUser({{ $u->id }})" class="text-xs font-bold text-red-600 hover:underline cursor-pointer">
                                                    Excluir
                                                </button>
                                            @else
                                                <span class="text-xs text-slate-400 italic">Sua conta atual</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

        @elseif(($user->isKitchen() || $user->isAdmin()) && $activeTab === 'kitchen_view')
            @include('livewire.partials.kitchen-panel')

        @elseif(($user->isWaiter() || $user->isAdmin()) && $activeTab === 'waiter_view')
            @include('livewire.partials.waiter-panel')

        @else
            {{-- ==================================================================== --}}
            {{-- MODO 2: ÁREA DO CLIENTE (RESERVA DE MESA COM QR CODE + PEDIDOS)      --}}
            {{-- ==================================================================== --}}
            <div wire:key="client-portal-view" class="space-y-8 screen-transition">

                <!-- Avisos do Restaurante no Topo -->
                @if($activeNotices->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                        @foreach($activeNotices as $notice)
                            <div class="rounded-2xl p-4 bg-gradient-to-br from-sb-dark to-sb-green text-white shadow-sm flex items-start gap-3">
                                <div class="w-9 h-9 rounded-xl bg-white/15 flex items-center justify-center shrink-0 mt-0.5">
                                    <x-icon name="megaphone" class="w-4 h-4 text-sb-mint" />
                                </div>
                                <div>
                                    <h4 class="text-xs font-extrabold text-sb-mint uppercase tracking-wider">{{ $notice->title }}</h4>
                                    <p class="text-xs text-emerald-50/90 mt-1 leading-relaxed">{{ $notice->content }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

                <!-- Navegação de Etapas do Cliente com Transição -->
                <div class="bg-white rounded-3xl p-2 border border-emerald-950/10 shadow-sb-sm flex flex-wrap items-center justify-between gap-2">
                    <div class="flex flex-wrap items-center gap-2">
                        <button type="button"
                                wire:click="switchClientTab('reserve_table')"
                                class="px-5 py-3 rounded-2xl text-xs font-extrabold flex items-center gap-2.5 transition-all cursor-pointer {{ $clientTab === 'reserve_table' ? 'bg-sb-green text-white shadow-md' : 'text-slate-600 hover:bg-sb-soft' }}">
                            <x-icon name="qr-code" class="w-4 h-4" />
                            <span>1. Reservar Mesa & Meu QR Code</span>
                            @if($myReservedTable)
                                <span class="px-2 py-0.5 rounded-full bg-white/20 text-[10px]">Mesa #{{ $myReservedTable->number }}</span>
                            @endif
                        </button>

                        <button type="button"
                                wire:click="switchClientTab('menu')"
                                class="px-5 py-3 rounded-2xl text-xs font-extrabold flex items-center gap-2.5 transition-all cursor-pointer {{ $clientTab === 'menu' ? 'bg-sb-green text-white shadow-md' : 'text-slate-600 hover:bg-sb-soft' }}">
                            <x-icon name="coffee" class="w-4 h-4" />
                            <span>2. Cardápio Digital & Pedir</span>
                            @if(count($cart) > 0)
                                <span class="px-2 py-0.5 rounded-full bg-amber-400 text-sb-deep text-[10px] font-black">{{ collect($cart)->sum('quantity') }}</span>
                            @endif
                        </button>

                        <button type="button"
                                wire:click="switchClientTab('my_orders')"
                                class="px-5 py-3 rounded-2xl text-xs font-extrabold flex items-center gap-2.5 transition-all cursor-pointer {{ $clientTab === 'my_orders' ? 'bg-sb-green text-white shadow-md' : 'text-slate-600 hover:bg-sb-soft' }}">
                            <x-icon name="receipt" class="w-4 h-4" />
                            <span>3. Acompanhar Meus Pedidos ({{ $myOrders->count() }})</span>
                        </button>

                        <a href="{{ route('favoritos') }}" wire:navigate
                           class="px-5 py-3 rounded-2xl text-xs font-extrabold flex items-center gap-2.5 transition-all text-rose-700 bg-rose-50 hover:bg-rose-100 border border-rose-200">
                            <x-icon name="heart" class="w-4 h-4" />
                            <span>4. Comidas Favoritas & Avaliações</span>
                        </a>
                    </div>

                    @if($myReservedTable)
                        <button type="button"
                                wire:click="callWaiter"
                                class="px-4 py-2.5 rounded-2xl bg-amber-500 hover:bg-amber-600 text-white font-extrabold text-xs shadow flex items-center gap-2 transition cursor-pointer">
                            <x-icon name="concierge-bell" class="w-4 h-4" />
                            Chamar Garçom na Mesa #{{ $myReservedTable->number }}
                        </button>
                    @endif
                </div>

                {{-- SUB-ABA CLIENTE 1: RESERVAR MESA & QR CODE PARA OS GARÇONS --}}
                @if($clientTab === 'reserve_table')
                    <div wire:key="client-subtab-reserve" class="space-y-8 screen-transition">

                        @if($myReservedTable)
                            <!-- CARTÃO DE DESTAQUE DA MESA RESERVADA COM QR CODE LOCALIZADOR -->
                            <div class="bg-gradient-to-br from-sb-green via-sb-bright to-sb-dark rounded-3xl p-6 sm:p-8 text-white shadow-sb border border-sb-mint/30">
                                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                                    <div class="lg:col-span-8 space-y-4">
                                        <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-white/15 text-sb-mint text-xs font-extrabold uppercase tracking-wider">
                                            <x-icon name="check-circle" class="w-4 h-4" /> Mesa Reservada & Ativa para Pedidos
                                        </div>
                                        <h2 class="font-display text-3xl sm:text-4xl font-extrabold">
                                            {{ $myReservedTable->name }}
                                        </h2>
                                        <p class="text-sm sm:text-base text-emerald-100 flex items-center gap-2">
                                            <x-icon name="map-pin" class="w-5 h-5 text-sb-mint shrink-0" />
                                            <span><strong>Localização para o Garçom:</strong> {{ $myReservedTable->location }}</span>
                                        </p>

                                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 pt-2">
                                            <div class="bg-white/10 rounded-2xl p-3 border border-white/10">
                                                <span class="text-[10px] uppercase tracking-wider text-emerald-200 block">Código QR da Mesa</span>
                                                <span class="font-mono font-extrabold text-sm">{{ $myReservedTable->qr_token }}</span>
                                            </div>
                                            <div class="bg-white/10 rounded-2xl p-3 border border-white/10">
                                                <span class="text-[10px] uppercase tracking-wider text-emerald-200 block">Ocupantes</span>
                                                <span class="font-extrabold text-sm">{{ $myReservedTable->guests_count ?? 2 }} pessoas</span>
                                            </div>
                                            <div class="bg-white/10 rounded-2xl p-3 border border-white/10 col-span-2 sm:col-span-1">
                                                <span class="text-[10px] uppercase tracking-wider text-emerald-200 block">Horário Reserva</span>
                                                <span class="font-extrabold text-sm">{{ optional($myReservedTable->reserved_at)->format('H:i') ?? 'Agora' }}</span>
                                            </div>
                                        </div>

                                        <div class="flex flex-wrap items-center gap-3 pt-3">
                                            <button wire:click="switchClientTab('menu')"
                                                    class="px-6 py-3.5 rounded-2xl bg-white text-sb-green hover:bg-sb-mint font-extrabold text-sm shadow-lg transition flex items-center gap-2 cursor-pointer">
                                                <x-icon name="coffee" class="w-4 h-4" />
                                                Ir para o Cardápio Fazer Pedido
                                                <x-icon name="arrow-right" class="w-4 h-4" />
                                            </button>
                                            <button wire:click="openQrModal({{ $myReservedTable->id }})"
                                                    class="px-5 py-3.5 rounded-2xl bg-sb-dark/80 hover:bg-sb-dark text-white border border-white/20 font-bold text-xs transition flex items-center gap-2 cursor-pointer">
                                                <x-icon name="qr-code" class="w-4 h-4" />
                                                Ampliar QR Code para o Garçom
                                            </button>
                                            <button wire:click="releaseMyTable"
                                                    class="px-4 py-3.5 rounded-2xl bg-red-500/20 hover:bg-red-500 text-white font-bold text-xs transition cursor-pointer">
                                                Trocar / Liberar Mesa
                                            </button>
                                        </div>
                                    </div>

                                    <!-- Card Branco do QR Code Oficial da Mesa -->
                                    <div class="lg:col-span-4 flex justify-center">
                                        <div class="bg-white text-slate-900 rounded-3xl p-5 shadow-2xl border-4 border-sb-mint text-center max-w-[260px] w-full">
                                            <div class="flex items-center justify-center gap-1.5 text-sb-green font-extrabold text-xs uppercase tracking-wider mb-2">
                                                <x-icon name="qr-code" class="w-4 h-4" /> Localizador de Garçom
                                            </div>
                                            <img src="{{ $myReservedTable->qr_code_image_url }}"
                                                 alt="QR Code Mesa {{ $myReservedTable->number }}"
                                                 class="w-44 h-44 mx-auto rounded-xl border border-slate-100 p-1">
                                            <p class="font-display font-extrabold text-lg text-sb-dark mt-2">
                                                MESA #{{ str_pad((string) $myReservedTable->number, 2, '0', STR_PAD_LEFT) }}
                                            </p>
                                            <p class="text-[11px] text-slate-500 leading-tight mt-0.5">
                                                {{ $myReservedTable->location }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @else
                            <!-- Instrução Inicial de Reserva Obrigatória -->
                            <div class="bg-white rounded-3xl p-6 sm:p-8 border-2 border-sb-green/25 shadow-sb-sm">
                                <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                                    <div>
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-sb-mint text-sb-green text-xs font-extrabold uppercase">
                                            <x-icon name="qr-code" class="w-3.5 h-3.5" /> Passo 1 Obrigatório
                                        </span>
                                        <h2 class="font-display text-2xl sm:text-3xl font-extrabold text-sb-dark mt-2">
                                            Reserve sua mesa antes de pedir seu prato
                                        </h2>
                                        <p class="text-sm text-slate-600 mt-1 max-w-2xl">
                                            Selecione uma das mesas disponíveis abaixo. Assim que reservar, geraremos o <strong>Código QR da Mesa</strong> para que os garçons saibam exatamente onde levar seu pedido!
                                        </p>
                                    </div>

                                    <!-- Configuração rápida da reserva -->
                                    <div class="flex flex-wrap sm:flex-nowrap items-end gap-3 bg-sb-soft p-4 rounded-2xl border border-sb-green/15">
                                        <div>
                                            <label class="block text-[11px] font-extrabold uppercase text-sb-dark mb-1">Pessoas</label>
                                            <input type="number" min="1" max="12" wire:model="reservationGuests"
                                                   class="w-20 px-3 py-2 rounded-xl border border-slate-200 bg-white text-sm font-bold">
                                        </div>
                                        <div class="flex-1 min-w-[180px]">
                                            <label class="block text-[11px] font-extrabold uppercase text-sb-dark mb-1">Preferência / Observação</label>
                                            <input type="text" wire:model="reservationNotes" placeholder="Ex: Perto da tomada / janela"
                                                   class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-white text-sm">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- Mapa de Todas as Mesas do Restaurante -->
                        <div>
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="font-display text-xl font-bold text-sb-dark">
                                    Mapa de Mesas & Setores do Restaurante
                                </h3>
                                <div class="flex items-center gap-4 text-xs font-bold">
                                    <span class="flex items-center gap-1.5 text-sb-green">
                                        <span class="w-3 h-3 rounded-full bg-sb-green inline-block"></span> Livre para Reserva
                                    </span>
                                    <span class="flex items-center gap-1.5 text-amber-700">
                                        <span class="w-3 h-3 rounded-full bg-amber-500 inline-block"></span> Reservada / Ocupada
                                    </span>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                                @foreach($tables as $table)
                                    @php
                                        $isMine = $myReservedTable && $myReservedTable->id === $table->id;
                                        $isAvailable = $table->status === 'available';
                                    @endphp
                                    <div class="rounded-3xl p-5 border-2 transition-all duration-300 flex flex-col justify-between {{ $isMine ? 'bg-sb-soft border-sb-green shadow-lg ring-4 ring-sb-green/15' : ($isAvailable ? 'bg-white border-emerald-950/10 hover:border-sb-green shadow-sm' : 'bg-slate-100/80 border-slate-200 opacity-75') }}">
                                        <div>
                                            <div class="flex items-start justify-between gap-2">
                                                <span class="px-3 py-1 rounded-full text-[11px] font-extrabold uppercase {{ $isMine ? 'bg-sb-green text-white' : ($isAvailable ? 'bg-emerald-100 text-sb-green' : 'bg-amber-100 text-amber-800') }}">
                                                    {{ $isMine ? '★ Sua Mesa Atual' : ($isAvailable ? 'Disponível' : 'Ocupada') }}
                                                </span>
                                                <span class="text-xs font-bold text-slate-500 flex items-center gap-1">
                                                    <x-icon name="users" class="w-3.5 h-3.5" /> Até {{ $table->capacity }} lugares
                                                </span>
                                            </div>

                                            <h4 class="font-display text-lg font-bold text-slate-900 mt-3">{{ $table->name }}</h4>
                                            <p class="text-xs text-slate-600 mt-1.5 flex items-start gap-1.5">
                                                <x-icon name="map-pin" class="w-4 h-4 text-sb-green shrink-0 mt-0.5" />
                                                <span>{{ $table->location }}</span>
                                            </p>
                                        </div>

                                        <div class="mt-5 pt-4 border-t border-slate-200/70 flex items-center justify-between gap-2">
                                            <button type="button"
                                                    wire:click="openQrModal({{ $table->id }})"
                                                    class="px-3 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold flex items-center gap-1.5 transition cursor-pointer">
                                                <x-icon name="qr-code" class="w-4 h-4 text-sb-green" /> Ver QR
                                            </button>

                                            @if($isMine)
                                                <button type="button"
                                                        wire:click="switchClientTab('menu')"
                                                        class="flex-1 py-2.5 px-4 rounded-xl bg-sb-green text-white font-extrabold text-xs text-center shadow cursor-pointer">
                                                    Pedir Nesta Mesa →
                                                </button>
                                            @elseif($isAvailable)
                                                <button type="button"
                                                        wire:click="reserveTable({{ $table->id }})"
                                                        class="flex-1 py-2.5 px-4 rounded-xl bg-sb-dark hover:bg-sb-green text-white font-extrabold text-xs transition shadow cursor-pointer">
                                                    Reservar Mesa #{{ $table->number }}
                                                </button>
                                            @else
                                                <span class="text-xs font-bold text-slate-400">Indisponível</span>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif

                {{-- SUB-ABA CLIENTE 2: CARDÁPIO DIGITAL & CARRINHO VINCULADO À MESA --}}
                @if($clientTab === 'menu')
                    <div wire:key="client-subtab-menu" class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start screen-transition">
                        <!-- Lista de Categorias e Pratos (8 colunas) -->
                        <div class="lg:col-span-8 space-y-6">

                            @if(!$myReservedTable)
                                <div class="bg-amber-50 border-2 border-amber-300 rounded-2xl p-4 flex flex-wrap items-center justify-between gap-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-xl bg-amber-400 text-sb-deep flex items-center justify-center shrink-0">
                                            <x-icon name="alert-triangle" class="w-5 h-5" />
                                        </div>
                                        <div>
                                            <p class="font-bold text-sm text-amber-950">Você ainda não reservou uma mesa!</p>
                                            <p class="text-xs text-amber-800">Reserve sua mesa com QR Code para que o garçom saiba onde entregar seu pedido.</p>
                                        </div>
                                    </div>
                                    <button wire:click="switchClientTab('reserve_table')"
                                            class="px-4 py-2 rounded-xl bg-sb-green text-white text-xs font-extrabold cursor-pointer">
                                        Escolher Mesa Agora
                                    </button>
                                </div>
                            @endif

                            <!-- Busca e Filtro de Categorias -->
                            <div class="bg-white rounded-3xl p-4 border border-emerald-950/10 shadow-sm space-y-4">
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-slate-400">
                                        <x-icon name="search" class="w-4 h-4" />
                                    </span>
                                    <input type="text"
                                           wire:model.live.debounce.250ms="searchDish"
                                           placeholder="Pesquisar cafés, frappuccinos, pratos, croissants..."
                                           class="w-full pl-11 pr-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/70 focus:bg-white focus:border-sb-green text-sm outline-none">
                                </div>

                                <div class="flex items-center gap-2 overflow-x-auto pb-1">
                                    <button type="button"
                                            wire:click="$set('selectedCategoryId', null)"
                                            class="px-4 py-2 rounded-xl text-xs font-extrabold whitespace-nowrap transition cursor-pointer {{ is_null($selectedCategoryId) ? 'bg-sb-green text-white shadow' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                                        Todos os Itens
                                    </button>
                                    @foreach($categories as $cat)
                                        <button type="button"
                                                wire:click="$set('selectedCategoryId', {{ $cat->id }})"
                                                class="px-4 py-2 rounded-xl text-xs font-extrabold whitespace-nowrap flex items-center gap-1.5 transition cursor-pointer {{ $selectedCategoryId === $cat->id ? 'bg-sb-green text-white shadow' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                                            <x-icon :name="$cat->icon" class="w-3.5 h-3.5" />
                                            {{ $cat->name }}
                                        </button>
                                    @endforeach
                                </div>
                            </div>

                            <!-- Grid de Pratos -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                                @foreach($dishes->where('available', true) as $dish)
                                    <div class="bg-white rounded-3xl overflow-hidden border border-emerald-950/10 shadow-sm hover:shadow-md transition flex flex-col justify-between group">
                                        <div>
                                            <div class="h-44 bg-sb-soft relative overflow-hidden">
                                                @if($dish->image_url)
                                                    <img src="{{ $dish->image_url }}" alt="{{ $dish->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                                                @endif
                                                <span class="absolute top-3 left-3 bg-sb-dark/90 backdrop-blur-sm text-white text-[10px] font-bold px-2.5 py-1 rounded-full">
                                                    {{ $dish->category->name ?? 'Menu' }}
                                                </span>
                                                <span class="absolute top-3 right-3 bg-white/90 backdrop-blur-sm text-slate-700 text-[10px] font-bold px-2.5 py-1 rounded-full flex items-center gap-1">
                                                    <x-icon name="clock" class="w-3 h-3 text-sb-green" /> {{ $dish->prep_time }} min
                                                </span>
                                            </div>
                                            <div class="p-5">
                                                @if($dish->tags)
                                                    <span class="text-[10px] font-extrabold uppercase tracking-wider text-sb-green">{{ $dish->tags }}</span>
                                                @endif
                                                <h3 class="font-display text-lg font-bold text-slate-900 mt-0.5">{{ $dish->name }}</h3>
                                                <p class="text-xs text-slate-500 mt-1.5 leading-relaxed line-clamp-2">{{ $dish->description }}</p>
                                            </div>
                                        </div>

                                        <div class="px-5 pb-5 pt-2 flex items-center justify-between gap-3">
                                            <div>
                                                <span class="text-[10px] uppercase font-bold text-slate-400 block">Valor Unitário</span>
                                                <span class="font-display text-xl font-extrabold text-sb-green">
                                                    R$ {{ number_format($dish->price, 2, ',', '.') }}
                                                </span>
                                            </div>
                                            <button type="button"
                                                    wire:click="addToCart({{ $dish->id }})"
                                                    class="px-4 py-2.5 rounded-xl bg-sb-green hover:bg-sb-dark text-white font-extrabold text-xs shadow-md shadow-sb-green/20 transition flex items-center gap-1.5 cursor-pointer">
                                                <x-icon name="plus" class="w-4 h-4" />
                                                Pedir na Mesa
                                            </button>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Bandeja / Carrinho da Mesa + Divisão de Conta (4 colunas) -->
                        <div class="lg:col-span-4 lg:sticky lg:top-28 space-y-5">
                            <div class="bg-white rounded-3xl border border-emerald-950/10 shadow-sb overflow-hidden">
                                <div class="bg-sb-dark p-5 text-white flex items-center justify-between">
                                    <div class="flex items-center gap-2.5">
                                        <div class="w-9 h-9 rounded-xl bg-sb-green flex items-center justify-center">
                                            <x-icon name="shopping-bag" class="w-5 h-5" />
                                        </div>
                                        <div>
                                            <h3 class="font-display font-bold text-base">Bandeja da Mesa</h3>
                                            <p class="text-[11px] text-emerald-200/80">
                                                {{ $myReservedTable ? "Mesa #{$myReservedTable->number} ({$myReservedTable->qr_token})" : 'Selecione uma mesa para pedir' }}
                                            </p>
                                        </div>
                                    </div>
                                    <span class="px-2.5 py-1 rounded-full bg-white/15 text-xs font-extrabold">
                                        {{ collect($cart)->sum('quantity') }} itens
                                    </span>
                                </div>

                                <div class="p-5 space-y-4">
                                    @if(empty($cart))
                                        <div class="text-center py-8">
                                            <x-icon name="coffee" class="w-10 h-10 text-slate-300 mx-auto" />
                                            <p class="text-sm font-bold text-slate-600 mt-2">Sua bandeja está vazia</p>
                                            <p class="text-xs text-slate-400 mt-1">Escolha pratos ou cafés ao lado para enviar direto à cozinha.</p>
                                        </div>
                                    @else
                                        <div class="space-y-3 max-h-64 overflow-y-auto pr-1">
                                            @foreach($cart as $dishId => $item)
                                                <div class="flex items-center justify-between gap-3 p-3 rounded-2xl bg-slate-50 border border-slate-100">
                                                    <div class="min-w-0 flex-1">
                                                        <p class="font-bold text-xs text-slate-900 truncate">{{ $item['name'] }}</p>
                                                        <p class="text-xs font-extrabold text-sb-green mt-0.5">
                                                            R$ {{ number_format($item['price'] * $item['quantity'], 2, ',', '.') }}
                                                        </p>
                                                    </div>
                                                    <div class="flex items-center gap-1.5">
                                                        <button wire:click="updateCartQty({{ $dishId }}, -1)" class="w-7 h-7 rounded-lg bg-white border border-slate-200 flex items-center justify-center hover:bg-red-50 cursor-pointer">
                                                            <x-icon name="minus" class="w-3.5 h-3.5" />
                                                        </button>
                                                        <span class="text-xs font-extrabold w-5 text-center">{{ $item['quantity'] }}</span>
                                                        <button wire:click="updateCartQty({{ $dishId }}, 1)" class="w-7 h-7 rounded-lg bg-white border border-slate-200 flex items-center justify-center hover:bg-emerald-50 cursor-pointer">
                                                            <x-icon name="plus" class="w-3.5 h-3.5" />
                                                        </button>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>

                                        <div>
                                            <label class="block text-[11px] font-extrabold uppercase text-slate-600 mb-1">Observações para o Barista / Chef</label>
                                            <input type="text" wire:model="orderNotes" placeholder="Ex: Sem açúcar, leite vegetal, gelo à parte..."
                                                   class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs">
                                        </div>

                                        <div class="grid grid-cols-2 gap-3">
                                            <div>
                                                <label class="block text-[11px] font-extrabold uppercase text-slate-600 mb-1">Pagamento na Mesa</label>
                                                <select wire:model="paymentMethod" class="w-full px-2.5 py-2 rounded-xl border border-slate-200 text-xs bg-white font-semibold">
                                                    <option value="PIX">PIX QR Code</option>
                                                    <option value="Cartão na Mesa">Cartão (Garçom traz maquininha)</option>
                                                    <option value="Dinheiro">Dinheiro</option>
                                                </select>
                                            </div>
                                            <div>
                                                <label class="block text-[11px] font-extrabold uppercase text-slate-600 mb-1">Dividir Conta por</label>
                                                <input type="number" min="1" max="20" wire:model.live="splitPeople"
                                                       class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold">
                                            </div>
                                        </div>

                                        <!-- Resumo Financeiro + Divisão de Conta -->
                                        <div class="p-4 rounded-2xl bg-sb-soft border border-sb-green/20 space-y-1.5">
                                            <div class="flex items-center justify-between text-sm font-extrabold text-sb-dark">
                                                <span>Total do Pedido</span>
                                                <span class="text-lg text-sb-green">R$ {{ number_format($this->cartTotal, 2, ',', '.') }}</span>
                                            </div>
                                            @if($splitPeople > 1)
                                                <div class="flex items-center justify-between text-xs text-slate-600 pt-1 border-t border-sb-green/10">
                                                    <span class="flex items-center gap-1">
                                                        <x-icon name="calculator" class="w-3.5 h-3.5 text-sb-green" />
                                                        Valor por pessoa ({{ $splitPeople }}x)
                                                    </span>
                                                    <span class="font-extrabold text-sb-dark">
                                                        R$ {{ number_format($this->cartTotal / max(1, $splitPeople), 2, ',', '.') }}
                                                    </span>
                                                </div>
                                            @endif
                                        </div>

                                        <button type="button"
                                                wire:click="placeOrder"
                                                class="w-full py-3.5 rounded-2xl bg-sb-green hover:bg-sb-dark text-white font-extrabold text-sm shadow-lg shadow-sb-green/25 transition flex items-center justify-center gap-2 cursor-pointer">
                                            <x-icon name="check-circle" class="w-4 h-4" />
                                            Confirmar Pedido na Mesa
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                {{-- SUB-ABA CLIENTE 3: MEUS PEDIDOS & RASTREAMENTO EM TEMPO REAL --}}
                @if($clientTab === 'my_orders')
                    <div wire:key="client-subtab-orders" class="space-y-6 screen-transition">
                        @if($myOrders->isEmpty())
                            <div class="bg-white rounded-3xl p-12 text-center border border-emerald-950/10">
                                <x-icon name="receipt" class="w-12 h-12 text-slate-300 mx-auto" />
                                <h3 class="font-display text-xl font-bold text-slate-800 mt-3">Você ainda não realizou pedidos</h3>
                                <p class="text-xs text-slate-500 mt-1">Reserve sua mesa e escolha seus pratos favoritos no cardápio digital.</p>
                            </div>
                        @else
                            <div class="space-y-4">
                                @foreach($myOrders as $order)
                                    <div class="bg-white rounded-3xl p-6 border border-emerald-950/10 shadow-sb-sm">
                                        <div class="flex flex-wrap items-center justify-between gap-4 pb-4 border-b border-slate-100">
                                            <div>
                                                <div class="flex items-center gap-2">
                                                    <span class="px-3 py-1 rounded-full bg-sb-green text-white text-xs font-extrabold">
                                                        Pedido #{{ $order->id }}
                                                    </span>
                                                    <span class="px-3 py-1 rounded-full bg-sb-soft text-sb-dark text-xs font-bold flex items-center gap-1">
                                                        <x-icon name="qr-code" class="w-3.5 h-3.5 text-sb-green" />
                                                        Mesa #{{ $order->diningTable->number }} • {{ $order->diningTable->location }}
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="text-right">
                                                <span class="font-display text-xl font-extrabold text-sb-green">
                                                    R$ {{ number_format($order->total, 2, ',', '.') }}
                                                </span>
                                                <span class="block text-[11px] text-slate-400">{{ $order->payment_method }}</span>
                                            </div>
                                        </div>

                                        <!-- Barra de Progresso Visual do Pedido -->
                                        @php
                                            $steps = [
                                                'pending' => 1,
                                                'preparing' => 2,
                                                'ready' => 3,
                                                'delivered' => 4,
                                            ];
                                            $currentStep = $steps[$order->status] ?? 1;
                                        @endphp
                                        <div class="grid grid-cols-4 gap-2 my-5">
                                            <div class="p-3 rounded-2xl text-center {{ $currentStep >= 1 ? 'bg-sb-mint/70 text-sb-dark font-bold' : 'bg-slate-100 text-slate-400' }}">
                                                <p class="text-xs">1. Recebido</p>
                                            </div>
                                            <div class="p-3 rounded-2xl text-center {{ $currentStep >= 2 ? 'bg-sb-mint/70 text-sb-dark font-bold' : 'bg-slate-100 text-slate-400' }}">
                                                <p class="text-xs">2. Em Preparo</p>
                                            </div>
                                            <div class="p-3 rounded-2xl text-center {{ $currentStep >= 3 ? 'bg-sb-green text-white font-bold' : 'bg-slate-100 text-slate-400' }}">
                                                <p class="text-xs">3. Garçom a Caminho</p>
                                            </div>
                                            <div class="p-3 rounded-2xl text-center {{ $currentStep >= 4 ? 'bg-sb-dark text-white font-bold' : 'bg-slate-100 text-slate-400' }}">
                                                <p class="text-xs">4. Entregue na Mesa</p>
                                            </div>
                                        </div>

                                        @if($order->status === 'ready' || ($order->delivery_notified && $order->status !== 'delivered'))
                                            <div class="mb-4 p-3.5 rounded-2xl bg-emerald-50 border-2 border-sb-green/40 flex items-center gap-3 text-sb-dark">
                                                <div class="w-9 h-9 rounded-xl bg-sb-green text-white flex items-center justify-center shrink-0">
                                                    <x-icon name="bell" class="w-5 h-5" />
                                                </div>
                                                <div class="text-xs">
                                                    <p class="font-extrabold text-sb-green uppercase tracking-wider">Aviso da Cozinha</p>
                                                    <p class="font-bold mt-0.5">
                                                        Seu pedido está pronto e será entregue na Mesa #{{ $order->diningTable->number }} por um garçom!
                                                    </p>
                                                </div>
                                            </div>
                                        @elseif($order->status === 'delivered')
                                            <div class="mb-4 p-3 rounded-2xl bg-slate-100 border border-slate-200 flex items-center gap-2 text-xs font-bold text-slate-700">
                                                <x-icon name="check-circle" class="w-4 h-4 text-sb-green" />
                                                Pedido entregue na Mesa #{{ $order->diningTable->number }}
                                                @if($order->waiter) por {{ $order->waiter->name }} @endif.
                                            </div>
                                        @endif

                                        @php
                                            $clientOrderPrepTime = $order->items->max(fn ($i) => $i->dish->prep_time ?? 15) ?? 15;
                                        @endphp
                                        <div class="space-y-1.5 text-xs text-slate-600">
                                            <div class="flex items-center justify-between text-[11px] font-bold text-slate-500 pb-1">
                                                <span>Itens pedidos</span>
                                                <span class="inline-flex items-center gap-1 text-sb-green">
                                                    <x-icon name="clock" class="w-3.5 h-3.5" /> Tempo de preparo: {{ $clientOrderPrepTime }} min
                                                </span>
                                            </div>
                                            @foreach($order->items as $item)
                                                <div class="flex justify-between">
                                                    <span class="font-semibold">
                                                        {{ $item->quantity }}x {{ $item->dish->name ?? 'Prato' }}
                                                        <span class="text-slate-400 font-normal">({{ $item->dish->prep_time ?? 15 }} min)</span>
                                                    </span>
                                                    <span>R$ {{ number_format($item->unit_price * $item->quantity, 2, ',', '.') }}</span>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endif

            </div>
        @endif
    </div>

    <!-- MODAL DE QR CODE DA MESA (LOCALIZADOR PARA OS GARÇONS & CLIENTES) -->
    @if($qrModalTable)
        <div class="fixed inset-0 z-50 bg-sb-deep/80 backdrop-blur-sm flex items-center justify-center p-4 screen-transition">
            <div class="bg-white rounded-3xl max-w-md w-full max-h-[92vh] overflow-y-auto shadow-2xl border-2 border-sb-mint">
                <div class="bg-gradient-to-r from-sb-green to-sb-dark p-6 text-white flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-white/15 flex items-center justify-center">
                            <x-icon name="qr-code" class="w-6 h-6" />
                        </div>
                        <div>
                            <span class="text-[10px] font-extrabold uppercase tracking-widest text-sb-mint">Identificador Oficial de Mesa</span>
                            <h3 class="font-display text-xl font-extrabold">{{ $qrModalTable->name }}</h3>
                        </div>
                    </div>
                    <button wire:click="closeQrModal" class="p-2 rounded-xl bg-white/10 hover:bg-white/20 text-white cursor-pointer">
                        <x-icon name="x" class="w-5 h-5" />
                    </button>
                </div>

                <div class="p-6 text-center space-y-4">
                    <div class="inline-block p-4 rounded-3xl bg-sb-soft border-2 border-sb-green/20 shadow-inner">
                        <img src="{{ $qrModalTable->qr_code_image_url }}"
                             alt="QR Code Mesa {{ $qrModalTable->number }}"
                             class="w-52 h-52 mx-auto rounded-xl bg-white p-2">
                    </div>

                    <div class="bg-slate-50 rounded-2xl p-4 border border-slate-200 text-left space-y-2 text-xs">
                        <div class="flex items-center justify-between">
                            <span class="text-slate-500 font-bold uppercase">Número da Mesa:</span>
                            <span class="font-extrabold text-sb-green text-sm">MESA #{{ str_pad((string) $qrModalTable->number, 2, '0', STR_PAD_LEFT) }}</span>
                        </div>
                        <div class="flex items-start justify-between gap-2">
                            <span class="text-slate-500 font-bold uppercase shrink-0">Localização Garçom:</span>
                            <span class="font-bold text-slate-800 text-right">{{ $qrModalTable->location }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-slate-500 font-bold uppercase">Token QR:</span>
                            <span class="font-mono font-bold text-slate-700">{{ $qrModalTable->qr_token }}</span>
                        </div>
                        @if($qrModalTable->reservedBy)
                            <div class="flex items-center justify-between pt-2 border-t border-slate-200">
                                <span class="text-slate-500 font-bold uppercase">Cliente na Mesa:</span>
                                <span class="font-extrabold text-amber-800">{{ $qrModalTable->reservedBy->name }}</span>
                            </div>
                        @endif
                    </div>

                    <p class="text-xs text-slate-500 leading-relaxed">
                        Este código QR leva para a página externa com fotos e referências da mesa para o cliente e garçons localizarem sem erros.
                    </p>

                    <div class="flex flex-col sm:flex-row gap-2.5 pt-2">
                        <a href="{{ route('mesa.show', $qrModalTable->qr_token) }}" target="_blank"
                           class="flex-1 py-3 rounded-xl bg-sb-mint hover:bg-sb-green hover:text-white text-sb-dark font-extrabold text-xs flex items-center justify-center gap-2 transition">
                            <x-icon name="map-pin" class="w-4 h-4" /> Ver Fotos & Local
                        </a>
                        <button onclick="window.print()" class="flex-1 py-3 rounded-xl bg-sb-soft hover:bg-sb-mint text-sb-dark font-extrabold text-xs flex items-center justify-center gap-2 transition cursor-pointer">
                            <x-icon name="printer" class="w-4 h-4" /> Imprimir Placa
                        </button>
                        <button wire:click="closeQrModal" class="flex-1 py-3 rounded-xl bg-sb-green hover:bg-sb-dark text-white font-extrabold text-xs transition cursor-pointer">
                            Fechar
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

