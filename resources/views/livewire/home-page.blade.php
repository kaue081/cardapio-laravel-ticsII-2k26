<div class="min-h-screen flex flex-col bg-sb-cream relative overflow-x-hidden">
    <!-- Background Decorativo Inspirado no Verde Starbucks -->
    <div class="fixed inset-0 pointer-events-none overflow-hidden -z-10">
        <div class="absolute -top-32 -left-32 w-[520px] h-[520px] rounded-full bg-sb-green/10 blur-3xl"></div>
        <div class="absolute top-1/4 right-0 w-[600px] h-[600px] rounded-full bg-sb-dark/10 blur-3xl"></div>
        <div class="absolute bottom-0 left-1/3 w-[420px] h-[420px] rounded-full bg-sb-mint/50 blur-3xl"></div>
    </div>

    <!-- Top Announcement Bar -->
    <div class="bg-sb-dark text-white text-xs py-2.5 px-4 border-b border-white/10">
        <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-2">
            <div class="flex items-center gap-2">
                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-sb-emerald/20 text-sb-mint font-bold uppercase tracking-wider text-[10px]">
                    <x-icon name="sparkles" class="w-3 h-3" /> SaaS 3.0 Livewire
                </span>
                <span class="text-emerald-100/90 font-medium">
                    Sistema Inteligente de Cardápio Digital, Reserva de Mesas com QR Code para Garçons & Gestão em Tempo Real
                </span>
            </div>
            <div class="flex items-center gap-4 text-emerald-200/80">
                <span class="flex items-center gap-1">
                    <span class="w-2 h-2 rounded-full bg-sb-emerald pulse-emerald"></span>
                    {{ $availableTablesCount }} de {{ $totalTablesCount }} mesas livres agora
                </span>
                <a href="https://github.com/kaue081/trabalho-laravel-ticsII" target="_blank" rel="noopener noreferrer" class="hover:text-white underline underline-offset-4 font-semibold">
                    Repositório GitHub
                </a>
            </div>
        </div>
    </div>

    <!-- Header / Navbar com Logo em Texto "CARDAPIO" -->
    <header class="sticky top-0 z-40 bg-white/85 backdrop-blur-md border-b border-emerald-950/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            <!-- Logo em Texto com Nome CARDAPIO + Símbolo Inspirado na Foto -->
            <a href="{{ route('home') }}" wire:navigate class="flex items-center gap-3.5 group">
                <div class="w-12 h-12 rounded-full bg-sb-green flex items-center justify-center text-white shadow-md shadow-sb-green/30 border-2 border-sb-mint group-hover:scale-105 transition-transform duration-300 relative">
                    <x-icon name="crown" class="w-6 h-6 text-white" />
                    <span class="absolute -bottom-0.5 -right-0.5 w-4 h-4 rounded-full bg-sb-dark border-2 border-white flex items-center justify-center">
                        <span class="w-1.5 h-1.5 rounded-full bg-sb-emerald"></span>
                    </span>
                </div>
                <div class="flex flex-col">
                    <span class="font-display text-2xl sm:text-3xl font-extrabold tracking-tight text-sb-green leading-none">
                        CARDAPIO
                    </span>
                    <span class="text-[10px] font-bold uppercase tracking-[0.24em] text-sb-dark/70 mt-0.5">
                        Digital Reserve SaaS
                    </span>
                </div>
            </a>

            <!-- Links Rápidos da Home -->
            <nav class="hidden md:flex items-center gap-7 text-sm font-semibold text-slate-600">
                <a href="#sobre-saas" class="hover:text-sb-green transition flex items-center gap-1.5">
                    <x-icon name="layout-dashboard" class="w-4 h-4 text-sb-green" /> Sobre o SaaS
                </a>
                <a href="#como-funciona-qr" class="hover:text-sb-green transition flex items-center gap-1.5">
                    <x-icon name="qr-code" class="w-4 h-4 text-sb-green" /> QR Code na Mesa
                </a>
                <a href="#previa-cardapio" class="hover:text-sb-green transition flex items-center gap-1.5">
                    <x-icon name="coffee" class="w-4 h-4 text-sb-green" /> Destaques do Menu
                </a>
            </nav>

            <!-- Ação Direita -->
            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ route('painel') }}" wire:navigate
                       class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-sb-green hover:bg-sb-dark text-white font-bold text-sm shadow-lg shadow-sb-green/25 transition-all duration-300">
                        <x-icon name="layout-dashboard" class="w-4 h-4" />
                        Ir para o Painel ({{ auth()->user()->roleLabel() }})
                    </a>
                @else
                    <div class="hidden sm:flex items-center gap-2 bg-sb-soft border border-sb-green/15 px-3.5 py-1.5 rounded-full text-xs font-bold text-sb-dark">
                        <x-icon name="shield-check" class="w-4 h-4 text-sb-green" />
                        4 Perfis: Admin, Cozinha, Garçom & Cliente
                    </div>
                @endauth
            </div>
        </div>
    </header>

    <!-- Hero Principal: Esquerda (Informações do SaaS) | Direita (Card de Login / Cadastro) -->
    <section id="sobre-saas" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 lg:py-14 flex-1">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start">

            <!-- COLUNA ESQUERDA: INFORMAÇÕES DO SAAS (7 colunas) -->
            <div class="lg:col-span-7 space-y-8 screen-transition">
                <!-- Selo de Destaque -->
                <div class="inline-flex items-center gap-2.5 px-4 py-2 rounded-full bg-sb-mint/70 border border-sb-green/20 text-sb-dark text-xs font-extrabold uppercase tracking-wider shadow-sm">
                    <x-icon name="sparkles" class="w-4 h-4 text-sb-green" />
                    Plataforma SaaS Completa para Gastronomia & Cafeterias
                </div>

                <!-- Título Principal -->
                <div class="space-y-4">
                    <h1 class="font-display text-4xl sm:text-5xl lg:text-[52px] font-extrabold text-sb-dark leading-[1.1] tracking-tight">
                        O <span class="text-sb-green underline decoration-sb-mint decoration-8 underline-offset-4">CARDAPIO</span> digital que conecta a mesa ao garçom por QR Code.
                    </h1>
                    <p class="text-base sm:text-lg text-slate-600 leading-relaxed max-w-2xl">
                        Uma solução SaaS moderna inspirada na experiência <strong>Starbucks Reserve</strong>: o cliente reserva sua mesa antes de pedir, gera um <strong>Código QR de localização exata</strong> para os garçons e acompanha cada prato em tempo real, enquanto o administrador gerencia todo o restaurante em um único painel.
                    </p>
                </div>

                <!-- Avisos Ativos do Restaurante em Tempo Real -->
                @if($activeNotices->count() > 0)
                    <div class="bg-gradient-to-r from-sb-dark to-sb-green rounded-2xl p-4 sm:p-5 text-white shadow-sb-sm border border-emerald-400/20">
                        <div class="flex items-center gap-2 text-xs font-extrabold uppercase tracking-widest text-sb-mint mb-2">
                            <x-icon name="megaphone" class="w-4 h-4" /> Mural de Avisos ao Vivo do Estabelecimento
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            @foreach($activeNotices as $notice)
                                <div class="bg-white/10 backdrop-blur-sm rounded-xl p-3 border border-white/10">
                                    <p class="font-bold text-sm text-white">{{ $notice->title }}</p>
                                    <p class="text-xs text-emerald-100/85 mt-1 line-clamp-2">{{ $notice->content }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Cards dos 4 Pilares do SaaS -->
                <div id="como-funciona-qr" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="bg-white rounded-2xl p-5 border border-emerald-950/10 shadow-sb-sm hover:border-sb-green/40 hover:-translate-y-0.5 transition-all duration-300">
                        <div class="w-11 h-11 rounded-xl bg-sb-green text-white flex items-center justify-center mb-3.5 shadow-md shadow-sb-green/20">
                            <x-icon name="qr-code" class="w-5 h-5" />
                        </div>
                        <h3 class="font-bold text-slate-900 text-base">Mesa Reservada com QR Code</h3>
                        <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">
                            Antes de pedir qualquer prato, o cliente seleciona uma mesa livre. O sistema gera um QR Code exclusivo com setor e número da mesa para os garçons localizarem o cliente imediatamente.
                        </p>
                    </div>

                    <div class="bg-white rounded-2xl p-5 border border-emerald-950/10 shadow-sb-sm hover:border-sb-green/40 hover:-translate-y-0.5 transition-all duration-300">
                        <div class="w-11 h-11 rounded-xl bg-sb-dark text-sb-mint flex items-center justify-center mb-3.5 shadow-md">
                            <x-icon name="layout-dashboard" class="w-5 h-5" />
                        </div>
                        <h3 class="font-bold text-slate-900 text-base">CRUD Completo para o Admin</h3>
                        <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">
                            O perfil Administrador cadastra, edita e exclui pratos, categorias, mesas com QR Code, avisos promocionais e gerencia o status de todos os pedidos e chamados de garçom.
                        </p>
                    </div>

                    <div class="bg-white rounded-2xl p-5 border border-emerald-950/10 shadow-sb-sm hover:border-sb-green/40 hover:-translate-y-0.5 transition-all duration-300">
                        <div class="w-11 h-11 rounded-xl bg-sb-mint text-sb-green flex items-center justify-center mb-3.5">
                            <x-icon name="concierge-bell" class="w-5 h-5" />
                        </div>
                        <h3 class="font-bold text-slate-900 text-base">Chamado de Garçom & Conta</h3>
                        <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">
                            Botão inteligente na mesa para chamar o garçom com alerta sonoro/visual no painel administrativo e calculadora integrada de divisão de conta entre amigos.
                        </p>
                    </div>

                    <div class="bg-white rounded-2xl p-5 border border-emerald-950/10 shadow-sb-sm hover:border-sb-green/40 hover:-translate-y-0.5 transition-all duration-300">
                        <div class="w-11 h-11 rounded-xl bg-emerald-100 text-sb-dark flex items-center justify-center mb-3.5">
                            <x-icon name="sparkles" class="w-5 h-5" />
                        </div>
                        <h3 class="font-bold text-slate-900 text-base">UX Fluida & Alertas React</h3>
                        <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">
                            Construído com <strong>Livewire 3</strong>, transições animadas de troca de tela, ícones vetoriais estilo Lucide e notificações flutuantes inspiradas no React Hot Toast.
                        </p>
                    </div>
                </div>

                <!-- Prévia de Pratos em Destaque do Cardápio -->
                <div id="previa-cardapio" class="pt-2">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <span class="text-xs font-extrabold uppercase tracking-wider text-sb-green">Vitrine Digital</span>
                            <h2 class="font-display text-xl font-bold text-sb-dark">Destaques do Cardápio Hoje</h2>
                        </div>
                        <span class="text-xs font-semibold text-slate-500 bg-white px-3 py-1.5 rounded-full border border-slate-200">
                            Faça login ao lado para pedir na mesa →
                        </span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        @foreach($featuredDishes as $dish)
                            <div class="bg-white rounded-2xl overflow-hidden border border-emerald-950/10 shadow-sm group hover:shadow-md transition">
                                <div class="h-32 overflow-hidden relative bg-sb-soft">
                                    @if($dish->image_url)
                                        <img src="{{ $dish->image_url }}" alt="{{ $dish->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                                    @endif
                                    <span class="absolute top-2.5 left-2.5 bg-sb-dark/90 backdrop-blur-sm text-white text-[10px] font-bold px-2.5 py-1 rounded-full">
                                        {{ $dish->category->name ?? 'Especial' }}
                                    </span>
                                    <span class="absolute bottom-2 right-2 bg-white/95 text-sb-green font-extrabold text-xs px-2.5 py-1 rounded-lg shadow">
                                        R$ {{ number_format($dish->price, 2, ',', '.') }}
                                    </span>
                                </div>
                                <div class="p-3.5">
                                    <h4 class="font-bold text-sm text-slate-900 truncate">{{ $dish->name }}</h4>
                                    <p class="text-xs text-slate-500 mt-1 line-clamp-2">{{ $dish->description }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- COLUNA DIREITA: CARD DE LOGIN OU CRIAR CONTA (5 colunas) -->
            <div class="lg:col-span-5 lg:sticky lg:top-28">
                <div class="bg-white rounded-3xl shadow-sb border border-sb-green/15 overflow-hidden relative">
                    <!-- Faixa Superior Verde Starbucks com Sereia/Coroa Estilizada -->
                    <div class="bg-gradient-to-br from-sb-green via-sb-bright to-sb-dark p-6 sm:p-7 text-white relative overflow-hidden">
                        <div class="absolute -right-8 -bottom-8 w-36 h-36 rounded-full border-[16px] border-white/10"></div>
                        <div class="flex items-center justify-between relative z-10">
                            <div>
                                <span class="inline-flex items-center gap-1.5 text-[11px] font-extrabold uppercase tracking-widest text-sb-mint bg-white/10 px-3 py-1 rounded-full">
                                    <x-icon name="lock" class="w-3.5 h-3.5" /> Portal de Acesso
                                </span>
                                <h2 class="font-display text-2xl font-extrabold mt-2">
                                    {{ $authMode === 'login' ? 'Entrar no CARDAPIO' : 'Criar sua Conta' }}
                                </h2>
                                <p class="text-xs text-emerald-100/90 mt-1">
                                    {{ $authMode === 'login'
                                        ? 'Use seu e-mail e senha para acessar a página administrativa.'
                                        : 'Cadastre-se rapidamente com e-mail e senha como Cliente.' }}
                                </p>
                            </div>
                            <div class="w-14 h-14 rounded-2xl bg-white/15 backdrop-blur-md border border-white/25 flex items-center justify-center shrink-0 shadow-inner">
                                <x-icon name="coffee" class="w-7 h-7 text-white" />
                            </div>
                        </div>

                        <!-- Abas Login / Cadastro com Transição -->
                        <div class="grid grid-cols-2 gap-1.5 bg-sb-deep/40 p-1.5 rounded-2xl mt-6 relative z-10">
                            <button type="button"
                                    wire:click="switchMode('login')"
                                    class="py-2.5 px-4 rounded-xl text-xs font-extrabold uppercase tracking-wider transition-all duration-300 flex items-center justify-center gap-2 {{ $authMode === 'login' ? 'bg-white text-sb-green shadow-md scale-[1.01]' : 'text-emerald-100 hover:text-white' }}">
                                <x-icon name="user" class="w-4 h-4" />
                                Fazer Login
                            </button>
                            <button type="button"
                                    wire:click="switchMode('register')"
                                    class="py-2.5 px-4 rounded-xl text-xs font-extrabold uppercase tracking-wider transition-all duration-300 flex items-center justify-center gap-2 {{ $authMode === 'register' ? 'bg-white text-sb-green shadow-md scale-[1.01]' : 'text-emerald-100 hover:text-white' }}">
                                <x-icon name="plus" class="w-4 h-4" />
                                Criar Conta
                            </button>
                        </div>
                    </div>

                    <!-- Corpo do Card: Formulário -->
                    <div class="p-6 sm:p-8" wire:key="auth-form-{{ $authMode }}">
                        <form wire:submit="authenticate" class="space-y-4 screen-transition">

                            @if($authMode === 'register')
                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                        Seu Nome <span class="text-slate-400 font-normal">(opcional)</span>
                                    </label>
                                    <div class="relative">
                                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400">
                                            <x-icon name="user" class="w-4 h-4" />
                                        </span>
                                        <input type="text"
                                               wire:model="name"
                                               placeholder="Ex: Maria Silva"
                                               class="w-full pl-10 pr-4 py-3 rounded-xl border border-slate-200 bg-slate-50/70 focus:bg-white focus:border-sb-green focus:ring-4 focus:ring-sb-green/15 text-sm font-medium outline-none transition">
                                    </div>
                                </div>
                            @endif

                            <!-- Campo Email -->
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                    E-mail
                                </label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400">
                                        <x-icon name="mail" class="w-4 h-4" />
                                    </span>
                                    <input type="email"
                                           wire:model="email"
                                           required
                                           placeholder="seuemail@cardapio.com"
                                           class="w-full pl-10 pr-4 py-3 rounded-xl border @error('email') border-red-400 bg-red-50/30 @else border-slate-200 bg-slate-50/70 @enderror focus:bg-white focus:border-sb-green focus:ring-4 focus:ring-sb-green/15 text-sm font-medium outline-none transition">
                                </div>
                                @error('email')
                                    <p class="text-xs font-semibold text-red-600 mt-1.5 flex items-center gap-1">
                                        <x-icon name="alert-triangle" class="w-3.5 h-3.5" /> {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <!-- Campo Senha -->
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                    Senha
                                </label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400">
                                        <x-icon name="lock" class="w-4 h-4" />
                                    </span>
                                    <input type="password"
                                           wire:model="password"
                                           required
                                           placeholder="••••••••"
                                           class="w-full pl-10 pr-4 py-3 rounded-xl border @error('password') border-red-400 bg-red-50/30 @else border-slate-200 bg-slate-50/70 @enderror focus:bg-white focus:border-sb-green focus:ring-4 focus:ring-sb-green/15 text-sm font-medium outline-none transition">
                                </div>
                                @error('password')
                                    <p class="text-xs font-semibold text-red-600 mt-1.5 flex items-center gap-1">
                                        <x-icon name="alert-triangle" class="w-3.5 h-3.5" /> {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            @if($authMode === 'register')
                                <div class="rounded-xl bg-sb-soft border border-sb-green/20 p-3 flex items-start gap-2.5">
                                    <x-icon name="info" class="w-4 h-4 text-sb-green shrink-0 mt-0.5" />
                                    <p class="text-xs text-sb-dark leading-relaxed">
                                        Novos cadastros entram automaticamente com o perfil <strong>Cliente</strong> para reservar mesas com QR Code e realizar pedidos.
                                    </p>
                                </div>
                            @endif

                            <!-- Botão Submit Principal -->
                            <button type="submit"
                                    wire:loading.attr="disabled"
                                    class="w-full py-3.5 px-6 rounded-xl bg-sb-green hover:bg-sb-dark text-white font-extrabold text-sm shadow-lg shadow-sb-green/25 hover:shadow-xl transition-all duration-300 flex items-center justify-center gap-2 cursor-pointer">
                                <span wire:loading.remove wire:target="authenticate" class="flex items-center gap-2">
                                    {{ $authMode === 'login' ? 'Acessar Plataforma' : 'Criar Conta e Acessar' }}
                                    <x-icon name="arrow-right" class="w-4 h-4" />
                                </span>
                                <span wire:loading wire:target="authenticate" class="flex items-center gap-2">
                                    Autenticando...
                                </span>
                            </button>
                        </form>

                        <!-- Acesso Rápido de Demonstração (Admin, Cliente, Cozinha & Garçom) -->
                        <div class="mt-6 pt-6 border-t border-slate-100">
                            <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400 text-center mb-3">
                                Preenchimento Rápido para Testes (1 Clique)
                            </p>
                            <div class="grid grid-cols-2 gap-2.5">
                                <button type="button"
                                        wire:click="quickFill('admin')"
                                        class="p-2.5 rounded-xl border border-sb-green/25 bg-sb-soft/60 hover:bg-sb-mint/60 text-left transition group cursor-pointer">
                                    <div class="flex items-center justify-between">
                                        <span class="text-[11px] font-extrabold text-sb-green uppercase">Perfil Admin</span>
                                        <x-icon name="crown" class="w-3.5 h-3.5 text-sb-green" />
                                    </div>
                                    <p class="text-[11px] text-slate-600 font-mono truncate mt-0.5">admin@cardapio.com</p>
                                    <p class="text-[10px] text-slate-400">Senha: admin123</p>
                                </button>

                                <button type="button"
                                        wire:click="quickFill('client')"
                                        class="p-2.5 rounded-xl border border-slate-200 bg-slate-50 hover:bg-slate-100 text-left transition group cursor-pointer">
                                    <div class="flex items-center justify-between">
                                        <span class="text-[11px] font-extrabold text-sb-dark uppercase">Perfil Cliente</span>
                                        <x-icon name="qr-code" class="w-3.5 h-3.5 text-sb-dark" />
                                    </div>
                                    <p class="text-[11px] text-slate-600 font-mono truncate mt-0.5">cliente@cardapio.com</p>
                                    <p class="text-[10px] text-slate-400">Senha: cliente123</p>
                                </button>

                                <button type="button"
                                        wire:click="quickFill('kitchen1')"
                                        class="p-2.5 rounded-xl border border-orange-200 bg-orange-50/70 hover:bg-orange-100/70 text-left transition group cursor-pointer">
                                    <div class="flex items-center justify-between">
                                        <span class="text-[11px] font-extrabold text-orange-700 uppercase">Cozinha 1</span>
                                        <x-icon name="utensils" class="w-3.5 h-3.5 text-orange-700" />
                                    </div>
                                    <p class="text-[11px] text-slate-600 font-mono truncate mt-0.5">cozinha1@cardapio.com</p>
                                    <p class="text-[10px] text-slate-400">Senha: cozinha123</p>
                                </button>

                                <button type="button"
                                        wire:click="quickFill('kitchen2')"
                                        class="p-2.5 rounded-xl border border-orange-200 bg-orange-50/70 hover:bg-orange-100/70 text-left transition group cursor-pointer">
                                    <div class="flex items-center justify-between">
                                        <span class="text-[11px] font-extrabold text-orange-700 uppercase">Cozinha 2</span>
                                        <x-icon name="utensils" class="w-3.5 h-3.5 text-orange-700" />
                                    </div>
                                    <p class="text-[11px] text-slate-600 font-mono truncate mt-0.5">cozinha2@cardapio.com</p>
                                    <p class="text-[10px] text-slate-400">Senha: cozinha123</p>
                                </button>

                                <button type="button"
                                        wire:click="quickFill('waiter1')"
                                        class="p-2.5 rounded-xl border border-sky-200 bg-sky-50/70 hover:bg-sky-100/70 text-left transition group cursor-pointer">
                                    <div class="flex items-center justify-between">
                                        <span class="text-[11px] font-extrabold text-sky-700 uppercase">Garçom 1</span>
                                        <x-icon name="concierge-bell" class="w-3.5 h-3.5 text-sky-700" />
                                    </div>
                                    <p class="text-[11px] text-slate-600 font-mono truncate mt-0.5">garcom1@cardapio.com</p>
                                    <p class="text-[10px] text-slate-400">Senha: garcom123</p>
                                </button>

                                <button type="button"
                                        wire:click="quickFill('waiter2')"
                                        class="p-2.5 rounded-xl border border-sky-200 bg-sky-50/70 hover:bg-sky-100/70 text-left transition group cursor-pointer">
                                    <div class="flex items-center justify-between">
                                        <span class="text-[11px] font-extrabold text-sky-700 uppercase">Garçom 2</span>
                                        <x-icon name="concierge-bell" class="w-3.5 h-3.5 text-sky-700" />
                                    </div>
                                    <p class="text-[11px] text-slate-600 font-mono truncate mt-0.5">garcom2@cardapio.com</p>
                                    <p class="text-[10px] text-slate-400">Senha: garcom123</p>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-sb-dark text-emerald-100/70 py-6 px-4 border-t border-white/10 mt-12">
        <div class="max-w-7xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-4 text-xs">
            <div class="flex items-center gap-2.5">
                <span class="font-display font-extrabold text-white text-base tracking-tight">CARDAPIO</span>
                <span>•</span>
                <span>SaaS de Gestão Gastronômica & Mesas com QR Code (Laravel + Livewire 3)</span>
            </div>
            <div>
                Tema Esmeralda inspirado na identidade Starbucks Reserve
            </div>
        </div>
    </footer>
</div>

