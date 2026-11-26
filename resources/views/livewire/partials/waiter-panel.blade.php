<div wire:key="waiter-portal-view" class="space-y-8 screen-transition">
    <!-- Banner do Garçom + Controle de Disponibilidade -->
    <div class="bg-gradient-to-r from-sky-700 via-sky-800 to-sb-dark rounded-3xl p-6 sm:p-8 text-white shadow-sb relative overflow-hidden">
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 text-sky-100 text-xs font-extrabold uppercase tracking-wider">
                    <x-icon name="concierge-bell" class="w-3.5 h-3.5" /> Portal de Entregas do Garçom
                </span>
                <h1 class="font-display text-2xl sm:text-3xl font-extrabold mt-2">
                    Olá, {{ $user->name }}!
                </h1>
                <p class="text-sm text-sky-100/90 mt-1 max-w-2xl">
                    Acompanhe os pedidos prontos na cozinha para entrega nas mesas, informe caso não esteja disponível para alguma entrega e conclua ao finalizar na mesa.
                </p>
            </div>

            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-3 bg-white/10 backdrop-blur-sm p-4 rounded-2xl border border-white/15">
                <div>
                    <span class="text-[10px] uppercase tracking-wider text-sky-200 block font-bold">Seu Status na Cozinha</span>
                    <span class="text-sm font-extrabold flex items-center gap-2 mt-0.5">
                        <span class="w-2.5 h-2.5 rounded-full {{ $user->is_available ? 'bg-emerald-400' : 'bg-amber-400' }}"></span>
                        {{ $user->is_available ? 'Disponível para Entregas' : 'Indisponível no Momento' }}
                    </span>
                </div>
                <button type="button"
                        wire:click="toggleWaiterAvailability"
                        class="px-4 py-2.5 rounded-xl font-extrabold text-xs transition cursor-pointer {{ $user->is_available ? 'bg-amber-400 hover:bg-amber-500 text-slate-950' : 'bg-emerald-400 hover:bg-emerald-500 text-slate-950' }}">
                    {{ $user->is_available ? 'Ficar Indisponível' : 'Ficar Disponível' }}
                </button>
            </div>
        </div>
    </div>

    <!-- KPIs do Garçom -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
        <div class="bg-white rounded-2xl p-5 border border-emerald-950/10 shadow-sb-sm">
            <div class="flex items-center justify-between">
                <span class="text-xs font-extrabold uppercase tracking-wider text-slate-400">Prontos na Cozinha</span>
                <div class="w-10 h-10 rounded-xl bg-sky-100 text-sky-700 flex items-center justify-center">
                    <x-icon name="bell" class="w-5 h-5" />
                </div>
            </div>
            <p class="font-display text-3xl font-extrabold text-sb-dark mt-3">
                {{ $waiterReadyOrders->count() }}
            </p>
            <p class="text-xs text-sky-700 font-semibold mt-1">Aguardando entrega na mesa</p>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-emerald-950/10 shadow-sb-sm">
            <div class="flex items-center justify-between">
                <span class="text-xs font-extrabold uppercase tracking-wider text-slate-400">Chamados de Mesa</span>
                <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center">
                    <x-icon name="concierge-bell" class="w-5 h-5" />
                </div>
            </div>
            <p class="font-display text-3xl font-extrabold text-sb-dark mt-3">
                {{ $stats['waiter_calls'] }}
            </p>
            <p class="text-xs text-slate-500 mt-1">Clientes solicitando atenção</p>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-emerald-950/10 shadow-sb-sm">
            <div class="flex items-center justify-between">
                <span class="text-xs font-extrabold uppercase tracking-wider text-slate-400">Entregas Concluídas</span>
                <div class="w-10 h-10 rounded-xl bg-emerald-100 text-sb-green flex items-center justify-center">
                    <x-icon name="check-circle" class="w-5 h-5" />
                </div>
            </div>
            <p class="font-display text-3xl font-extrabold text-sb-dark mt-3">
                {{ $stats['delivered_orders_count'] }}
            </p>
            <p class="text-xs text-slate-500 mt-1">Total de entregas finalizadas</p>
        </div>
    </div>

    <!-- Pedidos Disponíveis na Cozinha para Entrega (visível apenas se o garçom estiver disponível) -->
    <div class="space-y-4">
        <div>
            <span class="text-xs font-extrabold uppercase tracking-wider text-sky-700">Fila de Entrega</span>
            <h2 class="font-display text-2xl font-bold text-sb-dark">Pedidos Disponíveis na Cozinha</h2>
        </div>

        @if(!$user->is_available)
            <div class="bg-amber-50 border-2 border-amber-300 rounded-3xl p-8 text-center space-y-3">
                <x-icon name="alert-triangle" class="w-12 h-12 text-amber-600 mx-auto" />
                <h3 class="font-display text-lg font-bold text-amber-950">Você está com o status Indisponível</h3>
                <p class="text-xs text-amber-900 max-w-md mx-auto">
                    Os pedidos disponíveis na cozinha para entrega só são exibidos quando você está com o status <strong>Disponível</strong>.
                </p>
                <button type="button" wire:click="toggleWaiterAvailability"
                        class="px-5 py-2.5 rounded-xl bg-emerald-500 hover:bg-emerald-600 text-white font-extrabold text-xs shadow transition cursor-pointer">
                    Ficar Disponível Agora
                </button>
            </div>
        @elseif($waiterReadyOrders->isEmpty())
            <div class="bg-white rounded-3xl p-12 text-center border border-emerald-950/10">
                <x-icon name="concierge-bell" class="w-12 h-12 text-slate-300 mx-auto" />
                <h3 class="font-bold text-slate-700 mt-3">Nenhum pedido pronto na cozinha no momento</h3>
                <p class="text-xs text-slate-500 mt-1">Assim que a cozinha avisar que um pedido está pronto, ele aparecerá aqui para entrega.</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                @foreach($waiterReadyOrders as $order)
                    @php
                        $declinedByMe = $order->waiterDeclines->contains('user_id', $user->id);
                        $acceptedByMe = $order->waiter_id === $user->id;
                        $acceptedByOther = $order->waiter_id && $order->waiter_id !== $user->id;
                        $waiterOrderPrepTime = $order->items->max(fn ($i) => $i->dish->prep_time ?? 15) ?? 15;
                    @endphp
                    <div class="bg-white rounded-3xl p-6 border-2 transition {{ $acceptedByMe ? 'border-sb-green shadow-lg' : ($declinedByMe ? 'border-slate-200 opacity-75' : 'border-sky-300 shadow-md') }}">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="px-3 py-1 rounded-full bg-sb-dark text-white font-extrabold text-xs">
                                        Pedido #{{ $order->id }}
                                    </span>
                                    <span class="px-3 py-1 rounded-full bg-sky-100 text-sky-800 font-extrabold text-xs flex items-center gap-1">
                                        <x-icon name="qr-code" class="w-3.5 h-3.5" />
                                        Mesa #{{ $order->diningTable->number }}
                                    </span>
                                    <span class="px-2.5 py-1 rounded-full bg-amber-100 text-amber-900 font-bold text-[11px] flex items-center gap-1">
                                        <x-icon name="clock" class="w-3 h-3" /> {{ $waiterOrderPrepTime }} min
                                    </span>
                                </div>
                                <p class="text-xs font-bold text-slate-800 mt-2 flex items-center gap-1.5">
                                    <x-icon name="map-pin" class="w-3.5 h-3.5 text-sb-green" />
                                    {{ $order->diningTable->name }} — {{ $order->diningTable->location }}
                                </p>
                                <p class="text-xs text-slate-500 mt-0.5">
                                    Cliente: <strong>{{ $order->user->name }}</strong>
                                    • Pronto às {{ optional($order->delivery_notified_at ?? $order->updated_at)->format('H:i') }}
                                </p>
                            </div>
                            <button type="button" wire:click="openQrModal({{ $order->dining_table_id }})"
                                    class="px-3 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold flex items-center gap-1.5 cursor-pointer">
                                <x-icon name="qr-code" class="w-4 h-4 text-sb-green" /> QR Mesa
                            </button>
                        </div>

                        <div class="mt-4 pt-4 border-t border-slate-100 space-y-1.5">
                            @foreach($order->items as $item)
                                <div class="flex items-center justify-between text-xs">
                                    <span class="font-bold text-slate-800">
                                        {{ $item->quantity }}x {{ $item->dish->name ?? 'Prato' }}
                                        <span class="text-slate-400 font-normal">({{ $item->dish->prep_time ?? 15 }} min)</span>
                                    </span>
                                    <span class="text-slate-500">R$ {{ number_format($item->unit_price * $item->quantity, 2, ',', '.') }}</span>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-5 pt-4 border-t border-slate-100 flex flex-wrap items-center gap-2.5">
                            @if($acceptedByMe)
                                <div class="w-full mb-1 px-3 py-2 rounded-xl bg-emerald-50 border border-emerald-200 text-xs font-extrabold text-sb-green flex items-center gap-1.5">
                                    <x-icon name="check-circle" class="w-4 h-4" />
                                    Você escolheu entregar este pedido na Mesa #{{ $order->diningTable->number }}
                                </div>
                                <button type="button"
                                        wire:click="completeDelivery({{ $order->id }})"
                                        class="flex-1 py-2.5 px-4 rounded-xl bg-sb-green hover:bg-sb-dark text-white font-extrabold text-xs shadow transition flex items-center justify-center gap-2 cursor-pointer">
                                    <x-icon name="check-circle" class="w-4 h-4" />
                                    Concluir Entrega
                                </button>
                                <button type="button"
                                        wire:click="declineDelivery({{ $order->id }})"
                                        class="py-2.5 px-4 rounded-xl bg-amber-100 hover:bg-amber-200 text-amber-900 font-extrabold text-xs transition flex items-center justify-center gap-1.5 cursor-pointer">
                                    <x-icon name="x" class="w-4 h-4" />
                                    Não Vou Entregar
                                </button>
                            @elseif($acceptedByOther)
                                <div class="w-full p-3 rounded-xl bg-sky-50 border border-sky-200 text-xs font-bold text-sky-900">
                                    Entrega assumida por {{ $order->waiter->name }}.
                                </div>
                            @elseif(!$declinedByMe)
                                <button type="button"
                                        wire:click="acceptDelivery({{ $order->id }})"
                                        class="flex-1 py-2.5 px-4 rounded-xl bg-sb-green hover:bg-sb-dark text-white font-extrabold text-xs shadow transition flex items-center justify-center gap-2 cursor-pointer">
                                    <x-icon name="check" class="w-4 h-4" />
                                    Vou Entregar
                                </button>
                                <button type="button"
                                        wire:click="declineDelivery({{ $order->id }})"
                                        class="flex-1 py-2.5 px-4 rounded-xl bg-amber-100 hover:bg-amber-200 text-amber-900 font-extrabold text-xs transition flex items-center justify-center gap-1.5 cursor-pointer">
                                    <x-icon name="x" class="w-4 h-4" />
                                    Não Vou Entregar
                                </button>
                            @else
                                <div class="w-full flex flex-wrap items-center justify-between gap-2 bg-slate-100 p-3 rounded-xl">
                                    <span class="text-xs font-bold text-slate-600">
                                        Você escolheu não entregar este pedido.
                                    </span>
                                    <button type="button"
                                            wire:click="undoDeclineDelivery({{ $order->id }})"
                                            class="text-xs font-extrabold text-sky-700 hover:underline cursor-pointer">
                                        Voltar a aceitar
                                    </button>
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Chamados de Garçom Ativos -->
    @php
        $activeCalls = $orders->where('waiter_called', true);
    @endphp
    @if($activeCalls->isNotEmpty())
        <div class="bg-amber-50 border-2 border-amber-300 rounded-3xl p-6 space-y-4">
            <h3 class="font-display text-lg font-bold text-amber-950 flex items-center gap-2">
                <x-icon name="concierge-bell" class="w-5 h-5 text-amber-700" />
                Mesas Chamando Garçom ({{ $activeCalls->count() }})
            </h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                @foreach($activeCalls as $callOrder)
                    <div class="bg-white rounded-2xl p-4 border border-amber-200 flex items-center justify-between gap-3">
                        <div>
                            <p class="font-bold text-sm text-slate-900">Mesa #{{ $callOrder->diningTable->number }} • Pedido #{{ $callOrder->id }}</p>
                            <p class="text-xs text-slate-600">{{ $callOrder->diningTable->location }}</p>
                        </div>
                        <button type="button" wire:click="resolveWaiterCall({{ $callOrder->id }})"
                                class="px-3 py-2 rounded-xl bg-amber-600 hover:bg-amber-700 text-white text-xs font-extrabold cursor-pointer">
                            Atender
                        </button>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Últimas Entregas Concluídas -->
    @if($waiterDeliveredOrders->isNotEmpty())
        <div class="bg-white rounded-3xl p-6 border border-emerald-950/10 shadow-sb-sm space-y-3">
            <h3 class="font-display text-lg font-bold text-sb-dark">Últimas Entregas Concluídas</h3>
            <div class="divide-y divide-slate-100">
                @foreach($waiterDeliveredOrders as $delOrder)
                    <div class="py-2.5 flex flex-wrap items-center justify-between gap-2 text-xs">
                        <div class="flex items-center gap-2">
                            <span class="px-2.5 py-0.5 rounded-full bg-emerald-100 text-sb-green font-extrabold">Pedido #{{ $delOrder->id }}</span>
                            <span class="font-bold text-slate-800">Mesa #{{ $delOrder->diningTable->number }}</span>
                            <span class="text-slate-500">• Cliente: {{ $delOrder->user->name }}</span>
                        </div>
                        <span class="text-slate-500">
                            Entregue por <strong>{{ $delOrder->waiter->name ?? 'Equipe' }}</strong>
                            às {{ optional($delOrder->delivered_at ?? $delOrder->updated_at)->format('H:i') }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
