<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\DiningTable;
use App\Models\DiningTablePhoto;
use App\Models\Dish;
use App\Models\KitchenSupplyAlert;
use App\Models\Notice;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderWaiterDecline;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('CARDAPIO • Painel Administrativo & Reserva de Mesas')]
class AdminPanel extends Component
{
    // Controle de navegação com transição de tela
    public string $activeTab = 'overview'; // Admin tabs: overview, dishes, categories, tables, notices, orders, users, client_view
    public string $clientTab = 'reserve_table'; // Client tabs: reserve_table, menu, my_orders

    // Filtros do Cardápio (Cliente & Admin)
    public ?int $selectedCategoryId = null;
    public string $searchDish = '';

    // Modal de QR Code em destaque (Admin ou Cliente)
    public ?int $qrModalTableId = null;

    // ==========================================
    // ESTADO DO CLIENTE: RESERVA DE MESA & CARRINHO
    // ==========================================
    public int $reservationGuests = 2;
    public string $reservationNotes = '';
    public array $cart = []; // [dish_id => ['dish_id', 'name', 'price', 'quantity', 'observation', 'image_url']]
    public string $orderNotes = '';
    public string $paymentMethod = 'PIX';
    public int $splitPeople = 2;

    // ==========================================
    // ESTADO DO ADMIN: CRUD DE PRATOS (DISHES)
    // ==========================================
    public ?int $editingDishId = null;
    public string $dishName = '';
    public ?int $dishCategoryId = null;
    public string $dishPrice = '';
    public int $dishPrepTime = 15;
    public string $dishDescription = '';
    public string $dishImageUrl = '';
    public string $dishTags = '';
    public bool $dishFeatured = false;
    public bool $dishAvailable = true;

    // ==========================================
    // ESTADO DO ADMIN: CRUD DE CATEGORIAS
    // ==========================================
    public ?int $editingCategoryId = null;
    public string $categoryName = '';
    public string $categoryIcon = 'coffee';
    public string $categoryDescription = '';
    public bool $categoryActive = true;

    // ==========================================
    // ESTADO DO ADMIN: CRUD DE MESAS (DINING TABLES)
    // ==========================================
    public ?int $editingTableId = null;
    public int $tableNumber = 1;
    public string $tableName = '';
    public int $tableCapacity = 4;
    public string $tableLocation = 'Setor A - Salão Principal';
    public string $tableLocationReference = '';
    public string $tableStatus = 'available';

    // ==========================================
    // ESTADO DO ADMIN: CRUD DE FOTOS DAS MESAS
    // ==========================================
    public ?int $photoTableId = null;
    public ?int $editingPhotoId = null;
    public string $photoUrl = '';
    public string $photoCaption = '';

    // ==========================================
    // ESTADO DO ADMIN: CRUD DE AVISOS (NOTICES)
    // ==========================================
    public ?int $editingNoticeId = null;
    public string $noticeTitle = '';
    public string $noticeContent = '';
    public string $noticeType = 'promo';
    public bool $noticeIsActive = true;

    // ==========================================
    // ESTADO DA COZINHA: ALERTA DE UTENSÍLIOS EM FALTA
    // ==========================================
    public string $supplyItemName = '';
    public string $supplyNotes = '';
    public ?int $supplyOrderId = null;

    public function mount(): void
    {
        $user = Auth::user();
        if (!$user) {
            $this->redirect(route('home'), navigate: true);
            return;
        }

        $firstCategory = Category::first();
        $this->dishCategoryId = $firstCategory?->id;
        $this->tableNumber = (int) (DiningTable::max('number') ?? 0) + 1;

        if ($user->isKitchen()) {
            $this->activeTab = 'kitchen_view';
        } elseif ($user->isWaiter()) {
            $this->activeTab = 'waiter_view';
        } elseif (!$user->isAdmin()) {
            $this->activeTab = 'client_view';
            // Se o cliente já tiver mesa reservada, abre direto no cardápio ou mantém na reserva
            if ($user->reservedTable) {
                $this->reservationGuests = $user->reservedTable->guests_count ?? 2;
            }
        }
    }

    public function switchTab(string $tab): void
    {
        $user = Auth::user();
        if (!$user->isAdmin()) {
            $allowedTab = match ($user->role) {
                'kitchen' => 'kitchen_view',
                'waiter' => 'waiter_view',
                default => 'client_view',
            };
            if ($tab !== $allowedTab) {
                $this->dispatch('toast', [
                    'type' => 'error',
                    'title' => 'Acesso restrito ao Administrador',
                    'message' => 'Seu perfil é de ' . $user->roleLabel() . '.',
                ]);
                return;
            }
        }
        $this->activeTab = $tab;
    }

    public function switchClientTab(string $tab): void
    {
        $this->clientTab = $tab;
    }

    public function openQrModal(int $tableId): void
    {
        $this->qrModalTableId = $tableId;
    }

    public function closeQrModal(): void
    {
        $this->qrModalTableId = null;
    }

    public function logout()
    {
        Auth::logout();
        session()->invalidate();
        session()->regenerateToken();

        session()->flash('toast', [
            'type' => 'info',
            'title' => 'Sessão encerrada',
            'message' => 'Você saiu da sua conta com segurança.',
        ]);

        return $this->redirect(route('home'), navigate: true);
    }

    // =========================================================================
    // FUNÇÕES DO CLIENTE: RESERVAR MESA COM QR CODE, CHAMAR GARÇOM E PEDIR
    // =========================================================================

    public function reserveTable(int $tableId): void
    {
        $user = Auth::user();
        $table = DiningTable::findOrFail($tableId);

        if ($table->status !== 'available' && $table->reserved_by_user_id !== $user->id) {
            $this->dispatch('toast', [
                'type' => 'error',
                'title' => 'Mesa indisponível',
                'message' => 'Esta mesa já está reservada ou ocupada por outro cliente.',
            ]);
            return;
        }

        // Libera mesa anterior do usuário, se houver
        DiningTable::where('reserved_by_user_id', $user->id)
            ->where('id', '!=', $table->id)
            ->update([
                'status' => 'available',
                'reserved_by_user_id' => null,
                'reserved_at' => null,
                'guests_count' => null,
                'reservation_notes' => null,
            ]);

        $guests = max(1, min($this->reservationGuests, $table->capacity + 2));

        $table->update([
            'status' => 'reserved',
            'reserved_by_user_id' => $user->id,
            'reserved_at' => now(),
            'guests_count' => $guests,
            'reservation_notes' => trim($this->reservationNotes) ?: 'Reserva via App CARDAPIO',
        ]);

        $this->splitPeople = $guests;

        $this->dispatch('toast', [
            'type' => 'success',
            'title' => "Mesa #{$table->number} reservada com sucesso!",
            'message' => "QR Code gerado para os garçons localizarem você em: {$table->location}.",
        ]);
    }

    public function releaseMyTable(): void
    {
        $user = Auth::user();
        $table = DiningTable::where('reserved_by_user_id', $user->id)->first();

        if ($table) {
            $table->update([
                'status' => 'available',
                'reserved_by_user_id' => null,
                'reserved_at' => null,
                'guests_count' => null,
                'reservation_notes' => null,
            ]);

            $this->dispatch('toast', [
                'type' => 'info',
                'title' => "Mesa #{$table->number} liberada",
                'message' => 'Você pode reservar outra mesa quando desejar.',
            ]);
        }
    }

    public function callWaiter(): void
    {
        $user = Auth::user();
        $table = DiningTable::where('reserved_by_user_id', $user->id)->first();

        if (!$table) {
            $this->dispatch('toast', [
                'type' => 'warning',
                'title' => 'Reserve uma mesa primeiro!',
                'message' => 'Para o garçom saber sua localização, selecione uma mesa antes.',
            ]);
            $this->clientTab = 'reserve_table';
            return;
        }

        // Marca chamado de garçom no último pedido ativo ou cria registro de chamado
        $latestOrder = Order::where('dining_table_id', $table->id)
            ->whereIn('status', ['pending', 'preparing', 'ready'])
            ->latest()
            ->first();

        if ($latestOrder) {
            $latestOrder->update(['waiter_called' => true]);
        } else {
            $table->update([
                'reservation_notes' => '🔔 GARÇOM SOLICITADO NA MESA às ' . now()->format('H:i'),
            ]);
        }

        $this->dispatch('toast', [
            'type' => 'success',
            'title' => "Garçom acionado para a Mesa #{$table->number}!",
            'message' => "Localizador QR enviado: {$table->location}. Um garçom já está a caminho.",
        ]);
    }

    public function addToCart(int $dishId): void
    {
        $user = Auth::user();
        $reservedTable = DiningTable::where('reserved_by_user_id', $user->id)->first();

        if (!$reservedTable) {
            $this->dispatch('toast', [
                'type' => 'warning',
                'title' => 'Reserve sua mesa antes de pedir!',
                'message' => 'Redirecionamos você para escolher sua mesa com QR Code.',
            ]);
            $this->clientTab = 'reserve_table';
            return;
        }

        $dish = Dish::findOrFail($dishId);
        if (!$dish->available) {
            $this->dispatch('toast', [
                'type' => 'error',
                'title' => 'Prato indisponível no momento',
                'message' => 'Escolha outra opção deliciosa do nosso cardápio.',
            ]);
            return;
        }

        if (isset($this->cart[$dishId])) {
            $this->cart[$dishId]['quantity']++;
        } else {
            $this->cart[$dishId] = [
                'dish_id' => $dish->id,
                'name' => $dish->name,
                'price' => (float) $dish->price,
                'quantity' => 1,
                'observation' => '',
                'image_url' => $dish->image_url,
            ];
        }

        $this->dispatch('toast', [
            'type' => 'success',
            'title' => "{$dish->name} adicionado!",
            'message' => "Vinculado à sua Mesa #{$reservedTable->number}.",
        ]);
    }

    public function updateCartQty(int $dishId, int $delta): void
    {
        if (!isset($this->cart[$dishId])) {
            return;
        }

        $this->cart[$dishId]['quantity'] += $delta;
        if ($this->cart[$dishId]['quantity'] <= 0) {
            unset($this->cart[$dishId]);
            $this->dispatch('toast', [
                'type' => 'info',
                'title' => 'Item removido do pedido',
                'message' => 'Sua bandeja foi atualizada.',
            ]);
        }
    }

    public function getCartTotalProperty(): float
    {
        return collect($this->cart)->sum(fn ($item) => $item['price'] * $item['quantity']);
    }

    public function placeOrder(): void
    {
        $user = Auth::user();
        $table = DiningTable::where('reserved_by_user_id', $user->id)->first();

        if (!$table) {
            $this->dispatch('toast', [
                'type' => 'warning',
                'title' => 'Mesa não reservada!',
                'message' => 'Reserve uma mesa com QR Code antes de enviar o pedido para a cozinha.',
            ]);
            $this->clientTab = 'reserve_table';
            return;
        }

        if (empty($this->cart)) {
            $this->dispatch('toast', [
                'type' => 'error',
                'title' => 'Sua bandeja está vazia',
                'message' => 'Adicione pelo menos um prato ou bebida do cardápio.',
            ]);
            return;
        }

        $order = Order::create([
            'user_id' => $user->id,
            'dining_table_id' => $table->id,
            'status' => 'pending',
            'total' => $this->cartTotal,
            'notes' => trim($this->orderNotes) ?: null,
            'payment_method' => $this->paymentMethod,
            'waiter_called' => false,
        ]);

        foreach ($this->cart as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'dish_id' => $item['dish_id'],
                'quantity' => $item['quantity'],
                'unit_price' => $item['price'],
                'observation' => $item['observation'] ?: null,
            ]);
        }

        $table->update(['status' => 'occupied']);

        $this->cart = [];
        $this->orderNotes = '';
        $this->clientTab = 'my_orders';

        $this->dispatch('toast', [
            'type' => 'success',
            'title' => "Pedido #{$order->id} enviado para a cozinha!",
            'message' => "O garçom levará até a Mesa #{$table->number} ({$table->location}) usando o QR Code.",
        ]);
    }

    // =========================================================================
    // FUNÇÕES DO ADMIN: CRUD COMPLETO DE PRATOS (DISHES)
    // =========================================================================

    public function saveDish(): void
    {
        $this->validate([
            'dishName' => 'required|min:2',
            'dishCategoryId' => 'required|exists:categories,id',
            'dishPrice' => 'required|numeric|min:0.5',
            'dishPrepTime' => 'required|integer|min:1',
            'dishDescription' => 'required|min:5',
        ], [
            'dishName.required' => 'Informe o nome do prato ou bebida.',
            'dishPrice.required' => 'Informe o preço em reais.',
            'dishDescription.required' => 'Descreva os ingredientes ou detalhes do prato.',
        ]);

        $data = [
            'category_id' => $this->dishCategoryId,
            'name' => trim($this->dishName),
            'description' => trim($this->dishDescription),
            'price' => (float) str_replace(',', '.', $this->dishPrice),
            'prep_time' => $this->dishPrepTime,
            'image_url' => trim($this->dishImageUrl) ?: 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=600&q=80',
            'tags' => trim($this->dishTags) ?: 'Artesanal',
            'featured' => $this->dishFeatured,
            'available' => $this->dishAvailable,
        ];

        if ($this->editingDishId) {
            $dish = Dish::findOrFail($this->editingDishId);
            $dish->update($data);
            $this->dispatch('toast', [
                'type' => 'success',
                'title' => 'Prato atualizado!',
                'message' => "{$dish->name} foi atualizado no cardápio digital.",
            ]);
        } else {
            $dish = Dish::create($data);
            $this->dispatch('toast', [
                'type' => 'success',
                'title' => 'Novo prato cadastrado!',
                'message' => "{$dish->name} já está disponível no cardápio.",
            ]);
        }

        $this->resetDishForm();
    }

    public function editDish(int $id): void
    {
        $dish = Dish::findOrFail($id);
        $this->editingDishId = $dish->id;
        $this->dishName = $dish->name;
        $this->dishCategoryId = $dish->category_id;
        $this->dishPrice = (string) $dish->price;
        $this->dishPrepTime = $dish->prep_time;
        $this->dishDescription = $dish->description;
        $this->dishImageUrl = (string) $dish->image_url;
        $this->dishTags = (string) $dish->tags;
        $this->dishFeatured = (bool) $dish->featured;
        $this->dishAvailable = (bool) $dish->available;

        $this->dispatch('toast', [
            'type' => 'info',
            'title' => "Editando: {$dish->name}",
            'message' => 'Altere os dados no formulário e clique em Salvar.',
        ]);
    }

    public function resetDishForm(): void
    {
        $this->editingDishId = null;
        $this->dishName = '';
        $this->dishPrice = '';
        $this->dishPrepTime = 15;
        $this->dishDescription = '';
        $this->dishImageUrl = '';
        $this->dishTags = '';
        $this->dishFeatured = false;
        $this->dishAvailable = true;
    }

    public function toggleDishAvailable(int $id): void
    {
        $dish = Dish::findOrFail($id);
        $dish->update(['available' => !$dish->available]);
        $this->dispatch('toast', [
            'type' => $dish->available ? 'success' : 'warning',
            'title' => $dish->available ? 'Prato ativado!' : 'Prato pausado',
            'message' => "{$dish->name} está " . ($dish->available ? 'disponível para pedidos.' : 'temporariamente indisponível.'),
        ]);
    }

    public function toggleDishFeatured(int $id): void
    {
        $dish = Dish::findOrFail($id);
        $dish->update(['featured' => !$dish->featured]);
        $this->dispatch('toast', [
            'type' => 'info',
            'title' => 'Destaque atualizado',
            'message' => "{$dish->name} foi " . ($dish->featured ? 'adicionado aos destaques da Home.' : 'removido dos destaques.'),
        ]);
    }

    public function deleteDish(int $id): void
    {
        $dish = Dish::findOrFail($id);
        $name = $dish->name;
        $dish->delete();
        $this->dispatch('toast', [
            'type' => 'error',
            'title' => 'Prato excluído',
            'message' => "{$name} foi removido do cardápio.",
        ]);
    }

    // =========================================================================
    // FUNÇÕES DO ADMIN: CRUD COMPLETO DE CATEGORIAS
    // =========================================================================

    public function saveCategory(): void
    {
        $this->validate([
            'categoryName' => 'required|min:2',
            'categoryIcon' => 'required',
        ]);

        $data = [
            'name' => trim($this->categoryName),
            'slug' => Str::slug($this->categoryName) . '-' . substr(uniqid(), -3),
            'icon' => $this->categoryIcon,
            'description' => trim($this->categoryDescription),
            'active' => $this->categoryActive,
        ];

        if ($this->editingCategoryId) {
            $cat = Category::findOrFail($this->editingCategoryId);
            unset($data['slug']);
            $cat->update($data);
            $this->dispatch('toast', [
                'type' => 'success',
                'title' => 'Categoria atualizada!',
                'message' => "Categoria {$cat->name} salva com sucesso.",
            ]);
        } else {
            $cat = Category::create($data);
            $this->dispatch('toast', [
                'type' => 'success',
                'title' => 'Nova categoria criada!',
                'message' => "Categoria {$cat->name} adicionada ao cardápio.",
            ]);
        }

        $this->resetCategoryForm();
    }

    public function editCategory(int $id): void
    {
        $cat = Category::findOrFail($id);
        $this->editingCategoryId = $cat->id;
        $this->categoryName = $cat->name;
        $this->categoryIcon = $cat->icon;
        $this->categoryDescription = (string) $cat->description;
        $this->categoryActive = (bool) $cat->active;
    }

    public function resetCategoryForm(): void
    {
        $this->editingCategoryId = null;
        $this->categoryName = '';
        $this->categoryIcon = 'coffee';
        $this->categoryDescription = '';
        $this->categoryActive = true;
    }

    public function deleteCategory(int $id): void
    {
        $cat = Category::findOrFail($id);
        $name = $cat->name;
        $cat->delete();
        $this->dispatch('toast', [
            'type' => 'error',
            'title' => 'Categoria removida',
            'message' => "A categoria {$name} e seus itens foram removidos.",
        ]);
    }

    // =========================================================================
    // FUNÇÕES DO ADMIN: CRUD COMPLETO DE MESAS & QR CODES
    // =========================================================================

    public function saveTable(): void
    {
        $this->validate([
            'tableNumber' => 'required|integer|min:1',
            'tableName' => 'required|min:2',
            'tableCapacity' => 'required|integer|min:1|max:24',
            'tableLocation' => 'required|min:3',
        ]);

        $qrToken = 'QR-CARDAPIO-M' . str_pad((string) $this->tableNumber, 2, '0', STR_PAD_LEFT) . '-' . strtoupper(Str::random(4));

        if ($this->editingTableId) {
            $table = DiningTable::findOrFail($this->editingTableId);
            $table->update([
                'number' => $this->tableNumber,
                'name' => trim($this->tableName),
                'capacity' => $this->tableCapacity,
                'location' => trim($this->tableLocation),
                'location_reference' => trim($this->tableLocationReference) ?: null,
                'status' => $this->tableStatus,
            ]);
            $this->dispatch('toast', [
                'type' => 'success',
                'title' => "Mesa #{$table->number} atualizada!",
                'message' => "Localização, referências e QR Code sincronizados.",
            ]);
        } else {
            $table = DiningTable::create([
                'number' => $this->tableNumber,
                'name' => trim($this->tableName),
                'capacity' => $this->tableCapacity,
                'location' => trim($this->tableLocation),
                'location_reference' => trim($this->tableLocationReference) ?: null,
                'qr_token' => $qrToken,
                'status' => $this->tableStatus,
            ]);
            $this->dispatch('toast', [
                'type' => 'success',
                'title' => "Mesa #{$table->number} criada com QR Code!",
                'message' => "Token {$qrToken} gerado para localização dos clientes e garçons.",
            ]);
        }

        $this->resetTableForm();
    }

    public function editTable(int $id): void
    {
        $t = DiningTable::findOrFail($id);
        $this->editingTableId = $t->id;
        $this->tableNumber = $t->number;
        $this->tableName = $t->name;
        $this->tableCapacity = $t->capacity;
        $this->tableLocation = $t->location;
        $this->tableLocationReference = (string) $t->location_reference;
        $this->tableStatus = $t->status;
    }

    public function resetTableForm(): void
    {
        $this->editingTableId = null;
        $this->tableNumber = (int) (DiningTable::max('number') ?? 0) + 1;
        $this->tableName = '';
        $this->tableCapacity = 4;
        $this->tableLocation = 'Setor A - Salão Principal';
        $this->tableLocationReference = '';
        $this->tableStatus = 'available';
    }

    // =========================================================================
    // FUNÇÕES DO ADMIN: CRUD DE FOTOS & REFERÊNCIAS DA MESA
    // =========================================================================

    public function selectTableForPhotos(int $tableId): void
    {
        if (!Auth::user()->isAdmin()) {
            return;
        }
        $this->photoTableId = $tableId;
        $this->resetPhotoForm();
    }

    public function closePhotoManager(): void
    {
        $this->photoTableId = null;
        $this->resetPhotoForm();
    }

    public function saveTablePhoto(): void
    {
        if (!Auth::user()->isAdmin() || !$this->photoTableId) {
            return;
        }

        $this->validate([
            'photoUrl' => 'required|url|max:1000',
            'photoCaption' => 'nullable|string|max:255',
        ], [
            'photoUrl.required' => 'Informe a URL da foto do local da mesa.',
            'photoUrl.url' => 'Informe uma URL válida (começando com http:// ou https://).',
        ]);

        if ($this->editingPhotoId) {
            $photo = DiningTablePhoto::findOrFail($this->editingPhotoId);
            $photo->update([
                'photo_url' => trim($this->photoUrl),
                'caption' => trim($this->photoCaption) ?: null,
            ]);
            $this->dispatch('toast', [
                'type' => 'success',
                'title' => 'Foto atualizada!',
                'message' => 'A foto e referência da mesa foram atualizadas.',
            ]);
        } else {
            DiningTablePhoto::create([
                'dining_table_id' => $this->photoTableId,
                'photo_url' => trim($this->photoUrl),
                'caption' => trim($this->photoCaption) ?: null,
            ]);
            $this->dispatch('toast', [
                'type' => 'success',
                'title' => 'Foto adicionada à mesa!',
                'message' => 'Já está visível na página externa do QR Code.',
            ]);
        }

        $this->resetPhotoForm();
    }

    public function editTablePhoto(int $photoId): void
    {
        if (!Auth::user()->isAdmin()) {
            return;
        }
        $photo = DiningTablePhoto::findOrFail($photoId);
        $this->photoTableId = $photo->dining_table_id;
        $this->editingPhotoId = $photo->id;
        $this->photoUrl = $photo->photo_url;
        $this->photoCaption = (string) $photo->caption;
    }

    public function deleteTablePhoto(int $photoId): void
    {
        if (!Auth::user()->isAdmin()) {
            return;
        }
        $photo = DiningTablePhoto::findOrFail($photoId);
        $photo->delete();
        if ($this->editingPhotoId === $photoId) {
            $this->resetPhotoForm();
        }
        $this->dispatch('toast', [
            'type' => 'info',
            'title' => 'Foto removida',
            'message' => 'A foto foi excluída da galeria da mesa.',
        ]);
    }

    public function resetPhotoForm(): void
    {
        $this->editingPhotoId = null;
        $this->photoUrl = '';
        $this->photoCaption = '';
    }

    public function forceReleaseTable(int $id): void
    {
        $t = DiningTable::findOrFail($id);
        $t->update([
            'status' => 'available',
            'reserved_by_user_id' => null,
            'reserved_at' => null,
            'guests_count' => null,
            'reservation_notes' => null,
        ]);
        $this->dispatch('toast', [
            'type' => 'info',
            'title' => "Mesa #{$t->number} liberada pelo Admin",
            'message' => 'A mesa está novamente livre para novas reservas.',
        ]);
    }

    public function deleteTable(int $id): void
    {
        $t = DiningTable::findOrFail($id);
        $num = $t->number;
        $t->delete();
        $this->dispatch('toast', [
            'type' => 'error',
            'title' => "Mesa #{$num} excluída",
            'message' => 'A mesa e seu QR Code foram removidos.',
        ]);
    }

    // =========================================================================
    // FUNÇÕES DO ADMIN: CRUD COMPLETO DE AVISOS (NOTICES)
    // =========================================================================

    public function saveNotice(): void
    {
        $this->validate([
            'noticeTitle' => 'required|min:3',
            'noticeContent' => 'required|min:5',
            'noticeType' => 'required|in:promo,info,warning,highlight',
        ]);

        $data = [
            'title' => trim($this->noticeTitle),
            'content' => trim($this->noticeContent),
            'type' => $this->noticeType,
            'is_active' => $this->noticeIsActive,
        ];

        if ($this->editingNoticeId) {
            $n = Notice::findOrFail($this->editingNoticeId);
            $n->update($data);
            $this->dispatch('toast', [
                'type' => 'success',
                'title' => 'Aviso atualizado!',
                'message' => 'O mural de comunicados foi atualizado em tempo real.',
            ]);
        } else {
            Notice::create($data);
            $this->dispatch('toast', [
                'type' => 'success',
                'title' => 'Novo aviso publicado!',
                'message' => 'Clientes já visualizam este aviso na Home e no Cardápio.',
            ]);
        }

        $this->resetNoticeForm();
    }

    public function editNotice(int $id): void
    {
        $n = Notice::findOrFail($id);
        $this->editingNoticeId = $n->id;
        $this->noticeTitle = $n->title;
        $this->noticeContent = $n->content;
        $this->noticeType = $n->type;
        $this->noticeIsActive = (bool) $n->is_active;
    }

    public function resetNoticeForm(): void
    {
        $this->editingNoticeId = null;
        $this->noticeTitle = '';
        $this->noticeContent = '';
        $this->noticeType = 'promo';
        $this->noticeIsActive = true;
    }

    public function toggleNotice(int $id): void
    {
        $n = Notice::findOrFail($id);
        $n->update(['is_active' => !$n->is_active]);
        $this->dispatch('toast', [
            'type' => 'info',
            'title' => $n->is_active ? 'Aviso ativado' : 'Aviso ocultado',
            'message' => $n->title,
        ]);
    }

    public function deleteNotice(int $id): void
    {
        $n = Notice::findOrFail($id);
        $n->delete();
        $this->dispatch('toast', [
            'type' => 'error',
            'title' => 'Aviso excluído',
            'message' => 'O comunicado foi removido do mural.',
        ]);
    }

    // =========================================================================
    // FUNÇÕES DO ADMIN: GESTÃO DE PEDIDOS & GARÇOM
    // =========================================================================

    public function updateOrderStatus(int $orderId, string $status): void
    {
        $order = Order::with('diningTable')->findOrFail($orderId);
        $order->update([
            'status' => $status,
            'waiter_called' => $status === 'delivered' ? false : $order->waiter_called,
        ]);

        $labels = [
            'pending' => 'Pendente',
            'preparing' => 'Em Preparo na Cozinha',
            'ready' => 'Pronto! Garçom levando até a Mesa',
            'delivered' => 'Entregue na Mesa',
            'cancelled' => 'Cancelado',
        ];

        $this->dispatch('toast', [
            'type' => $status === 'cancelled' ? 'error' : 'success',
            'title' => "Pedido #{$order->id}: " . ($labels[$status] ?? $status),
            'message' => "Mesa #{$order->diningTable->number} ({$order->diningTable->location})",
        ]);
    }

    public function resolveWaiterCall(int $orderId): void
    {
        $order = Order::with('diningTable')->findOrFail($orderId);
        $order->update(['waiter_called' => false]);
        $this->dispatch('toast', [
            'type' => 'success',
            'title' => "Chamado atendido na Mesa #{$order->diningTable->number}",
            'message' => 'O alerta de garçom foi marcado como resolvido.',
        ]);
    }

    // =========================================================================
    // FUNÇÕES DA COZINHA: PEDIDOS, MESAS, GARÇONS & UTENSÍLIOS EM FALTA
    // =========================================================================

    public function startPreparingOrder(int $orderId): void
    {
        $user = Auth::user();
        if (!$user->isKitchen() && !$user->isAdmin()) {
            return;
        }

        $order = Order::with('diningTable')->findOrFail($orderId);
        $order->update(['status' => 'preparing']);

        $this->dispatch('toast', [
            'type' => 'info',
            'title' => "Pedido #{$order->id} em preparo!",
            'message' => "Mesa #{$order->diningTable->number} ({$order->diningTable->location})",
        ]);
    }

    public function notifyOrderReadyForDelivery(int $orderId): void
    {
        $user = Auth::user();
        if (!$user->isKitchen() && !$user->isAdmin()) {
            return;
        }

        $order = Order::with(['diningTable', 'user'])->findOrFail($orderId);
        $order->update([
            'status' => 'ready',
            'delivery_notified' => true,
            'delivery_notified_at' => now(),
        ]);

        $availableWaiters = User::where('role', 'waiter')->where('is_available', true)->count();

        $this->dispatch('toast', [
            'type' => 'success',
            'title' => "Cliente e {$availableWaiters} garçom(ns) avisados!",
            'message' => "Pedido #{$order->id} da Mesa #{$order->diningTable->number} pronto para entrega.",
        ]);
    }

    public function sendSupplyAlert(): void
    {
        $user = Auth::user();
        if (!$user->isKitchen() && !$user->isAdmin()) {
            return;
        }

        $this->validate([
            'supplyItemName' => 'required|min:2|max:255',
        ], [
            'supplyItemName.required' => 'Informe qual utensílio ou material alimentar está em falta.',
            'supplyItemName.min' => 'Descreva melhor o utensílio em falta.',
        ]);

        KitchenSupplyAlert::create([
            'user_id' => $user->id,
            'order_id' => $this->supplyOrderId ?: null,
            'item_name' => trim($this->supplyItemName),
            'notes' => trim($this->supplyNotes) ?: null,
            'status' => 'pending',
        ]);

        $this->supplyItemName = '';
        $this->supplyNotes = '';
        $this->supplyOrderId = null;

        $this->dispatch('toast', [
            'type' => 'warning',
            'title' => 'Alerta de falta enviado ao Administrador!',
            'message' => 'O administrador foi notificado sobre os utensílios alimentares em falta.',
        ]);
    }

    public function resolveSupplyAlert(int $alertId): void
    {
        if (!Auth::user()->isAdmin()) {
            return;
        }

        $alert = KitchenSupplyAlert::findOrFail($alertId);
        $alert->update([
            'status' => 'resolved',
            'resolved_at' => now(),
        ]);

        $this->dispatch('toast', [
            'type' => 'success',
            'title' => 'Alerta resolvido!',
            'message' => "Reposição de \"{$alert->item_name}\" confirmada.",
        ]);
    }

    // =========================================================================
    // FUNÇÕES DO GARÇOM: DISPONIBILIDADE, RECUSAR ENTREGA & CONCLUIR ENTREGA
    // =========================================================================

    public function toggleWaiterAvailability(): void
    {
        $user = Auth::user();
        if (!$user->isWaiter() && !$user->isAdmin()) {
            return;
        }

        $user->update(['is_available' => !$user->is_available]);

        $this->dispatch('toast', [
            'type' => $user->is_available ? 'success' : 'warning',
            'title' => $user->is_available ? 'Você está Disponível' : 'Você está Indisponível',
            'message' => $user->is_available
                ? 'A cozinha agora contabiliza você para entregas nas mesas.'
                : 'A cozinha verá que você não está disponível no momento.',
        ]);
    }

    public function acceptDelivery(int $orderId): void
    {
        $user = Auth::user();
        if (!$user->isWaiter() && !$user->isAdmin()) {
            return;
        }

        if (!$user->is_available) {
            $this->dispatch('toast', [
                'type' => 'warning',
                'title' => 'Você está indisponível',
                'message' => 'Fique disponível primeiro para assumir entregas.',
            ]);
            return;
        }

        $order = Order::with('diningTable')->findOrFail($orderId);

        if ($order->waiter_id && $order->waiter_id !== $user->id) {
            $this->dispatch('toast', [
                'type' => 'warning',
                'title' => 'Pedido já assumido',
                'message' => 'Outro garçom já escolheu realizar esta entrega.',
            ]);
            return;
        }

        OrderWaiterDecline::where('order_id', $order->id)
            ->where('user_id', $user->id)
            ->delete();

        $order->update(['waiter_id' => $user->id]);

        $this->dispatch('toast', [
            'type' => 'success',
            'title' => "Você escolheu entregar o Pedido #{$order->id}!",
            'message' => "Leve até a Mesa #{$order->diningTable->number} ({$order->diningTable->location}) e clique em Concluir Entrega ao finalizar.",
        ]);
    }

    public function declineDelivery(int $orderId): void
    {
        $user = Auth::user();
        if (!$user->isWaiter() && !$user->isAdmin()) {
            return;
        }

        $order = Order::with('diningTable')->findOrFail($orderId);

        OrderWaiterDecline::updateOrCreate(
            ['order_id' => $order->id, 'user_id' => $user->id],
            ['reason' => 'Garçom indisponível para esta entrega']
        );

        if ($order->waiter_id === $user->id) {
            $order->update(['waiter_id' => null]);
        }

        $this->dispatch('toast', [
            'type' => 'info',
            'title' => "Indisponibilidade informada (Pedido #{$order->id})",
            'message' => "Mesa #{$order->diningTable->number} continua visível para outros garçons disponíveis.",
        ]);
    }

    public function undoDeclineDelivery(int $orderId): void
    {
        $user = Auth::user();
        OrderWaiterDecline::where('order_id', $orderId)
            ->where('user_id', $user->id)
            ->delete();

        $this->dispatch('toast', [
            'type' => 'success',
            'title' => 'Disponibilidade restaurada!',
            'message' => "Você pode realizar a entrega do Pedido #{$orderId} novamente.",
        ]);
    }

    public function completeDelivery(int $orderId): void
    {
        $user = Auth::user();
        if (!$user->isWaiter() && !$user->isAdmin()) {
            return;
        }

        $order = Order::with('diningTable')->findOrFail($orderId);
        $order->update([
            'status' => 'delivered',
            'waiter_id' => $user->id,
            'waiter_called' => false,
            'delivered_at' => now(),
        ]);

        OrderWaiterDecline::where('order_id', $order->id)
            ->where('user_id', $user->id)
            ->delete();

        $this->dispatch('toast', [
            'type' => 'success',
            'title' => "Entrega do Pedido #{$order->id} concluída!",
            'message' => "Entregue na Mesa #{$order->diningTable->number} por {$user->name}.",
        ]);
    }

    // =========================================================================
    // FUNÇÕES DO ADMIN: GESTÃO DE USUÁRIOS (ADMIN, COZINHA, GARÇOM E CLIENTE)
    // =========================================================================

    public function setUserRole(int $userId, string $role): void
    {
        if (!Auth::user()->isAdmin()) {
            return;
        }

        if (!in_array($role, ['admin', 'kitchen', 'waiter', 'client'], true)) {
            return;
        }

        if ($userId === Auth::id() && $role !== 'admin') {
            $this->dispatch('toast', [
                'type' => 'warning',
                'title' => 'Ação bloqueada',
                'message' => 'Você não pode remover seu próprio acesso de Administrador.',
            ]);
            return;
        }

        $u = User::findOrFail($userId);
        $u->update(['role' => $role]);

        $this->dispatch('toast', [
            'type' => 'success',
            'title' => 'Perfil atualizado!',
            'message' => "{$u->name} agora possui o perfil {$u->roleLabel()}.",
        ]);
    }

    public function toggleUserRole(int $userId): void
    {
        $u = User::findOrFail($userId);
        $this->setUserRole($userId, $u->role === 'admin' ? 'client' : 'admin');
    }

    public function deleteUser(int $userId): void
    {
        if ($userId === Auth::id()) {
            return;
        }
        $u = User::findOrFail($userId);
        $name = $u->name;
        $u->delete();
        $this->dispatch('toast', [
            'type' => 'error',
            'title' => 'Usuário removido',
            'message' => "A conta de {$name} foi excluída.",
        ]);
    }

    public function render()
    {
        $user = Auth::user();

        $dishesQuery = Dish::with('category')
            ->when($this->selectedCategoryId, fn ($q) => $q->where('category_id', $this->selectedCategoryId))
            ->when(trim($this->searchDish) !== '', fn ($q) => $q->where(function ($sub) {
                $term = '%' . trim($this->searchDish) . '%';
                $sub->where('name', 'like', $term)
                    ->orWhere('description', 'like', $term)
                    ->orWhere('tags', 'like', $term);
            }))
            ->latest();

        $myReservedTable = DiningTable::where('reserved_by_user_id', $user->id)->first();
        $qrModalTable = $this->qrModalTableId ? DiningTable::with(['reservedBy', 'photos'])->find($this->qrModalTableId) : null;
        $photoManagerTable = $this->photoTableId ? DiningTable::with('photos')->find($this->photoTableId) : null;

        $allOrders = Order::with(['user', 'diningTable', 'items.dish', 'waiter', 'waiterDeclines'])->latest()->get();
        $allWaiters = User::where('role', 'waiter')->orderBy('name')->get();
        $availableWaiters = $allWaiters->where('is_available', true)->values();
        $supplyAlerts = KitchenSupplyAlert::with(['user', 'order.diningTable'])->latest()->get();

        return view('livewire.admin-panel', [
            'user' => $user,
            'categories' => Category::withCount('dishes')->get(),
            'dishes' => $dishesQuery->get(),
            'allDishes' => Dish::with('category')->latest()->get(),
            'tables' => DiningTable::with(['reservedBy', 'photos', 'orders' => fn ($q) => $q->whereIn('status', ['pending', 'preparing', 'ready'])])->orderBy('number')->get(),
            'photoManagerTable' => $photoManagerTable,
            'notices' => Notice::latest()->get(),
            'activeNotices' => Notice::where('is_active', true)->latest()->get(),
            'orders' => $allOrders,
            'myOrders' => Order::with(['diningTable', 'items.dish', 'waiter'])->where('user_id', $user->id)->latest()->get(),
            'waiterReadyOrders' => $allOrders->where('status', 'ready')->values(),
            'waiterDeliveredOrders' => $allOrders->where('status', 'delivered')->take(12)->values(),
            'allWaiters' => $allWaiters,
            'availableWaiters' => $availableWaiters,
            'supplyAlerts' => $supplyAlerts,
            'users' => User::withCount('orders')->latest()->get(),
            'myReservedTable' => $myReservedTable,
            'qrModalTable' => $qrModalTable,
            'stats' => [
                'revenue' => Order::where('status', '!=', 'cancelled')->sum('total'),
                'orders_count' => $allOrders->count(),
                'pending_orders' => $allOrders->whereIn('status', ['pending', 'preparing'])->count(),
                'ready_orders_count' => $allOrders->where('status', 'ready')->count(),
                'delivered_orders_count' => $allOrders->where('status', 'delivered')->count(),
                'waiter_calls' => $allOrders->where('waiter_called', true)->count(),
                'available_waiters_count' => $availableWaiters->count(),
                'total_waiters_count' => $allWaiters->count(),
                'pending_supply_alerts' => $supplyAlerts->where('status', 'pending')->count(),
                'occupied_tables' => DiningTable::whereIn('status', ['reserved', 'occupied'])->count(),
                'total_tables' => DiningTable::count(),
                'dishes_count' => Dish::count(),
            ],
        ]);
    }
}

