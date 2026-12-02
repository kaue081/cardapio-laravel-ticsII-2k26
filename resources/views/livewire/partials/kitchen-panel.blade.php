<div wire:key="kitchen-portal-view" class="space-y-8 screen-transition">
    <!-- Banner da Cozinha -->
    <div class="bg-gradient-to-r from-orange-600 via-amber-600 to-sb-dark rounded-3xl p-6 sm:p-8 text-white shadow-sb relative overflow-hidden">
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 text-amber-100 text-xs font-extrabold uppercase tracking-wider">
                    <x-icon name="utensils" class="w-3.5 h-3.5" /> Central da Cozinha & Preparo
                </span>
                <h1 class="font-display text-2xl sm:text-3xl font-extrabold mt-2">
                    Olá, {{ $user->name }}!
                </h1>
                <p class="text-sm text-amber-50/90 mt-1 max-w-2xl">
                    Visualize as mesas e clientes de cada pedido, consulte garçons disponíveis, avise quando o pedido sair para entrega e reporte utensílios alimentares em falta ao administrador.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('favoritos') }}" wire:navigate
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white text-sb-dark hover:bg-sb-mint text-xs font-extrabold shadow transition">
                    <x-icon name="bar-chart" class="w-4 h-4 text-sb-green" />
                    <span>Ver Gráfico de Favoritos & Avaliações</span>
                </a>
                @foreach($availableWaiters as $w)
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white/15 border border-white/20 text-xs font-bold">
                        <span class="w-2 h-2 rounded-full bg-emerald-300"></span>
                        {{ $w->name }}
                    </span>
                @endforeach
            </div>
        </div>
    </div>

    <!-- KPIs da Cozinha: Pedidos Cadastrados, Garçons Disponíveis e Mesas -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <div class="bg-white rounded-2xl p-5 border border-emerald-950/10 shadow-sb-sm">
            <div class="flex items-center justify-between">
                <span class="text-xs font-extrabold uppercase tracking-wider text-slate-400">Pedidos Cadastrados</span>
                <div class="w-10 h-10 rounded-xl bg-orange-100 text-orange-700 flex items-center justify-center">
                    <x-icon name="receipt" class="w-5 h-5" />
                </div>
            </div>
            <p class="font-display text-3xl font-extrabold text-sb-dark mt-3">
                {{ $stats['orders_count'] }}
            </p>
            <p class="text-xs text-slate-500 mt-1">
                {{ $stats['pending_orders'] }} na fila • {{ $stats['ready_orders_count'] }} prontos p/ entrega
            </p>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-emerald-950/10 shadow-sb-sm">
            <div class="flex items-center justify-between">
                <span class="text-xs font-extrabold uppercase tracking-wider text-slate-400">Garçons Disponíveis</span>
                <div class="w-10 h-10 rounded-xl bg-sky-100 text-sky-700 flex items-center justify-center">
                    <x-icon name="concierge-bell" class="w-5 h-5" />
                </div>
            </div>
            <p class="font-display text-3xl font-extrabold text-sb-dark mt-3">
                {{ $stats['available_waiters_count'] }} / {{ $stats['total_waiters_count'] }}
            </p>
            <p class="text-xs text-sky-700 font-semibold mt-1">
                Prontos para levar pedidos até a mesa
            </p>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-emerald-950/10 shadow-sb-sm">
            <div class="flex items-center justify-between">
                <span class="text-xs font-extrabold uppercase tracking-wider text-slate-400">Mesas Ocupadas</span>
                <div class="w-10 h-10 rounded-xl bg-sb-mint/70 text-sb-green flex items-center justify-center">
                    <x-icon name="qr-code" class="w-5 h-5" />
                </div>
            </div>
            <p class="font-display text-3xl font-extrabold text-sb-dark mt-3">
                {{ $stats['occupied_tables'] }} / {{ $stats['total_tables'] }}
            </p>
            <p class="text-xs text-slate-500 mt-1">Com clientes vinculados</p>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-emerald-950/10 shadow-sb-sm">
            <div class="flex items-center justify-between">
                <span class="text-xs font-extrabold uppercase tracking-wider text-slate-400">Alertas de Utensílios</span>
                <div class="w-10 h-10 rounded-xl bg-red-100 text-red-600 flex items-center justify-center">
                    <x-icon name="alert-triangle" class="w-5 h-5" />
                </div>
            </div>
            <p class="font-display text-3xl font-extrabold text-sb-dark mt-3">
                {{ $stats['pending_supply_alerts'] }}
            </p>
            <p class="text-xs text-slate-500 mt-1">Pendentes com o Administrador</p>
        </div>
    </div>

    <!-- Mesas Referentes aos Clientes e Pedidos -->
    <div class="bg-white rounded-3xl p-6 border border-emerald-950/10 shadow-sb-sm">
        <div class="flex flex-wrap items-center justify-between gap-4 mb-5">
            <div>
                <span class="text-xs font-extrabold uppercase tracking-wider text-orange-600">Acesso às Mesas & Clientes</span>
                <h2 class="font-display text-xl font-bold text-sb-dark">Mesas com Clientes & Pedidos Ativos</h2>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($tables as $table)
                @php
                    $activeTableOrders = $table->orders;
                @endphp
                <div class="rounded-2xl p-4 border transition {{ $table->status === 'available' ? 'bg-slate-50/70 border-slate-200' : 'bg-amber-50/50 border-amber-300' }}">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <span class="inline-flex items-center gap-1 text-[10px] font-extrabold uppercase px-2.5 py-0.5 rounded-full {{ $table->status === 'available' ? 'bg-emerald-100 text-sb-green' : 'bg-amber-200 text-amber-900' }}">
                                {{ $table->status === 'available' ? 'Livre' : ($table->status === 'reserved' ? 'Reservada' : 'Ocupada') }}
                            </span>
                            <h3 class="font-bold text-slate-900 mt-1">{{ $table->name }}</h3>
                        </div>
                        <button type="button" wire:click="openQrModal({{ $table->id }})"
                                class="p-2 rounded-xl bg-white border border-slate-200 hover:border-sb-green text-sb-green shadow-sm cursor-pointer"
                                title="Ver QR Code da Mesa">
                            <x-icon name="qr-code" class="w-4 h-4" />
                        </button>
                    </div>
                    <p class="text-xs text-slate-600 mt-1.5 flex items-center gap-1">
                        <x-icon name="map-pin" class="w-3.5 h-3.5 text-sb-green shrink-0" />
                        <span>{{ $table->location }}</span>
                    </p>
                    @if($table->reservedBy)
                        <div class="mt-3 p-2.5 rounded-xl bg-white border border-amber-200 text-xs space-y-0.5">
                            <p class="font-bold text-slate-800">Cliente: {{ $table->reservedBy->name }}</p>
                            @if($table->reservedBy->phone)
                                <p class="text-slate-500">Contato: {{ $table->reservedBy->phone }}</p>
                            @endif
                            <p class="text-slate-500">{{ $table->guests_count ?? 2 }} pessoas • {{ $activeTableOrders->count() }} pedido(s) ativo(s)</p>
                        </div>
                    @else
                        <p class="text-xs text-slate-400 mt-3 italic">Nenhum cliente vinculado no momento.</p>
                    @endif
                </div>
            @endforeach
        </div>
    </div>

    <!-- Grid Principal: Fila de Pedidos (8 cols) + Aviso de Utensílios em Falta (4 cols) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <!-- Fila de Pedidos para Preparo & Notificação -->
        <div class="lg:col-span-8 space-y-4">
            <div>
                <span class="text-xs font-extrabold uppercase tracking-wider text-orange-600">Produção na Cozinha</span>
                <h2 class="font-display text-2xl font-bold text-sb-dark">Pedidos Cadastrados & Mesas</h2>
            </div>

            @if($orders->isEmpty())
                <div class="bg-white rounded-3xl p-10 text-center border border-emerald-950/10">
                    <x-icon name="utensils" class="w-12 h-12 text-slate-300 mx-auto" />
                    <h3 class="font-bold text-slate-700 mt-3">Nenhum pedido cadastrado ainda</h3>
                    <p class="text-xs text-slate-500 mt-1">Os pedidos feitos pelos clientes aparecerão aqui com a mesa correspondente.</p>
                </div>
            @else
                <div class="space-y-4">
                    @foreach($orders as $order)
                        <div class="bg-white rounded-3xl p-6 border-2 transition {{ $order->status === 'ready' ? 'border-emerald-400 shadow-md' : 'border-emerald-950/10 shadow-sm' }}">
                            <div class="flex flex-wrap items-start justify-between gap-4">
                                <div>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="px-3 py-1 rounded-full bg-sb-dark text-white font-extrabold text-xs">
                                            Pedido #{{ $order->id }}
                                        </span>
                                        <span class="px-3 py-1 rounded-full bg-sb-mint text-sb-green font-extrabold text-xs flex items-center gap-1">
                                            <x-icon name="qr-code" class="w-3.5 h-3.5" />
                                            Mesa #{{ $order->diningTable->number }}
                                        </span>
                                        <span class="px-3 py-1 rounded-full text-xs font-extrabold uppercase
                                            {{ $order->status === 'pending' ? 'bg-amber-100 text-amber-800' : '' }}
                                            {{ $order->status === 'preparing' ? 'bg-orange-100 text-orange-800' : '' }}
                                            {{ $order->status === 'ready' ? 'bg-emerald-100 text-sb-green' : '' }}
                                            {{ $order->status === 'delivered' ? 'bg-slate-200 text-slate-700' : '' }}
                                            {{ $order->status === 'cancelled' ? 'bg-red-100 text-red-700' : '' }}">
                                            {{ match($order->status) {
                                                'pending' => 'Pendente',
                                                'preparing' => 'Em Preparo',
                                                'ready' => 'Pronto p/ Entrega',
                                                'delivered' => 'Entregue',
                                                default => 'Cancelado'
                                            } }}
                                        </span>
                                    </div>
                                    <p class="text-xs font-bold text-slate-700 mt-2 flex items-center gap-1.5">
                                        <x-icon name="map-pin" class="w-3.5 h-3.5 text-sb-green" />
                                        {{ $order->diningTable->name }} — {{ $order->diningTable->location }}
                                    </p>
                                    <p class="text-xs text-slate-500 mt-0.5">
                                        Cliente: <strong>{{ $order->user->name }}</strong>
                                        @if($order->user->phone) • {{ $order->user->phone }} @endif
                                        • {{ $order->created_at->format('H:i') }}
                                    </p>
                                </div>

                                <button type="button" wire:click="openQrModal({{ $order->dining_table_id }})"
                                        class="px-3 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold flex items-center gap-1.5 cursor-pointer">
                                    <x-icon name="qr-code" class="w-4 h-4 text-sb-green" /> Ver Mesa
                                </button>
                            </div>

                            <!-- Itens do Pedido -->
                            @php
                                $kitchenOrderPrepTime = $order->items->max(fn ($i) => $i->dish->prep_time ?? 15) ?? 15;
                            @endphp
                            <div class="mt-4 pt-4 border-t border-slate-100 space-y-1.5">
                                <div class="flex items-center justify-between text-[11px] font-bold text-slate-500 pb-1">
                                    <span>Itens para preparo</span>
                                    <span class="inline-flex items-center gap-1 text-orange-700">
                                        <x-icon name="clock" class="w-3.5 h-3.5" /> Preparo estimado: {{ $kitchenOrderPrepTime }} min
                                    </span>
                                </div>
                                @foreach($order->items as $item)
                                    <div class="flex items-center justify-between text-xs">
                                        <span class="font-bold text-slate-800">
                                            {{ $item->quantity }}x {{ $item->dish->name ?? 'Prato' }}
                                            @if($item->observation)
                                                <span class="text-orange-700 font-normal">({{ $item->observation }})</span>
                                            @endif
                                        </span>
                                        <span class="text-slate-500 font-semibold">{{ $item->dish->prep_time ?? 15 }} min</span>
                                    </div>
                                @endforeach
                                @if($order->notes)
                                    <p class="text-xs bg-amber-50 border border-amber-200 p-2.5 rounded-xl text-amber-900 mt-2">
                                        <strong>Obs. do Cliente:</strong> {{ $order->notes }}
                                    </p>
                                @endif
                            </div>

                            <!-- Ações da Cozinha -->
                            @if(!in_array($order->status, ['delivered', 'cancelled']))
                                <div class="mt-5 pt-4 border-t border-slate-100 flex flex-wrap items-center gap-3">
                                    @if($order->status === 'pending')
                                        <button type="button"
                                                wire:click="startPreparingOrder({{ $order->id }})"
                                                class="px-4 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-white font-extrabold text-xs transition flex items-center gap-2 cursor-pointer">
                                            <x-icon name="clock" class="w-4 h-4" />
                                            Iniciar Preparo
                                        </button>
                                    @endif

                                    <button type="button"
                                            wire:click="notifyOrderReadyForDelivery({{ $order->id }})"
                                            class="px-5 py-2.5 rounded-xl bg-sb-green hover:bg-sb-dark text-white font-extrabold text-xs shadow transition flex items-center gap-2 cursor-pointer">
                                        <x-icon name="bell" class="w-4 h-4" />
                                        {{ $order->delivery_notified ? 'Reenviar Aviso ao Cliente e Garçons' : 'Avisar Cliente e Garçons (Pronto p/ Entrega)' }}
                                    </button>

                                    @if($order->delivery_notified)
                                        <span class="text-xs font-bold text-sb-green flex items-center gap-1">
                                            <x-icon name="check-circle" class="w-4 h-4" />
                                            Cliente e garçons notificados às {{ optional($order->delivery_notified_at)->format('H:i') }}
                                        </span>
                                    @endif
                                </div>
                            @elseif($order->status === 'delivered')
                                <div class="mt-4 pt-3 border-t border-slate-100 text-xs text-emerald-700 font-bold flex items-center gap-1.5">
                                    <x-icon name="check-circle" class="w-4 h-4" />
                                    Entregue na Mesa #{{ $order->diningTable->number }}
                                    @if($order->waiter) por {{ $order->waiter->name }} @endif
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Formulário: Avisar Administrador sobre Utensílios Alimentares em Falta -->
        <div class="lg:col-span-4 space-y-6">
            <div class="bg-white rounded-3xl p-6 border-2 border-red-200 shadow-sb-sm">
                <div class="flex items-center gap-2.5 mb-4">
                    <div class="w-10 h-10 rounded-xl bg-red-100 text-red-600 flex items-center justify-center shrink-0">
                        <x-icon name="alert-triangle" class="w-5 h-5" />
                    </div>
                    <div>
                        <span class="text-[10px] font-extrabold uppercase tracking-wider text-red-600">Somente Falta de Utensílios</span>
                        <h3 class="font-display text-lg font-bold text-sb-dark leading-tight">
                            Avisar Admin: Utensílios em Falta
                        </h3>
                    </div>
                </div>

                <p class="text-xs text-slate-600 mb-4 leading-relaxed">
                    Utilize esta função exclusivamente para avisar ao Administrador quais <strong>utensílios ou materiais alimentares de preparo estão em falta</strong> para fazer a alimentação pedida.
                </p>

                <form wire:submit="sendSupplyAlert" class="space-y-3.5">
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Pedido Relacionado (opcional)</label>
                        <select wire:model="supplyOrderId" class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-xs bg-white">
                            <option value="">Geral / Sem pedido específico</option>
                            @foreach($orders->whereIn('status', ['pending', 'preparing']) as $ord)
                                <option value="{{ $ord->id }}">Pedido #{{ $ord->id }} — Mesa #{{ $ord->diningTable->number }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Utensílios / Materiais em Falta *</label>
                        <input type="text" wire:model="supplyItemName" required
                               placeholder="Ex: Pratos fundos, talheres, embalagens..."
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-red-400 outline-none">
                        @error('supplyItemName') <span class="text-xs text-red-600 font-semibold">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Observações ao Administrador</label>
                        <textarea wire:model="supplyNotes" rows="3"
                                  placeholder="Detalhe o que falta para o preparo dos pratos..."
                                  class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-red-400 outline-none"></textarea>
                    </div>

                    <button type="submit"
                            class="w-full py-3 rounded-xl bg-red-600 hover:bg-red-700 text-white font-extrabold text-xs shadow transition flex items-center justify-center gap-2 cursor-pointer">
                        <x-icon name="alert-triangle" class="w-4 h-4" />
                        Enviar Falta ao Administrador
                    </button>
                </form>
            </div>

            <!-- Histórico de Alertas Enviados -->
            <div class="bg-white rounded-3xl p-5 border border-emerald-950/10 shadow-sb-sm space-y-3">
                <h4 class="font-display font-bold text-sm text-sb-dark">Alertas Enviados ao Admin</h4>
                @forelse($supplyAlerts->take(5) as $alert)
                    <div class="p-3 rounded-2xl border text-xs {{ $alert->status === 'pending' ? 'bg-red-50/70 border-red-200' : 'bg-emerald-50/70 border-emerald-200' }}">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-bold text-slate-900">{{ $alert->item_name }}</span>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold uppercase {{ $alert->status === 'pending' ? 'bg-red-200 text-red-900' : 'bg-emerald-200 text-emerald-900' }}">
                                {{ $alert->status === 'pending' ? 'Pendente' : 'Resolvido' }}
                            </span>
                        </div>
                        @if($alert->notes)
                            <p class="text-slate-600 mt-1">{{ $alert->notes }}</p>
                        @endif
                        <p class="text-[10px] text-slate-400 mt-1">
                            Por {{ $alert->user->name }} • {{ $alert->created_at->format('d/m H:i') }}
                        </p>
                    </div>
                @empty
                    <p class="text-xs text-slate-400 italic">Nenhum alerta de falta registrado.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
