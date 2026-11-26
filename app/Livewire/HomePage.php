<?php

namespace App\Livewire;

use App\Models\DiningTable;
use App\Models\Dish;
use App\Models\Notice;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('CARDAPIO • SaaS de Cardápio Digital & Mesas QR Code')]
class HomePage extends Component
{
    public string $authMode = 'login'; // 'login' | 'register'
    public string $email = '';
    public string $password = '';
    public string $name = '';
    public bool $remember = true;

    public function switchMode(string $mode): void
    {
        $this->authMode = $mode;
        $this->resetValidation();
    }

    public function quickFill(string $role): void
    {
        $this->authMode = 'login';
        $credentials = [
            'admin' => ['admin@cardapio.com', 'admin123', 'Administrador', 'Clique em "Acessar Plataforma" para entrar no painel completo.'],
            'client' => ['cliente@cardapio.com', 'cliente123', 'Cliente', 'Clique em "Acessar Plataforma" para reservar mesa e pedir.'],
            'kitchen1' => ['cozinha1@cardapio.com', 'cozinha123', 'Cozinha 1', 'Clique em "Acessar Plataforma" para gerenciar preparo e mesas.'],
            'kitchen2' => ['cozinha2@cardapio.com', 'cozinha123', 'Cozinha 2', 'Clique em "Acessar Plataforma" para gerenciar preparo e mesas.'],
            'waiter1' => ['garcom1@cardapio.com', 'garcom123', 'Garçom 1', 'Clique em "Acessar Plataforma" para visualizar entregas da cozinha.'],
            'waiter2' => ['garcom2@cardapio.com', 'garcom123', 'Garçom 2', 'Clique em "Acessar Plataforma" para visualizar entregas da cozinha.'],
        ];

        $selected = $credentials[$role] ?? $credentials['client'];
        $this->email = $selected[0];
        $this->password = $selected[1];

        $this->dispatch('toast', [
            'type' => 'info',
            'title' => "Credenciais de {$selected[2]} preenchidas!",
            'message' => $selected[3],
        ]);
    }

    public function authenticate()
    {
        if ($this->authMode === 'login') {
            $this->validate([
                'email' => 'required|email',
                'password' => 'required|min:4',
            ], [
                'email.required' => 'Informe seu e-mail de acesso.',
                'email.email' => 'Digite um formato de e-mail válido.',
                'password.required' => 'Informe sua senha.',
                'password.min' => 'A senha deve ter pelo menos 4 caracteres.',
            ]);

            if (Auth::attempt(['email' => trim($this->email), 'password' => $this->password], $this->remember)) {
                session()->regenerate();
                $user = Auth::user();
                $welcomeMessage = match ($user->role) {
                    'admin' => 'Painel Administrativo carregado com controle total do SaaS.',
                    'kitchen' => 'Painel da Cozinha carregado: acompanhe pedidos, mesas e garçons.',
                    'waiter' => 'Painel do Garçom carregado: veja os pedidos prontos para entrega.',
                    default => 'Escolha sua mesa com QR Code para iniciar seu pedido.',
                };

                session()->flash('toast', [
                    'type' => 'success',
                    'title' => 'Bem-vindo(a), ' . $user->name . '!',
                    'message' => $welcomeMessage,
                ]);

                return $this->redirect(route('painel'), navigate: true);
            }

            $this->dispatch('toast', [
                'type' => 'error',
                'title' => 'Credenciais inválidas',
                'message' => 'Verifique seu e-mail e senha ou use o acesso rápido de demonstração.',
            ]);
            return;
        }

        // Cadastro de nova conta (entra como Cliente por padrão)
        $this->validate([
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:4',
        ], [
            'email.required' => 'O e-mail é obrigatório para criar sua conta.',
            'email.email' => 'Informe um e-mail válido.',
            'email.unique' => 'Este e-mail já está cadastrado. Tente fazer login.',
            'password.required' => 'Crie uma senha para sua conta.',
            'password.min' => 'A senha precisa ter no mínimo 4 caracteres.',
        ]);

        $generatedName = trim($this->name) !== ''
            ? trim($this->name)
            : Str::headline(explode('@', $this->email)[0]);

        $user = User::create([
            'name' => $generatedName,
            'email' => trim($this->email),
            'password' => Hash::make($this->password),
            'role' => 'client',
        ]);

        Auth::login($user, true);
        session()->regenerate();

        session()->flash('toast', [
            'type' => 'success',
            'title' => 'Conta criada com sucesso!',
            'message' => 'Bem-vindo ao CARDAPIO! Agora você já pode reservar sua mesa e fazer pedidos.',
        ]);

        return $this->redirect(route('painel'), navigate: true);
    }

    public function render()
    {
        return view('livewire.home-page', [
            'featuredDishes' => Dish::with('category')->where('available', true)->where('featured', true)->take(3)->get(),
            'availableTablesCount' => DiningTable::where('status', 'available')->count(),
            'totalTablesCount' => DiningTable::count(),
            'activeNotices' => Notice::where('is_active', true)->latest()->take(2)->get(),
        ]);
    }
}

