<?php

namespace Tests\Feature;

use App\Livewire\AdminPanel;
use App\Livewire\HomePage;
use App\Models\DiningTable;
use App\Models\Dish;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_renders_and_allows_client_registration(): void
    {
        $this->seed();

        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('CARDAPIO');

        Livewire::test(HomePage::class)
            ->call('switchMode', 'register')
            ->set('email', 'novocliente@cardapio.com')
            ->set('password', '123456')
            ->call('authenticate')
            ->assertRedirect(route('painel'));

        $this->assertDatabaseHas('users', [
            'email' => 'novocliente@cardapio.com',
            'role' => 'client',
        ]);
    }

    public function test_client_can_reserve_table_with_qr_code_and_place_order(): void
    {
        $this->seed();

        $client = User::where('email', 'cliente@cardapio.com')->first();
        $table = DiningTable::first();
        $dish = Dish::first();

        Livewire::actingAs($client)
            ->test(AdminPanel::class)
            ->call('reserveTable', $table->id)
            ->call('addToCart', $dish->id)
            ->call('placeOrder');

        $this->assertDatabaseHas('dining_tables', [
            'id' => $table->id,
            'reserved_by_user_id' => $client->id,
            'status' => 'occupied',
        ]);

        $this->assertDatabaseHas('orders', [
            'user_id' => $client->id,
            'dining_table_id' => $table->id,
        ]);
    }

    public function test_admin_can_perform_crud_operations(): void
    {
        $this->seed();

        $admin = User::where('email', 'admin@cardapio.com')->first();

        Livewire::actingAs($admin)
            ->test(AdminPanel::class)
            ->set('noticeTitle', 'Promoção Teste Admin')
            ->set('noticeContent', '20% de desconto na mesa reservada')
            ->set('noticeType', 'promo')
            ->call('saveNotice');

        $this->assertDatabaseHas('notices', [
            'title' => 'Promoção Teste Admin',
        ]);
    }

    public function test_seeder_creates_two_kitchen_and_two_waiter_accounts(): void
    {
        $this->seed();

        $this->assertEquals(2, User::where('role', 'kitchen')->count());
        $this->assertEquals(2, User::where('role', 'waiter')->count());
    }

    public function test_kitchen_and_waiter_full_order_and_supply_alert_workflow(): void
    {
        $this->seed();

        $client = User::where('email', 'cliente@cardapio.com')->first();
        $kitchen = User::where('email', 'cozinha1@cardapio.com')->first();
        $waiter1 = User::where('email', 'garcom1@cardapio.com')->first();
        $waiter2 = User::where('email', 'garcom2@cardapio.com')->first();
        $admin = User::where('email', 'admin@cardapio.com')->first();
        $table = DiningTable::first();
        $dish = Dish::first();

        // Cliente reserva mesa e faz pedido
        Livewire::actingAs($client)
            ->test(AdminPanel::class)
            ->call('reserveTable', $table->id)
            ->call('addToCart', $dish->id)
            ->call('placeOrder');

        $order = \App\Models\Order::first();

        // Cozinha visualiza painel, envia alerta de falta de utensílios ao Admin e avisa entrega
        Livewire::actingAs($kitchen)
            ->test(AdminPanel::class)
            ->assertSet('activeTab', 'kitchen_view')
            ->assertSee($table->name)
            ->assertSee($client->name)
            ->set('supplyOrderId', $order->id)
            ->set('supplyItemName', 'Pratos fundos e talheres')
            ->set('supplyNotes', 'Estoque zerado na cozinha')
            ->call('sendSupplyAlert')
            ->call('notifyOrderReadyForDelivery', $order->id);

        $this->assertDatabaseHas('kitchen_supply_alerts', [
            'user_id' => $kitchen->id,
            'order_id' => $order->id,
            'item_name' => 'Pratos fundos e talheres',
            'status' => 'pending',
        ]);

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'ready',
            'delivery_notified' => true,
        ]);

        // Cliente visualiza que seu pedido será entregue
        Livewire::actingAs($client)
            ->test(AdminPanel::class)
            ->call('switchClientTab', 'my_orders')
            ->assertSee('Seu pedido está pronto e será entregue na Mesa #' . $table->number);

        // Garçom 1 informa que não está disponível para esta entrega
        Livewire::actingAs($waiter1)
            ->test(AdminPanel::class)
            ->assertSet('activeTab', 'waiter_view')
            ->assertSee('Vou Entregar')
            ->assertSee('Não Vou Entregar')
            ->assertSee($dish->prep_time . ' min')
            ->call('declineDelivery', $order->id)
            ->call('toggleWaiterAvailability')
            ->assertSee('Você está com o status Indisponível')
            ->assertDontSee('Vou Entregar');

        $this->assertDatabaseHas('order_waiter_declines', [
            'order_id' => $order->id,
            'user_id' => $waiter1->id,
        ]);

        // Garçom 2 escolhe entregar e conclui a entrega
        Livewire::actingAs($waiter2)
            ->test(AdminPanel::class)
            ->call('acceptDelivery', $order->id)
            ->assertSee('Concluir Entrega')
            ->call('completeDelivery', $order->id);

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'delivered',
            'waiter_id' => $waiter2->id,
        ]);

        // Admin resolve o alerta de utensílio em falta e não vê botões de troca de visão no topo
        $alert = \App\Models\KitchenSupplyAlert::first();
        Livewire::actingAs($admin)
            ->test(AdminPanel::class)
            ->assertDontSee('Visão do Cliente')
            ->call('resolveSupplyAlert', $alert->id);

        $this->assertDatabaseHas('kitchen_supply_alerts', [
            'id' => $alert->id,
            'status' => 'resolved',
        ]);
    }

    public function test_external_qr_table_page_is_public_and_admin_manages_photos(): void
    {
        $this->seed();

        $table = DiningTable::first();
        $admin = User::where('email', 'admin@cardapio.com')->first();
        $client = User::where('email', 'cliente@cardapio.com')->first();

        // Cliente/visitante acessa a página externa do QR Code mesmo antes de reservar ou logar
        $response = $this->get(route('mesa.show', $table->qr_token));
        $response->assertStatus(200);
        $response->assertSee($table->name);
        $response->assertSee($table->location_reference);

        // Admin adiciona, edita e deleta foto da mesa
        Livewire::actingAs($admin)
            ->test(AdminPanel::class)
            ->call('selectTableForPhotos', $table->id)
            ->set('photoUrl', 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?w=800')
            ->set('photoCaption', 'Foto adicionada pelo Admin')
            ->call('saveTablePhoto');

        $photo = \App\Models\DiningTablePhoto::where('caption', 'Foto adicionada pelo Admin')->first();
        $this->assertNotNull($photo);

        Livewire::actingAs($admin)
            ->test(AdminPanel::class)
            ->call('editTablePhoto', $photo->id)
            ->set('photoCaption', 'Foto editada pelo Admin')
            ->call('saveTablePhoto');

        $this->assertDatabaseHas('dining_table_photos', [
            'id' => $photo->id,
            'caption' => 'Foto editada pelo Admin',
        ]);

        // Cliente não pode adicionar ou deletar fotos
        Livewire::actingAs($client)
            ->test(AdminPanel::class)
            ->call('deleteTablePhoto', $photo->id);

        $this->assertDatabaseHas('dining_table_photos', [
            'id' => $photo->id,
        ]);

        // Admin deleta a foto
        Livewire::actingAs($admin)
            ->test(AdminPanel::class)
            ->call('deleteTablePhoto', $photo->id);

        $this->assertDatabaseMissing('dining_table_photos', [
            'id' => $photo->id,
        ]);
    }
}
