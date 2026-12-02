<div class="min-h-screen flex flex-col bg-sb-cream overflow-x-hidden">
    <!-- Topbar -->
    <header class="sticky top-0 z-40 bg-sb-dark text-white border-b border-white/10 shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3 flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <a href="{{ route('painel') }}" wire:navigate class="flex items-center gap-3 group">
                    <div class="w-10 h-10 rounded-full bg-sb-green flex items-center justify-center text-white border-2 border-sb-mint shadow-md group-hover:scale-105 transition">
                        <x-icon name="heart" class="w-5 h-5" />
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="font-display text-xl font-extrabold tracking-tight text-white">CARDAPIO</span>
                            @php
                                $badgeColor = match($user->role) {
                                    'admin' => 'bg-sb-gold text-sb-deep',
                                    'kitchen' => 'bg-orange-400 text-slate-950',
                                    default => 'bg-sb-emerald text-white',
                                };
                            @endphp
                            <span class="text-[10px] font-extrabold uppercase tracking-wider px-2.5 py-0.5 rounded-full {{ $badgeColor }}">
                                Perfil {{ $user->roleLabel() }}
                            </span>
                        </div>
                        <p class="text-[11px] text-emerald-200/75 hidden sm:block">
                            {{ $viewMode === 'analytics' ? 'Relatório Gráfico de Favoritos & Avaliações por Prato' : 'Minhas Comidas Favoritas & Avaliação do Cardápio' }}
                        </p>
                    </div>
                </a>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                @if($user->isAdmin())
                    <button type="button"
                            wire:click="setViewMode('{{ $viewMode === 'analytics' ? 'client' : 'analytics' }}')"
                            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-sb-mint border border-white/15 text-xs font-extrabold transition cursor-pointer">
                        <x-icon :name="$viewMode === 'analytics' ? 'heart' : 'bar-chart'" class="w-4 h-4" />
                        <span>{{ $viewMode === 'analytics' ? 'Ver Tela do Cliente' : 'Voltar aos Gráficos' }}</span>
                    </button>
                @endif

                <a href="{{ route('painel') }}" wire:navigate
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-sb-green hover:bg-sb-emerald text-white border border-sb-mint/30 text-xs font-extrabold transition shadow-sm">
                    <x-icon name="arrow-left" class="w-4 h-4" />
                    <span>Voltar ao Painel</span>
                </a>

                <div class="hidden md:flex flex-col text-right border-l border-white/15 pl-3">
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
    </header>

    <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 py-8 flex-1">

        {{-- ======================================================================== --}}
        {{-- VISÃO 1: PAINEL ANALÍTICO E GRÁFICOS (ADMINISTRADOR E COZINHEIRO)        --}}
        {{-- ======================================================================== --}}
        @if($viewMode === 'analytics' && ($user->isAdmin() || $user->isKitchen()))
            <div wire:key="analytics-favorites-reviews" class="space-y-8 screen-transition">

                <!-- Banner Executivo Admin / Cozinha -->
                <div class="bg-gradient-to-r {{ $user->isKitchen() ? 'from-orange-600 via-amber-600 to-sb-dark' : 'from-sb-green via-sb-bright to-sb-dark' }} rounded-3xl p-6 sm:p-8 text-white shadow-sb relative overflow-hidden">
                    <div class="absolute -right-10 -bottom-10 w-52 h-52 rounded-full border-[24px] border-white/10"></div>
                    <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                        <div>
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 text-sb-mint text-xs font-extrabold uppercase tracking-wider">
                                <x-icon name="bar-chart" class="w-3.5 h-3.5" />
                                {{ $user->isKitchen() ? 'Inteligência da Cozinha • Preferências & Qualidade' : 'Inteligência Administrativa • Preferências dos Clientes' }}
                            </span>
                            <h1 class="font-display text-2xl sm:text-3xl font-extrabold mt-2">
                                Resultados de Favoritos & Avaliações por Prato
                            </h1>
                            <p class="text-sm text-emerald-50/90 mt-1 max-w-3xl">
                                Acompanhe em gráfico a <strong>quantidade</strong> e a <strong>porcentagem (%)</strong> de cada prato favoritado e avaliado pelos clientes. Escolha abaixo qual filtro de <strong>data</strong>, <strong>ano</strong> ou <strong>hora</strong> deseja utilizar.
                            </p>
                        </div>

                        <div class="bg-white/10 backdrop-blur-sm border border-white/20 rounded-2xl px-4 py-3 text-xs shrink-0">
                            <span class="block text-[10px] font-extrabold uppercase tracking-wider text-emerald-200">Filtro em Uso</span>
                            <span class="font-bold text-white mt-0.5 block">{{ $activeFilterLabel }}</span>
                        </div>
                    </div>
                </div>

                <!-- PAINEL DE SELEÇÃO DE FILTROS: ESCOLHA QUAL FILTRO USAR (DATA, ANO, HORA OU COMBINADO) -->
                <div class="bg-white rounded-3xl p-6 border border-emerald-950/10 shadow-sb-sm space-y-5">
                    <div class="flex flex-wrap items-center justify-between gap-4">
                        <div>
                            <span class="text-xs font-extrabold uppercase tracking-wider text-sb-green flex items-center gap-1.5">
                                <x-icon name="filter" class="w-3.5 h-3.5" /> Filtro Personalizável pelo Usuário
                            </span>
                            <h2 class="font-display text-xl font-bold text-sb-dark mt-0.5">
                                Escolha qual filtro você deseja usar
                            </h2>
                        </div>

                        @if($filterType !== 'none')
                            <button type="button"
                                    wire:click="resetFilters"
                                    class="px-3.5 py-2 rounded-xl bg-red-50 hover:bg-red-100 text-red-700 text-xs font-extrabold flex items-center gap-1.5 transition cursor-pointer">
                                <x-icon name="x" class="w-3.5 h-3.5" />
                                Limpar Filtro (Ver Tudo)
                            </button>
                        @endif
                    </div>

                    <!-- Botões para o usuário escolher qual filtro vai usar -->
                    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-2.5">
                        @php
                            $filterModes = [
                                'none' => ['label' => 'Sem Filtro (Geral)', 'desc' => 'Todos os registros', 'icon' => 'sparkles'],
                                'date' => ['label' => 'Filtrar por Data', 'desc' => 'Dia específico', 'icon' => 'calendar'],
                                'year' => ['label' => 'Filtrar por Ano', 'desc' => 'Ano completo', 'icon' => 'calendar'],
                                'hour' => ['label' => 'Filtrar por Hora', 'desc' => 'Faixa horária (00h–23h)', 'icon' => 'clock'],
                                'custom' => ['label' => 'Combinar Filtros', 'desc' => 'Data, Ano e/ou Hora', 'icon' => 'filter'],
                            ];
                        @endphp

                        @foreach($filterModes as $modeKey => $modeMeta)
                            <button type="button"
                                    wire:click="selectFilterType('{{ $modeKey }}')"
                                    class="p-3.5 rounded-2xl border-2 text-left transition-all cursor-pointer {{ $filterType === $modeKey ? 'bg-sb-soft border-sb-green shadow-sm ring-2 ring-sb-green/15' : 'bg-slate-50/70 border-slate-200/80 hover:border-sb-green/50 hover:bg-white' }}">
                                <div class="flex items-center justify-between gap-2">
                                    <div class="w-8 h-8 rounded-xl flex items-center justify-center {{ $filterType === $modeKey ? 'bg-sb-green text-white' : 'bg-white text-slate-600 border border-slate-200' }}">
                                        <x-icon :name="$modeMeta['icon']" class="w-4 h-4" />
                                    </div>
                                    @if($filterType === $modeKey)
                                        <span class="px-2 py-0.5 rounded-full bg-sb-green text-white text-[10px] font-extrabold uppercase">Ativo</span>
                                    @endif
                                </div>
                                <p class="font-extrabold text-xs text-slate-900 mt-2.5">{{ $modeMeta['label'] }}</p>
                                <p class="text-[11px] text-slate-500 mt-0.5">{{ $modeMeta['desc'] }}</p>
                            </button>
                        @endforeach
                    </div>

                    <!-- Controles Dinâmicos de acordo com o Filtro Escolhido pelo Usuário -->
                    @if($filterType === 'date')
                        <div class="p-4 rounded-2xl bg-sb-soft/70 border border-sb-green/20 flex flex-wrap items-end gap-4 screen-transition">
                            <div class="min-w-[220px]">
                                <label class="block text-xs font-extrabold uppercase text-sb-dark mb-1.5">Selecione a Data</label>
                                <input type="date"
                                       wire:model.live="filterDate"
                                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white text-sm font-bold text-slate-800 focus:border-sb-green outline-none">
                            </div>
                            <div class="flex flex-wrap gap-2">
                                <button type="button"
                                        wire:click="$set('filterDate', '{{ now()->format('Y-m-d') }}')"
                                        class="px-3.5 py-2.5 rounded-xl bg-white hover:bg-sb-mint text-sb-dark border border-slate-200 text-xs font-extrabold transition cursor-pointer">
                                    Hoje ({{ now()->format('d/m') }})
                                </button>
                                <button type="button"
                                        wire:click="$set('filterDate', '{{ now()->subDay()->format('Y-m-d') }}')"
                                        class="px-3.5 py-2.5 rounded-xl bg-white hover:bg-sb-mint text-sb-dark border border-slate-200 text-xs font-extrabold transition cursor-pointer">
                                    Ontem ({{ now()->subDay()->format('d/m') }})
                                </button>
                            </div>
                        </div>
                    @elseif($filterType === 'year')
                        <div class="p-4 rounded-2xl bg-sb-soft/70 border border-sb-green/20 flex flex-wrap items-end gap-4 screen-transition">
                            <div class="min-w-[220px]">
                                <label class="block text-xs font-extrabold uppercase text-sb-dark mb-1.5">Selecione o Ano</label>
                                <select wire:model.live="filterYear"
                                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white text-sm font-bold text-slate-800 focus:border-sb-green outline-none">
                                    @foreach($availableYears as $yr)
                                        <option value="{{ $yr }}">Ano {{ $yr }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="flex flex-wrap gap-2">
                                @foreach($availableYears->take(3) as $yr)
                                    <button type="button"
                                            wire:click="$set('filterYear', {{ $yr }})"
                                            class="px-3.5 py-2.5 rounded-xl border text-xs font-extrabold transition cursor-pointer {{ (int) $filterYear === (int) $yr ? 'bg-sb-green text-white border-sb-green' : 'bg-white hover:bg-sb-mint text-sb-dark border-slate-200' }}">
                                        {{ $yr }}
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @elseif($filterType === 'hour')
                        <div class="p-4 rounded-2xl bg-sb-soft/70 border border-sb-green/20 flex flex-wrap items-end gap-4 screen-transition">
                            <div class="min-w-[250px]">
                                <label class="block text-xs font-extrabold uppercase text-sb-dark mb-1.5">Selecione a Hora do Dia</label>
                                <select wire:model.live="filterHour"
                                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white text-sm font-bold text-slate-800 focus:border-sb-green outline-none">
                                    @for($h = 0; $h <= 23; $h++)
                                        @php $padH = str_pad((string) $h, 2, '0', STR_PAD_LEFT); @endphp
                                        <option value="{{ $h }}">{{ $padH }}:00 às {{ $padH }}:59</option>
                                    @endfor
                                </select>
                            </div>
                            <div class="flex flex-wrap gap-2">
                                <button type="button"
                                        wire:click="$set('filterHour', {{ (int) now()->format('H') }})"
                                        class="px-3.5 py-2.5 rounded-xl bg-white hover:bg-sb-mint text-sb-dark border border-slate-200 text-xs font-extrabold transition cursor-pointer">
                                    Hora Atual ({{ now()->format('H') }}h)
                                </button>
                                @foreach([9, 12, 15, 19] as $presetH)
                                    <button type="button"
                                            wire:click="$set('filterHour', {{ $presetH }})"
                                            class="px-3 py-2.5 rounded-xl border text-xs font-extrabold transition cursor-pointer {{ (int) $filterHour === $presetH ? 'bg-sb-green text-white border-sb-green' : 'bg-white hover:bg-sb-mint text-sb-dark border-slate-200' }}">
                                        {{ str_pad((string) $presetH, 2, '0', STR_PAD_LEFT) }}h
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @elseif($filterType === 'custom')
                        <div class="p-5 rounded-2xl bg-sb-soft/70 border border-sb-green/20 space-y-4 screen-transition">
                            <p class="text-xs font-bold text-sb-dark">
                                Marque exatamente quais filtros deseja aplicar em conjunto:
                            </p>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <!-- Checkbox + Campo Data -->
                                <div class="p-3.5 rounded-2xl bg-white border {{ $useDateFilter ? 'border-sb-green ring-2 ring-sb-green/10' : 'border-slate-200 opacity-75' }}">
                                    <label class="flex items-center gap-2 text-xs font-extrabold text-slate-800 cursor-pointer mb-2">
                                        <input type="checkbox" wire:model.live="useDateFilter" class="rounded text-sb-green focus:ring-sb-green w-4 h-4">
                                        <span>Usar Filtro de Data</span>
                                    </label>
                                    <input type="date"
                                           wire:model.live="filterDate"
                                           @disabled(!$useDateFilter)
                                           class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold disabled:bg-slate-100">
                                </div>

                                <!-- Checkbox + Campo Ano -->
                                <div class="p-3.5 rounded-2xl bg-white border {{ $useYearFilter ? 'border-sb-green ring-2 ring-sb-green/10' : 'border-slate-200 opacity-75' }}">
                                    <label class="flex items-center gap-2 text-xs font-extrabold text-slate-800 cursor-pointer mb-2">
                                        <input type="checkbox" wire:model.live="useYearFilter" class="rounded text-sb-green focus:ring-sb-green w-4 h-4">
                                        <span>Usar Filtro de Ano</span>
                                    </label>
                                    <select wire:model.live="filterYear"
                                            @disabled(!$useYearFilter)
                                            class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold bg-white disabled:bg-slate-100">
                                        @foreach($availableYears as $yr)
                                            <option value="{{ $yr }}">Ano {{ $yr }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Checkbox + Campo Hora -->
                                <div class="p-3.5 rounded-2xl bg-white border {{ $useHourFilter ? 'border-sb-green ring-2 ring-sb-green/10' : 'border-slate-200 opacity-75' }}">
                                    <label class="flex items-center gap-2 text-xs font-extrabold text-slate-800 cursor-pointer mb-2">
                                        <input type="checkbox" wire:model.live="useHourFilter" class="rounded text-sb-green focus:ring-sb-green w-4 h-4">
                                        <span>Usar Filtro de Hora</span>
                                    </label>
                                    <select wire:model.live="filterHour"
                                            @disabled(!$useHourFilter)
                                            class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold bg-white disabled:bg-slate-100">
                                        @for($h = 0; $h <= 23; $h++)
                                            @php $padH = str_pad((string) $h, 2, '0', STR_PAD_LEFT); @endphp
                                            <option value="{{ $h }}">{{ $padH }}:00 às {{ $padH }}:59</option>
                                        @endfor
                                    </select>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- KPIs DO PERÍODO FILTRADO -->
                @php
                    $topDish = $dishStats->firstWhere('metric_qty', '>', 0);
                @endphp
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                    <div class="bg-white rounded-2xl p-5 border border-emerald-950/10 shadow-sb-sm">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-extrabold uppercase tracking-wider text-slate-400">Total de Favoritos</span>
                            <div class="w-10 h-10 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center">
                                <x-icon name="heart" class="w-5 h-5" />
                            </div>
                        </div>
                        <p class="font-display text-3xl font-extrabold text-sb-dark mt-3">{{ $totalFavorites }}</p>
                        <p class="text-xs text-slate-500 mt-1">Comidas favoritadas no filtro atual</p>
                    </div>

                    <div class="bg-white rounded-2xl p-5 border border-emerald-950/10 shadow-sb-sm">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-extrabold uppercase tracking-wider text-slate-400">Total de Avaliações</span>
                            <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center">
                                <x-icon name="star" class="w-5 h-5" />
                            </div>
                        </div>
                        <p class="font-display text-3xl font-extrabold text-sb-dark mt-3">{{ $totalReviews }}</p>
                        <p class="text-xs text-slate-500 mt-1">Notas e feedbacks registrados</p>
                    </div>

                    <div class="bg-white rounded-2xl p-5 border border-emerald-950/10 shadow-sb-sm">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-extrabold uppercase tracking-wider text-slate-400">Nota Média Geral</span>
                            <div class="w-10 h-10 rounded-xl bg-sb-mint/70 text-sb-green flex items-center justify-center">
                                <x-icon name="sparkles" class="w-5 h-5" />
                            </div>
                        </div>
                        <p class="font-display text-3xl font-extrabold text-sb-dark mt-3">
                            {{ number_format($overallAvgRating, 1, ',', '.') }} <span class="text-base text-amber-500">★ / 5,0</span>
                        </p>
                        <p class="text-xs text-slate-500 mt-1">Satisfação média dos clientes</p>
                    </div>

                    <div class="bg-white rounded-2xl p-5 border border-emerald-950/10 shadow-sb-sm">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-extrabold uppercase tracking-wider text-slate-400">Prato Líder no Filtro</span>
                            <div class="w-10 h-10 rounded-xl bg-sb-green text-white flex items-center justify-center">
                                <x-icon name="crown" class="w-5 h-5" />
                            </div>
                        </div>
                        @if($topDish)
                            <p class="font-display text-base font-extrabold text-sb-dark mt-3 line-clamp-1" title="{{ $topDish['name'] }}">
                                {{ $topDish['name'] }}
                            </p>
                            <p class="text-xs text-sb-green font-extrabold mt-1">
                                {{ $topDish['metric_qty'] }} reg. ({{ number_format($topDish['metric_pct'], 1, ',', '.') }}% do total)
                            </p>
                        @else
                            <p class="font-display text-lg font-extrabold text-slate-400 mt-3">Sem registros</p>
                            <p class="text-xs text-slate-400 mt-1">Ajuste o filtro selecionado</p>
                        @endif
                    </div>
                </div>

                <!-- GRÁFICO PRINCIPAL: PORCENTAGEM (%) E QUANTIDADE DE CADA PRATO -->
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-emerald-950/10 shadow-sb-sm space-y-6">
                    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-5 border-b border-slate-100">
                        <div>
                            <span class="text-xs font-extrabold uppercase tracking-wider text-sb-green">Análise Visual por Prato</span>
                            <h2 class="font-display text-2xl font-bold text-sb-dark mt-0.5">
                                Gráfico de Quantidade & Porcentagem (%) de Cada Prato
                            </h2>
                            <p class="text-xs text-slate-500 mt-1">
                                Participação proporcional de cada item sobre o total filtrado ({{ $metricTotal }} registro(s)).
                            </p>
                        </div>

                        <!-- Controles de Métrica e Estilo de Gráfico -->
                        <div class="flex flex-wrap items-center gap-3">
                            <div class="bg-slate-100 p-1 rounded-2xl flex flex-wrap gap-1">
                                <button type="button"
                                        wire:click="$set('chartMetric', 'favorites')"
                                        class="px-3.5 py-2 rounded-xl text-xs font-extrabold transition cursor-pointer {{ $chartMetric === 'favorites' ? 'bg-sb-green text-white shadow' : 'text-slate-600 hover:text-slate-900' }}">
                                    Favoritos ({{ $totalFavorites }})
                                </button>
                                <button type="button"
                                        wire:click="$set('chartMetric', 'reviews')"
                                        class="px-3.5 py-2 rounded-xl text-xs font-extrabold transition cursor-pointer {{ $chartMetric === 'reviews' ? 'bg-sb-green text-white shadow' : 'text-slate-600 hover:text-slate-900' }}">
                                    Avaliações ({{ $totalReviews }})
                                </button>
                                <button type="button"
                                        wire:click="$set('chartMetric', 'combined')"
                                        class="px-3.5 py-2 rounded-xl text-xs font-extrabold transition cursor-pointer {{ $chartMetric === 'combined' ? 'bg-sb-green text-white shadow' : 'text-slate-600 hover:text-slate-900' }}">
                                    Geral ({{ $totalCombined }})
                                </button>
                            </div>

                            <div class="bg-slate-100 p-1 rounded-2xl flex gap-1">
                                <button type="button"
                                        wire:click="$set('chartStyle', 'bars')"
                                        class="px-3 py-2 rounded-xl text-xs font-extrabold transition cursor-pointer {{ $chartStyle === 'bars' ? 'bg-sb-dark text-white shadow' : 'text-slate-600 hover:text-slate-900' }}">
                                    Barras
                                </button>
                                <button type="button"
                                        wire:click="$set('chartStyle', 'columns')"
                                        class="px-3 py-2 rounded-xl text-xs font-extrabold transition cursor-pointer {{ $chartStyle === 'columns' ? 'bg-sb-dark text-white shadow' : 'text-slate-600 hover:text-slate-900' }}">
                                    Colunas
                                </button>
                                <button type="button"
                                        wire:click="$set('chartStyle', 'donut')"
                                        class="px-3 py-2 rounded-xl text-xs font-extrabold transition cursor-pointer {{ $chartStyle === 'donut' ? 'bg-sb-dark text-white shadow' : 'text-slate-600 hover:text-slate-900' }}">
                                    Pizza / Rosca
                                </button>
                            </div>
                        </div>
                    </div>

                    @if($metricTotal === 0)
                        <div class="py-12 text-center bg-slate-50/70 rounded-3xl border border-dashed border-slate-200">
                            <x-icon name="bar-chart" class="w-12 h-12 text-slate-300 mx-auto" />
                            <h3 class="font-display text-lg font-bold text-slate-700 mt-3">
                                Nenhum registro encontrado para este filtro
                            </h3>
                            <p class="text-xs text-slate-500 mt-1 max-w-md mx-auto">
                                Filtro selecionado: <strong>{{ $activeFilterLabel }}</strong>. Experimente selecionar outra data, ano ou hora, ou clique em "Sem Filtro (Geral)".
                            </p>
                            @if($filterType !== 'none')
                                <button type="button"
                                        wire:click="resetFilters"
                                        class="mt-4 px-5 py-2.5 rounded-xl bg-sb-green text-white text-xs font-extrabold shadow cursor-pointer">
                                    Ver Todos os Períodos
                                </button>
                            @endif
                        </div>
                    @else
                        {{-- ESTILO 1: GRÁFICO DE BARRAS HORIZONTAIS COM % E QUANTIDADE --}}
                        @if($chartStyle === 'bars')
                            <div class="space-y-4">
                                @foreach($dishStats as $stat)
                                    <div class="p-4 rounded-2xl bg-slate-50/80 border border-slate-200/70 hover:border-sb-green/40 transition">
                                        <div class="flex flex-wrap items-center justify-between gap-3 mb-2">
                                            <div class="flex items-center gap-3 min-w-0">
                                                <span class="w-3.5 h-3.5 rounded-full shrink-0" style="background-color: {{ $stat['color'] }}"></span>
                                                <div class="min-w-0">
                                                    <p class="font-bold text-sm text-slate-900 truncate">{{ $stat['name'] }}</p>
                                                    <p class="text-[11px] text-slate-500">
                                                        {{ $stat['category'] }}
                                                        @if($stat['reviews_qty'] > 0)
                                                            • <span class="text-amber-600 font-bold">★ {{ number_format($stat['avg_rating'], 1, ',', '.') }}</span>
                                                        @endif
                                                    </p>
                                                </div>
                                            </div>

                                            <div class="flex items-center gap-2 shrink-0">
                                                <span class="px-3 py-1 rounded-xl bg-white border border-slate-200 text-xs font-extrabold text-slate-800">
                                                    Qtd: {{ $stat['metric_qty'] }}
                                                    {{ $chartMetric === 'favorites' ? 'favorito(s)' : ($chartMetric === 'reviews' ? 'avaliação(ões)' : 'interação(ões)') }}
                                                </span>
                                                <span class="px-3 py-1 rounded-xl text-xs font-extrabold text-white min-w-[72px] text-center shadow-sm"
                                                      style="background-color: {{ $stat['color'] }}">
                                                    {{ number_format($stat['metric_pct'], 1, ',', '.') }}%
                                                </span>
                                            </div>
                                        </div>

                                        <div class="w-full h-4 rounded-full bg-slate-200/80 overflow-hidden">
                                            <div class="h-full rounded-full transition-all duration-500"
                                                 style="width: {{ max($stat['metric_qty'] > 0 ? 2 : 0, $stat['metric_pct']) }}%; background-color: {{ $stat['color'] }}">
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                        {{-- ESTILO 2: GRÁFICO DE COLUNAS VERTICAIS COM % E QUANTIDADE --}}
                        @elseif($chartStyle === 'columns')
                            @php
                                $maxPct = max(1, (float) $dishStats->max('metric_pct'));
                            @endphp
                            <div class="pt-4 overflow-x-auto">
                                <div class="min-w-[680px] h-72 flex items-end justify-around gap-4 px-4 pt-8 pb-2 bg-slate-50/70 rounded-2xl border border-slate-200/80">
                                    @foreach($dishStats as $stat)
                                        @php
                                            $barHeightPct = $stat['metric_qty'] > 0 ? max(8, round(($stat['metric_pct'] / $maxPct) * 100)) : 2;
                                        @endphp
                                        <div class="flex-1 flex flex-col items-center h-full justify-end group">
                                            <div class="text-center mb-2">
                                                <span class="block text-xs font-extrabold text-sb-dark">
                                                    {{ number_format($stat['metric_pct'], 1, ',', '.') }}%
                                                </span>
                                                <span class="block text-[11px] font-bold text-slate-500">
                                                    ({{ $stat['metric_qty'] }})
                                                </span>
                                            </div>
                                            <div class="w-full max-w-[56px] rounded-t-2xl transition-all duration-500 shadow-sm group-hover:opacity-90"
                                                 style="height: {{ $barHeightPct }}%; background-color: {{ $stat['color'] }}">
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                <div class="min-w-[680px] grid gap-4 px-4 mt-3" style="grid-template-columns: repeat({{ max(1, $dishStats->count()) }}, minmax(0, 1fr));">
                                    @foreach($dishStats as $stat)
                                        <div class="text-center">
                                            <p class="text-[11px] font-bold text-slate-800 line-clamp-2 leading-tight" title="{{ $stat['name'] }}">
                                                {{ $stat['name'] }}
                                            </p>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                        {{-- ESTILO 3: GRÁFICO DE PIZZA / ROSCA SVG INTERATIVO COM % E QUANTIDADE --}}
                        @else
                            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                                <div class="lg:col-span-5 flex justify-center">
                                    <div class="relative w-64 h-64">
                                        <svg viewBox="0 0 42 42" class="w-full h-full -rotate-90 drop-shadow-sm">
                                            <circle cx="21" cy="21" r="15.91549430918954" fill="transparent" stroke="#E2E8F0" stroke-width="6"></circle>
                                            @foreach($donutSegments as $seg)
                                                <circle cx="21" cy="21" r="15.91549430918954"
                                                        fill="transparent"
                                                        stroke="{{ $seg['color'] }}"
                                                        stroke-width="6.2"
                                                        stroke-dasharray="{{ $seg['dash'] }}"
                                                        stroke-dashoffset="{{ $seg['offset'] }}">
                                                    <title>{{ $seg['name'] }}: {{ $seg['qty'] }} ({{ number_format($seg['pct'], 1, ',', '.') }}%)</title>
                                                </circle>
                                            @endforeach
                                        </svg>
                                        <div class="absolute inset-0 flex flex-col items-center justify-center text-center pointer-events-none px-6">
                                            <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Total Filtrado</span>
                                            <span class="font-display text-3xl font-extrabold text-sb-dark">{{ $metricTotal }}</span>
                                            <span class="text-[11px] font-bold text-sb-green">100% dos pratos</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    @foreach($dishStats as $stat)
                                        <div class="p-3.5 rounded-2xl border border-slate-200 bg-slate-50/70 flex items-center justify-between gap-3">
                                            <div class="flex items-center gap-2.5 min-w-0">
                                                <span class="w-3.5 h-3.5 rounded-full shrink-0" style="background-color: {{ $stat['color'] }}"></span>
                                                <div class="min-w-0">
                                                    <p class="font-bold text-xs text-slate-900 truncate" title="{{ $stat['name'] }}">{{ $stat['name'] }}</p>
                                                    <p class="text-[11px] text-slate-500">Quantidade: <strong>{{ $stat['metric_qty'] }}</strong></p>
                                                </div>
                                            </div>
                                            <span class="px-2.5 py-1 rounded-lg text-xs font-extrabold text-white shrink-0"
                                                  style="background-color: {{ $stat['color'] }}">
                                                {{ number_format($stat['metric_pct'], 1, ',', '.') }}%
                                            </span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    @endif
                </div>

                <!-- DISTRIBUIÇÃO DE ESTRELAS + TABELA COMPARATIVA COMPLETA POR PRATO -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                    <!-- Distribuição de Notas (1 a 5 Estrelas) -->
                    <div class="lg:col-span-4 bg-white rounded-3xl p-6 border border-emerald-950/10 shadow-sb-sm space-y-4">
                        <div>
                            <span class="text-xs font-extrabold uppercase tracking-wider text-amber-600">Qualidade Percebida</span>
                            <h3 class="font-display text-xl font-bold text-sb-dark mt-0.5">Distribuição de Estrelas</h3>
                        </div>

                        <div class="space-y-3">
                            @foreach($starBreakdown as $row)
                                <div class="space-y-1">
                                    <div class="flex items-center justify-between text-xs font-bold">
                                        <span class="text-amber-600 flex items-center gap-1">
                                            {{ $row['star'] }} ★
                                            <span class="text-slate-500 font-medium">({{ $row['qty'] }} av.)</span>
                                        </span>
                                        <span class="text-slate-800 font-extrabold">{{ number_format($row['pct'], 1, ',', '.') }}%</span>
                                    </div>
                                    <div class="w-full h-2.5 rounded-full bg-slate-100 overflow-hidden">
                                        <div class="h-full rounded-full bg-amber-400 transition-all duration-500"
                                             style="width: {{ $row['pct'] }}%"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Tabela Detalhada de Todos os Pratos (Favoritos Qtd/% + Avaliações Qtd/% + Nota Média) -->
                    <div class="lg:col-span-8 bg-white rounded-3xl p-6 border border-emerald-950/10 shadow-sb-sm overflow-hidden">
                        <div class="mb-4">
                            <span class="text-xs font-extrabold uppercase tracking-wider text-sb-green">Visão Consolidada</span>
                            <h3 class="font-display text-xl font-bold text-sb-dark mt-0.5">
                                Quantidade e Porcentagem Detalhada por Prato
                            </h3>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse text-xs">
                                <thead>
                                    <tr class="border-b border-slate-200 text-slate-400 uppercase text-[10px] font-extrabold tracking-wider">
                                        <th class="py-3 pr-3">Prato</th>
                                        <th class="py-3 px-3 text-center">Favoritos (Qtd / %)</th>
                                        <th class="py-3 px-3 text-center">Avaliações (Qtd / %)</th>
                                        <th class="py-3 pl-3 text-right">Média ★</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @foreach($dishStats as $stat)
                                        <tr class="hover:bg-sb-soft/40 transition">
                                            <td class="py-3 pr-3">
                                                <p class="font-bold text-slate-900">{{ $stat['name'] }}</p>
                                                <p class="text-[11px] text-slate-500">{{ $stat['category'] }}</p>
                                            </td>
                                            <td class="py-3 px-3 text-center">
                                                <span class="font-extrabold text-rose-600">{{ $stat['favorites_qty'] }}</span>
                                                <span class="text-slate-500">({{ number_format($stat['favorites_pct'], 1, ',', '.') }}%)</span>
                                            </td>
                                            <td class="py-3 px-3 text-center">
                                                <span class="font-extrabold text-sb-green">{{ $stat['reviews_qty'] }}</span>
                                                <span class="text-slate-500">({{ number_format($stat['reviews_pct'], 1, ',', '.') }}%)</span>
                                            </td>
                                            <td class="py-3 pl-3 text-right font-extrabold text-amber-600">
                                                {{ $stat['reviews_qty'] > 0 ? number_format($stat['avg_rating'], 1, ',', '.') . ' ★' : '—' }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- ÚLTIMOS COMENTÁRIOS E AVALIAÇÕES DOS CLIENTES NO PERÍODO FILTRADO -->
                <div class="bg-white rounded-3xl p-6 border border-emerald-950/10 shadow-sb-sm">
                    <div class="mb-5">
                        <span class="text-xs font-extrabold uppercase tracking-wider text-sb-green">Feedbacks dos Clientes</span>
                        <h3 class="font-display text-xl font-bold text-sb-dark mt-0.5">
                            Avaliações Registradas no Filtro ({{ $filteredReviews->count() }})
                        </h3>
                    </div>

                    @if($filteredReviews->isEmpty())
                        <p class="text-xs text-slate-400 italic py-4">Nenhuma avaliação registrada para o filtro selecionado.</p>
                    @else
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach($filteredReviews->take(12) as $rev)
                                <div class="p-4 rounded-2xl bg-sb-cream/60 border border-emerald-950/10 flex flex-col justify-between gap-3">
                                    <div>
                                        <div class="flex items-center justify-between gap-2">
                                            <span class="text-amber-500 font-extrabold text-sm">
                                                {{ str_repeat('★', $rev->rating) }}<span class="text-slate-300">{{ str_repeat('★', 5 - $rev->rating) }}</span>
                                            </span>
                                            <span class="text-[11px] font-semibold text-slate-400">
                                                {{ $rev->created_at->format('d/m/Y H:i') }}
                                            </span>
                                        </div>
                                        <p class="font-bold text-sm text-sb-dark mt-2">{{ $rev->dish->name ?? 'Prato' }}</p>
                                        @if($rev->comment)
                                            <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">“{{ $rev->comment }}”</p>
                                        @else
                                            <p class="text-xs text-slate-400 italic mt-1">Avaliação sem comentário escrito.</p>
                                        @endif
                                    </div>
                                    <div class="pt-2 border-t border-slate-200/70 text-[11px] text-slate-500 font-bold">
                                        Cliente: {{ $rev->user->name ?? 'Cliente' }}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

        {{-- ======================================================================== --}}
        {{-- VISÃO 2: PORTAL DO CLIENTE (COMIDAS FAVORITAS & AVALIAÇÃO DE PRATOS)     --}}
        {{-- ======================================================================== --}}
        @else
            <div wire:key="client-favorites-reviews" class="space-y-8 screen-transition">

                <!-- Banner do Cliente -->
                <div class="bg-gradient-to-br from-sb-green via-sb-bright to-sb-dark rounded-3xl p-6 sm:p-8 text-white shadow-sb relative overflow-hidden">
                    <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
                        <div>
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 text-sb-mint text-xs font-extrabold uppercase tracking-wider">
                                <x-icon name="heart" class="w-3.5 h-3.5" /> Espaço Gastronômico do Cliente
                            </span>
                            <h1 class="font-display text-2xl sm:text-3xl font-extrabold mt-2">
                                Suas Comidas Favoritas & Avaliações
                            </h1>
                            <p class="text-sm text-emerald-100/90 mt-1 max-w-2xl">
                                Salve seus pratos e cafés preferidos na sua lista de favoritos e avalie de 1 a 5 estrelas para ajudar nossa cozinha a preparar experiências cada vez melhores!
                            </p>
                        </div>

                        <div class="flex gap-3 shrink-0">
                            <div class="bg-white/15 rounded-2xl px-4 py-3 text-center border border-white/15">
                                <span class="font-display text-2xl font-extrabold block">{{ $myFavoritesCount }}</span>
                                <span class="text-[11px] text-emerald-100 font-bold">Meus Favoritos</span>
                            </div>
                            <div class="bg-white/15 rounded-2xl px-4 py-3 text-center border border-white/15">
                                <span class="font-display text-2xl font-extrabold block">{{ $myReviews->count() }}</span>
                                <span class="text-[11px] text-emerald-100 font-bold">Minhas Avaliações</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Abas do Cliente -->
                <div class="bg-white rounded-3xl p-2 border border-emerald-950/10 shadow-sb-sm flex flex-wrap items-center justify-between gap-2">
                    <div class="flex flex-wrap items-center gap-2">
                        <button type="button"
                                wire:click="$set('clientSection', 'all')"
                                class="px-5 py-3 rounded-2xl text-xs font-extrabold flex items-center gap-2 transition cursor-pointer {{ $clientSection === 'all' ? 'bg-sb-green text-white shadow-md' : 'text-slate-600 hover:bg-sb-soft' }}">
                            <x-icon name="coffee" class="w-4 h-4" />
                            <span>Todos os Pratos para Favoritar & Avaliar</span>
                        </button>

                        <button type="button"
                                wire:click="$set('clientSection', 'favorites')"
                                class="px-5 py-3 rounded-2xl text-xs font-extrabold flex items-center gap-2 transition cursor-pointer {{ $clientSection === 'favorites' ? 'bg-rose-600 text-white shadow-md' : 'text-slate-600 hover:bg-rose-50' }}">
                            <x-icon name="heart" class="w-4 h-4" />
                            <span>Minhas Comidas Favoritas ({{ $myFavoritesCount }})</span>
                        </button>

                        <button type="button"
                                wire:click="$set('clientSection', 'my_reviews')"
                                class="px-5 py-3 rounded-2xl text-xs font-extrabold flex items-center gap-2 transition cursor-pointer {{ $clientSection === 'my_reviews' ? 'bg-amber-500 text-slate-950 shadow-md' : 'text-slate-600 hover:bg-amber-50' }}">
                            <x-icon name="star" class="w-4 h-4" />
                            <span>Minhas Avaliações ({{ $myReviews->count() }})</span>
                        </button>
                    </div>
                </div>

                @if($clientSection === 'my_reviews')
                    <!-- Histórico de Avaliações do Cliente -->
                    <div class="space-y-4 screen-transition">
                        @if($myReviews->isEmpty())
                            <div class="bg-white rounded-3xl p-12 text-center border border-emerald-950/10">
                                <x-icon name="star" class="w-12 h-12 text-slate-300 mx-auto" />
                                <h3 class="font-display text-xl font-bold text-slate-800 mt-3">Você ainda não avaliou nenhum prato</h3>
                                <p class="text-xs text-slate-500 mt-1">Escolha um prato na aba principal e clique em "Avaliar Prato" para registrar sua nota.</p>
                                <button type="button"
                                        wire:click="$set('clientSection', 'all')"
                                        class="mt-4 px-5 py-2.5 rounded-xl bg-sb-green text-white text-xs font-extrabold cursor-pointer">
                                    Escolher Prato para Avaliar
                                </button>
                            </div>
                        @else
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                @foreach($myReviews as $rev)
                                    <div class="bg-white rounded-3xl p-6 border border-emerald-950/10 shadow-sb-sm flex flex-col justify-between gap-4">
                                        <div>
                                            <div class="flex items-start justify-between gap-3">
                                                <div>
                                                    <span class="text-[10px] font-extrabold uppercase tracking-wider text-sb-green">
                                                        {{ $rev->dish->category->name ?? 'Cardápio' }}
                                                    </span>
                                                    <h3 class="font-display text-lg font-bold text-slate-900">{{ $rev->dish->name ?? 'Prato' }}</h3>
                                                </div>
                                                <span class="px-3 py-1 rounded-full bg-amber-100 text-amber-800 font-extrabold text-xs">
                                                    {{ $rev->rating }} ★
                                                </span>
                                            </div>

                                            <div class="text-amber-500 text-base mt-2">
                                                {{ str_repeat('★', $rev->rating) }}<span class="text-slate-200">{{ str_repeat('★', 5 - $rev->rating) }}</span>
                                            </div>

                                            @if($rev->comment)
                                                <p class="text-xs text-slate-600 mt-2 bg-slate-50 p-3 rounded-2xl border border-slate-100 leading-relaxed">
                                                    “{{ $rev->comment }}”
                                                </p>
                                            @endif
                                        </div>

                                        <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                                            <span class="text-slate-400 font-medium">
                                                Enviada em {{ $rev->created_at->format('d/m/Y \à\s H:i') }}
                                            </span>
                                            <div class="flex items-center gap-2">
                                                <button type="button"
                                                        wire:click="editMyReview({{ $rev->id }})"
                                                        class="px-3 py-1.5 rounded-xl bg-sb-soft hover:bg-sb-mint text-sb-dark font-extrabold flex items-center gap-1 cursor-pointer">
                                                    <x-icon name="edit" class="w-3.5 h-3.5" /> Editar
                                                </button>
                                                <button type="button"
                                                        wire:click="deleteMyReview({{ $rev->id }})"
                                                        class="px-3 py-1.5 rounded-xl bg-red-50 hover:bg-red-100 text-red-600 font-extrabold flex items-center gap-1 cursor-pointer">
                                                    <x-icon name="trash" class="w-3.5 h-3.5" /> Excluir
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @else
                    <!-- Busca e Filtro por Categoria -->
                    <div class="bg-white rounded-3xl p-4 border border-emerald-950/10 shadow-sm space-y-4">
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-slate-400">
                                <x-icon name="search" class="w-4 h-4" />
                            </span>
                            <input type="text"
                                   wire:model.live.debounce.250ms="searchDish"
                                   placeholder="Buscar comida ou bebida para favoritar ou avaliar..."
                                   class="w-full pl-11 pr-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/70 focus:bg-white focus:border-sb-green text-sm outline-none">
                        </div>

                        <div class="flex items-center gap-2 overflow-x-auto pb-1">
                            <button type="button"
                                    wire:click="$set('selectedCategoryId', null)"
                                    class="px-4 py-2 rounded-xl text-xs font-extrabold whitespace-nowrap transition cursor-pointer {{ is_null($selectedCategoryId) ? 'bg-sb-green text-white shadow' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                                Todas as Categorias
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

                    @if($clientDishes->isEmpty())
                        <div class="bg-white rounded-3xl p-12 text-center border border-emerald-950/10">
                            <x-icon name="heart" class="w-12 h-12 text-slate-300 mx-auto" />
                            <h3 class="font-display text-xl font-bold text-slate-800 mt-3">
                                {{ $clientSection === 'favorites' ? 'Sua lista de comidas favoritas está vazia' : 'Nenhum prato encontrado' }}
                            </h3>
                            <p class="text-xs text-slate-500 mt-1">
                                {{ $clientSection === 'favorites' ? 'Clique no botão de coração em qualquer prato do cardápio para salvá-lo aqui!' : 'Tente limpar sua busca ou escolher outra categoria.' }}
                            </p>
                            @if($clientSection === 'favorites')
                                <button type="button"
                                        wire:click="$set('clientSection', 'all')"
                                        class="mt-4 px-5 py-2.5 rounded-xl bg-sb-green text-white text-xs font-extrabold cursor-pointer">
                                    Explorar Cardápio Completo
                                </button>
                            @endif
                        </div>
                    @else
                        <!-- Grid de Pratos para Favoritar e Avaliar -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach($clientDishes as $dish)
                                @php
                                    $isFav = in_array($dish->id, $myFavoriteDishIds, true);
                                    $avgRating = $dish->reviews_avg_rating ? round((float) $dish->reviews_avg_rating, 1) : null;
                                @endphp
                                <div class="bg-white rounded-3xl overflow-hidden border-2 transition flex flex-col justify-between group {{ $isFav ? 'border-rose-300 shadow-md' : 'border-emerald-950/10 shadow-sm hover:shadow-md' }}">
                                    <div>
                                        <div class="h-48 bg-sb-soft relative overflow-hidden">
                                            @if($dish->image_url)
                                                <img src="{{ $dish->image_url }}" alt="{{ $dish->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                                            @endif
                                            <span class="absolute top-3 left-3 bg-sb-dark/90 backdrop-blur-sm text-white text-[10px] font-bold px-2.5 py-1 rounded-full">
                                                {{ $dish->category->name ?? 'Menu' }}
                                            </span>

                                            <!-- Botão Flutuante de Favorito -->
                                            <button type="button"
                                                    wire:click="toggleFavorite({{ $dish->id }})"
                                                    title="{{ $isFav ? 'Remover dos Favoritos' : 'Adicionar às Comidas Favoritas' }}"
                                                    class="absolute top-3 right-3 w-10 h-10 rounded-full flex items-center justify-center shadow-md transition transform active:scale-90 cursor-pointer {{ $isFav ? 'bg-rose-600 text-white' : 'bg-white/95 text-slate-600 hover:text-rose-600' }}">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                     fill="{{ $isFav ? 'currentColor' : 'none' }}"
                                                     stroke="currentColor" stroke-width="2" class="w-5 h-5">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/>
                                                </svg>
                                            </button>
                                        </div>

                                        <div class="p-5">
                                            <div class="flex items-center justify-between gap-2">
                                                <span class="text-xs font-extrabold text-sb-green">
                                                    R$ {{ number_format($dish->price, 2, ',', '.') }}
                                                </span>
                                                <div class="flex items-center gap-2 text-xs">
                                                    <span class="inline-flex items-center gap-1 font-extrabold text-amber-600">
                                                        ★ {{ $avgRating ? number_format($avgRating, 1, ',', '.') : 'Novo' }}
                                                        <span class="text-slate-400 font-medium">({{ $dish->reviews_count }})</span>
                                                    </span>
                                                    <span class="text-rose-600 font-bold flex items-center gap-0.5">
                                                        ♥ {{ $dish->favorites_count }}
                                                    </span>
                                                </div>
                                            </div>

                                            <h3 class="font-display text-lg font-bold text-slate-900 mt-1.5">{{ $dish->name }}</h3>
                                            <p class="text-xs text-slate-500 mt-1.5 leading-relaxed line-clamp-2">{{ $dish->description }}</p>
                                        </div>
                                    </div>

                                    <div class="px-5 pb-5 pt-2 grid grid-cols-2 gap-2.5">
                                        <button type="button"
                                                wire:click="toggleFavorite({{ $dish->id }})"
                                                class="py-2.5 px-3 rounded-xl font-extrabold text-xs border transition flex items-center justify-center gap-1.5 cursor-pointer {{ $isFav ? 'bg-rose-50 border-rose-300 text-rose-700 hover:bg-rose-100' : 'bg-slate-50 border-slate-200 text-slate-700 hover:border-rose-300 hover:text-rose-600' }}">
                                            <span>{{ $isFav ? '♥ Favoritado' : '♡ Favoritar' }}</span>
                                        </button>

                                        <button type="button"
                                                wire:click="openReviewModal({{ $dish->id }})"
                                                class="py-2.5 px-3 rounded-xl bg-sb-green hover:bg-sb-dark text-white font-extrabold text-xs shadow-sm transition flex items-center justify-center gap-1.5 cursor-pointer">
                                            <x-icon name="star" class="w-3.5 h-3.5" />
                                            <span>Avaliar Prato</span>
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                @endif
            </div>
        @endif
    </div>

    <!-- MODAL DE AVALIAÇÃO DE PRATO (1 A 5 ESTRELAS + COMENTÁRIO) -->
    @if($reviewingDish)
        <div class="fixed inset-0 z-50 bg-sb-deep/80 backdrop-blur-sm flex items-center justify-center p-4 screen-transition">
            <div class="bg-white rounded-3xl max-w-lg w-full overflow-hidden shadow-2xl border-2 border-sb-mint">
                <div class="bg-gradient-to-r from-sb-green to-sb-dark p-6 text-white flex items-center justify-between">
                    <div>
                        <span class="text-[10px] font-extrabold uppercase tracking-widest text-sb-mint">
                            {{ $editingReviewId ? 'Editar Minha Avaliação' : 'Avaliar Experiência Gastronômica' }}
                        </span>
                        <h3 class="font-display text-xl font-extrabold mt-0.5">{{ $reviewingDish->name }}</h3>
                    </div>
                    <button type="button" wire:click="closeReviewModal" class="p-2 rounded-xl bg-white/10 hover:bg-white/20 text-white cursor-pointer">
                        <x-icon name="x" class="w-5 h-5" />
                    </button>
                </div>

                <form wire:submit="saveReview" class="p-6 space-y-5">
                    <div class="text-center">
                        <label class="block text-xs font-extrabold uppercase tracking-wider text-slate-500 mb-2">
                            Escolha sua Nota de 1 a 5 Estrelas
                        </label>
                        <div class="flex items-center justify-center gap-2">
                            @for($s = 1; $s <= 5; $s++)
                                <button type="button"
                                        wire:click="setStarRating({{ $s }})"
                                        class="w-12 h-12 rounded-2xl border-2 text-2xl flex items-center justify-center transition transform hover:scale-105 cursor-pointer {{ $rating >= $s ? 'bg-amber-50 border-amber-400 text-amber-500 shadow-sm' : 'bg-slate-50 border-slate-200 text-slate-300' }}">
                                    ★
                                </button>
                            @endfor
                        </div>
                        <p class="text-xs font-extrabold text-sb-green mt-2">
                            {{ match($rating) {
                                1 => '1 Estrela • Precisa melhorar bastante',
                                2 => '2 Estrelas • Regular',
                                3 => '3 Estrelas • Bom',
                                4 => '4 Estrelas • Muito saboroso!',
                                default => '5 Estrelas • Excelente, recomendo demais!'
                            } }}
                        </p>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">
                            Seu Comentário sobre o Prato (opcional)
                        </label>
                        <textarea wire:model="comment" rows="3"
                                  placeholder="Conte o que achou do sabor, apresentação, ponto de preparo ou temperatura..."
                                  class="w-full px-4 py-3 rounded-2xl border border-slate-200 text-sm focus:border-sb-green outline-none"></textarea>
                        @error('comment') <span class="text-xs text-red-600 font-semibold">{{ $message }}</span> @enderror
                    </div>

                    <div class="flex items-center gap-3 pt-2">
                        <button type="button"
                                wire:click="closeReviewModal"
                                class="flex-1 py-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-extrabold text-xs transition cursor-pointer">
                            Cancelar
                        </button>
                        <button type="submit"
                                class="flex-1 py-3 rounded-xl bg-sb-green hover:bg-sb-dark text-white font-extrabold text-xs shadow-lg transition cursor-pointer">
                            {{ $editingReviewId ? 'Salvar Alterações' : 'Enviar Avaliação' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
