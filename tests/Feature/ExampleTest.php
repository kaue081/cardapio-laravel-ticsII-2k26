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
}
