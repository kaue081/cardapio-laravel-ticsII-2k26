<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\DiningTable;
use App\Models\DiningTablePhoto;
use App\Models\Dish;
use App\Models\DishFavorite;
use App\Models\DishReview;
use App\Models\Notice;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@cardapio.com'],
            [
                'name' => 'Administrador Master',
                'role' => 'admin',
                'phone' => '(11) 99999-0000',
                'password' => Hash::make('admin123'),
            ]
        );

        $client = User::updateOrCreate(
            ['email' => 'cliente@cardapio.com'],
            [
                'name' => 'Carlos Eduardo (Cliente)',
                'role' => 'client',
                'is_available' => true,
                'phone' => '(11) 98888-1111',
                'password' => Hash::make('cliente123'),
            ]
        );

        $client2 = User::updateOrCreate(
            ['email' => 'mariana@cardapio.com'],
            [
                'name' => 'Mariana Alves (Cliente)',
                'role' => 'client',
                'is_available' => true,
                'phone' => '(11) 98888-2222',
                'password' => Hash::make('cliente123'),
            ]
        );

        $client3 = User::updateOrCreate(
            ['email' => 'rafael@cardapio.com'],
            [
                'name' => 'Rafael Mendes (Cliente)',
                'role' => 'client',
                'is_available' => true,
                'phone' => '(11) 98888-3333',
                'password' => Hash::make('cliente123'),
            ]
        );

        $client4 = User::updateOrCreate(
            ['email' => 'beatriz@cardapio.com'],
            [
                'name' => 'Beatriz Rocha (Cliente)',
                'role' => 'client',
                'is_available' => true,
                'phone' => '(11) 98888-4444',
                'password' => Hash::make('cliente123'),
            ]
        );

        User::updateOrCreate(
            ['email' => 'cozinha1@cardapio.com'],
            [
                'name' => 'Chef Marcos (Cozinha 1)',
                'role' => 'kitchen',
                'is_available' => true,
                'phone' => '(11) 97777-1001',
                'password' => Hash::make('cozinha123'),
            ]
        );

        User::updateOrCreate(
            ['email' => 'cozinha2@cardapio.com'],
            [
                'name' => 'Chef Juliana (Cozinha 2)',
                'role' => 'kitchen',
                'is_available' => true,
                'phone' => '(11) 97777-1002',
                'password' => Hash::make('cozinha123'),
            ]
        );

        User::updateOrCreate(
            ['email' => 'garcom1@cardapio.com'],
            [
                'name' => 'Lucas Silva (Garçom 1)',
                'role' => 'waiter',
                'is_available' => true,
                'phone' => '(11) 96666-2001',
                'password' => Hash::make('garcom123'),
            ]
        );

        User::updateOrCreate(
            ['email' => 'garcom2@cardapio.com'],
            [
                'name' => 'Fernanda Costa (Garçom 2)',
                'role' => 'waiter',
                'is_available' => true,
                'phone' => '(11) 96666-2002',
                'password' => Hash::make('garcom123'),
            ]
        );

        $categories = [
            [
                'name' => 'Cafés & Espresso',
                'slug' => 'cafes-espresso',
                'icon' => 'coffee',
                'description' => 'Grãos 100% arábica selecionados e bebidas quentes artesanais',
                'active' => true,
            ],
            [
                'name' => 'Frappuccinos & Gelados',
                'slug' => 'frappuccinos-gelados',
                'icon' => 'cup-soda',
                'description' => 'Bebidas geladas batidas com chantilly artesanal e caldas especiais',
                'active' => true,
            ],
            [
                'name' => 'Pratos & Brunch',
                'slug' => 'pratos-brunch',
                'icon' => 'utensils',
                'description' => 'Pratos executivos, toasts, massas e refeições completas',
                'active' => true,
            ],
            [
                'name' => 'Padaria & Sobremesas',
                'slug' => 'padaria-sobremesas',
                'icon' => 'croissant',
                'description' => 'Croissants folhados, tortas, muffins e doces finos',
                'active' => true,
            ],
        ];

        $catModels = [];
        foreach ($categories as $cat) {
            $catModels[$cat['slug']] = Category::updateOrCreate(['slug' => $cat['slug']], $cat);
        }

        $dishes = [
            [
                'category_id' => $catModels['cafes-espresso']->id,
                'name' => 'Caramel Macchiato Reserve',
                'description' => 'Leite vaporizado aveludado manchado com espresso encorpado, toque de baunilha e calda artesanal de caramelo.',
                'price' => 22.90,
                'prep_time' => 5,
                'image_url' => 'https://images.unsplash.com/photo-1485808191679-5f86510681a2?auto=format&fit=crop&w=600&q=80',
                'tags' => 'Mais Pedido, Quente',
                'featured' => true,
                'available' => true,
            ],
            [
                'category_id' => $catModels['cafes-espresso']->id,
                'name' => 'Matcha Green Tea Latte',
                'description' => 'Chá verde Matcha cerimonial japonês batido com leite cremoso vaporizado e leve toque adocicado.',
                'price' => 24.50,
                'prep_time' => 6,
                'image_url' => 'https://images.unsplash.com/photo-1515823662972-da6a2e4d3002?auto=format&fit=crop&w=600&q=80',
                'tags' => 'Antioxidante, Vegano Opcional',
                'featured' => true,
                'available' => true,
            ],
            [
                'category_id' => $catModels['frappuccinos-gelados']->id,
                'name' => 'Java Chip Frappuccino Emerald',
                'description' => 'Café batido com gelo, calda de mocha, gotas de chocolate belga e cobertura generosa de chantilly.',
                'price' => 27.90,
                'prep_time' => 8,
                'image_url' => 'https://images.unsplash.com/photo-1572490122747-3968b75cc699?auto=format&fit=crop&w=600&q=80',
                'tags' => 'Gelado, Destaque da Casa',
                'featured' => true,
                'available' => true,
            ],
            [
                'category_id' => $catModels['frappuccinos-gelados']->id,
                'name' => 'Cold Brew Vanilla Sweet Cream',
                'description' => 'Café extraído a frio por 20 horas servido com gelo e finalizado com creme doce de baunilha.',
                'price' => 21.00,
                'prep_time' => 4,
                'image_url' => 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?auto=format&fit=crop&w=600&q=80',
                'tags' => 'Artesanal, Baixa Caloria',
                'featured' => false,
                'available' => true,
            ],
            [
                'category_id' => $catModels['pratos-brunch']->id,
                'name' => 'Avocado Toast & Ovos Pochê',
                'description' => 'Pão rústico de fermentação natural grelhado, pasta de avocado temperada, dois ovos pochê e sementes tostadas.',
                'price' => 38.90,
                'prep_time' => 15,
                'image_url' => 'https://images.unsplash.com/photo-1525351484163-7529414344d8?auto=format&fit=crop&w=600&q=80',
                'tags' => 'Brunch, Saudável',
                'featured' => true,
                'available' => true,
            ],
            [
                'category_id' => $catModels['pratos-brunch']->id,
                'name' => 'Fettuccine ao Pesto Esmeralda & Burrata',
                'description' => 'Massa fresca artesanal envolvida em pesto de manjericão orgânico, nozes, azeite trufado e burrata cremosa inteira.',
                'price' => 64.90,
                'prep_time' => 22,
                'image_url' => 'https://images.unsplash.com/photo-1473093295043-cdd812d0e601?auto=format&fit=crop&w=600&q=80',
                'tags' => 'Chef Especial, Vegetariano',
                'featured' => true,
                'available' => true,
            ],
            [
                'category_id' => $catModels['pratos-brunch']->id,
                'name' => 'Sanduíche Ciabatta Caprese & Presunto Parma',
                'description' => 'Ciabatta crocante com muçarela de búfala, presunto de parma, tomate confit e redução de balsâmico.',
                'price' => 42.00,
                'prep_time' => 12,
                'image_url' => 'https://images.unsplash.com/photo-1528735602780-2552fd46c7af?auto=format&fit=crop&w=600&q=80',
                'tags' => 'Artesanal, Almoço',
                'featured' => false,
                'available' => true,
            ],
            [
                'category_id' => $catModels['padaria-sobremesas']->id,
                'name' => 'Croissant Amanteigado de Pistache',
                'description' => 'Croissant francês folhado na hora, recheado com ganache cremosa de pistache iraniano e lâminas tostadas.',
                'price' => 26.90,
                'prep_time' => 7,
                'image_url' => 'https://images.unsplash.com/photo-1555507036-ab1f4038808a?auto=format&fit=crop&w=600&q=80',
                'tags' => 'Novidade, Favorito',
                'featured' => true,
                'available' => true,
            ],
            [
                'category_id' => $catModels['padaria-sobremesas']->id,
                'name' => 'New York Cheesecake de Frutas Vermelhas',
                'description' => 'Cheesecake clássico assado lentamente sobre base de biscoito amanteigado com calda rústica de amora e framboesa.',
                'price' => 29.50,
                'prep_time' => 5,
                'image_url' => 'https://images.unsplash.com/photo-1533134242443-d4fd215305ad?auto=format&fit=crop&w=600&q=80',
                'tags' => 'Sobremesa, Clássico',
                'featured' => false,
                'available' => true,
            ],
        ];

        foreach ($dishes as $dish) {
            Dish::updateOrCreate(['name' => $dish['name']], $dish);
        }

        $tables = [
            [
                'number' => 1,
                'name' => 'Mesa 01 • Varanda Botânica',
                'capacity' => 2,
                'location' => 'Setor A - Varanda Externa (Próximo à Entrada)',
                'location_reference' => 'Logo após passar pela porta principal de vidro, vire à direita em direção ao jardim vertical. A mesa fica próxima às plantas e tomadas laterais.',
                'qr_token' => 'QR-CARDAPIO-M01-VARANDA',
                'status' => 'available',
                'photos' => [
                    ['url' => 'https://images.unsplash.com/photo-1554118811-1e0d58224f24?auto=format&fit=crop&w=800&q=80', 'caption' => 'Vista da Varanda Botânica próxima à entrada'],
                    ['url' => 'https://images.unsplash.com/photo-1445116572660-236099ec97a0?auto=format&fit=crop&w=800&q=80', 'caption' => 'Ambiente iluminado com plantas ao redor'],
                ],
            ],
            [
                'number' => 2,
                'name' => 'Mesa 02 • Salão Central',
                'capacity' => 4,
                'location' => 'Setor B - Salão Principal (Corredor Central)',
                'location_reference' => 'No centro do salão principal, alinhada com o lustre central e de frente para a vitrine de croissants.',
                'qr_token' => 'QR-CARDAPIO-M02-SALAO',
                'status' => 'available',
                'photos' => [
                    ['url' => 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=800&q=80', 'caption' => 'Salão Central com mesas de madeira'],
                ],
            ],
            [
                'number' => 3,
                'name' => 'Mesa 03 • Lounge Sofá Esmeralda',
                'capacity' => 6,
                'location' => 'Setor C - Lounge Conforto (Parede Verde)',
                'location_reference' => 'Ao fundo do salão à esquerda, junto ao sofá estofado verde-esmeralda e quadro botânico.',
                'qr_token' => 'QR-CARDAPIO-M03-LOUNGE',
                'status' => 'available',
                'photos' => [
                    ['url' => 'https://images.unsplash.com/photo-1559925393-8be0ec4767c8?auto=format&fit=crop&w=800&q=80', 'caption' => 'Área Lounge com sofás confortáveis'],
                ],
            ],
            [
                'number' => 4,
                'name' => 'Mesa 04 • Deck Jardim',
                'capacity' => 4,
                'location' => 'Setor A - Deck Coberto (Vista Jardim)',
                'location_reference' => 'Siga pelo corredor lateral direito até o deck coberto de madeira com vista para o jardim interno.',
                'qr_token' => 'QR-CARDAPIO-M04-DECK',
                'status' => 'available',
                'photos' => [
                    ['url' => 'https://images.unsplash.com/photo-1466978913421-dad2ebd01d17?auto=format&fit=crop&w=800&q=80', 'caption' => 'Deck coberto com vista aberta'],
                ],
            ],
            [
                'number' => 5,
                'name' => 'Mesa 05 • Cabine Executiva VIP',
                'capacity' => 8,
                'location' => 'Setor D - Mezanino Reservado (Tomadas + Som Ambiente)',
                'location_reference' => 'Suba a escada principal para o mezanino superior. Primeira cabine privativa à esquerda, equipada com tomadas USB.',
                'qr_token' => 'QR-CARDAPIO-M05-VIP',
                'status' => 'available',
                'photos' => [
                    ['url' => 'https://images.unsplash.com/photo-1521017432531-fbd92d768814?auto=format&fit=crop&w=800&q=80', 'caption' => 'Mezanino reservado para grupos e reuniões'],
                ],
            ],
            [
                'number' => 6,
                'name' => 'Mesa 06 • Balcão Barista Reserve',
                'capacity' => 2,
                'location' => 'Setor B - Frente à Máquina de Espresso',
                'location_reference' => 'Banquetas altas em frente à barra de cafés especiais, logo à direita do caixa.',
                'qr_token' => 'QR-CARDAPIO-M06-BARISTA',
                'status' => 'available',
                'photos' => [
                    ['url' => 'https://images.unsplash.com/photo-1501339847302-ac426a4a7cbb?auto=format&fit=crop&w=800&q=80', 'caption' => 'Balcão em frente à estação de espresso'],
                ],
            ],
        ];

        foreach ($tables as $t) {
            $photos = $t['photos'] ?? [];
            unset($t['photos']);
            $tableModel = DiningTable::updateOrCreate(['number' => $t['number']], $t);

            if ($tableModel->photos()->count() === 0) {
                foreach ($photos as $photo) {
                    DiningTablePhoto::create([
                        'dining_table_id' => $tableModel->id,
                        'photo_url' => $photo['url'],
                        'caption' => $photo['caption'],
                    ]);
                }
            }
        }

        $notices = [
            [
                'title' => '🌿 Semana Reserve: Croissant de Pistache + Caramel Macchiato',
                'content' => 'Peça o combo especial direto pela sua mesa reservada e ganhe preparo prioritário na nossa barra de café!',
                'type' => 'promo',
                'is_active' => true,
            ],
            [
                'title' => '📱 Como funciona o Atendimento por QR Code',
                'content' => 'Reserve sua mesa antes de pedir. O código QR exclusivo da sua mesa identifica sua localização exata para que o garçom leve seu pedido sem demora.',
                'type' => 'highlight',
                'is_active' => true,
            ],
            [
                'title' => '⏰ Horário Especial de Funcionamento',
                'content' => 'Atendimento presencial e reservas digitais todos os dias das 07h00 às 23h00 com Wi-Fi Fibra gratuito.',
                'type' => 'info',
                'is_active' => true,
            ],
        ];

        foreach ($notices as $notice) {
            Notice::updateOrCreate(['title' => $notice['title']], $notice);
        }

        // Seed de Comidas Favoritas e Avaliações com datas, anos e horários variados
        if (DishFavorite::count() === 0 && DishReview::count() === 0) {
            $dishMap = Dish::pluck('id', 'name');
            $today = now();
            $currentHour = (int) $today->format('H');

            $sampleFavorites = [
                [$client->id, 'Caramel Macchiato Reserve', $today->copy()->setTime($currentHour, 10)],
                [$client->id, 'Croissant Amanteigado de Pistache', $today->copy()->setTime($currentHour, 15)],
                [$client->id, 'Fettuccine ao Pesto Esmeralda & Burrata', $today->copy()->subDays(2)->setTime(12, 30)],
                [$client2->id, 'Caramel Macchiato Reserve', $today->copy()->setTime($currentHour, 22)],
                [$client2->id, 'Java Chip Frappuccino Emerald', $today->copy()->setTime(15, 45)],
                [$client2->id, 'Croissant Amanteigado de Pistache', $today->copy()->subDays(5)->setTime(9, 20)],
                [$client2->id, 'New York Cheesecake de Frutas Vermelhas', $today->copy()->subYear()->setTime(16, 10)],
                [$client3->id, 'Caramel Macchiato Reserve', $today->copy()->subDays(1)->setTime(9, 15)],
                [$client3->id, 'Fettuccine ao Pesto Esmeralda & Burrata', $today->copy()->setTime(12, 40)],
                [$client3->id, 'Avocado Toast & Ovos Pochê', $today->copy()->subYear()->setTime(10, 5)],
                [$client4->id, 'Croissant Amanteigado de Pistache', $today->copy()->setTime($currentHour, 35)],
                [$client4->id, 'Java Chip Frappuccino Emerald', $today->copy()->subDays(3)->setTime(15, 10)],
                [$client4->id, 'Matcha Green Tea Latte', $today->copy()->subYear()->setTime(14, 50)],
            ];

            foreach ($sampleFavorites as [$uid, $dName, $dt]) {
                if (isset($dishMap[$dName])) {
                    DishFavorite::create([
                        'user_id' => $uid,
                        'dish_id' => $dishMap[$dName],
                        'created_at' => $dt,
                        'updated_at' => $dt,
                    ]);
                }
            }

            $sampleReviews = [
                [$client->id, 'Caramel Macchiato Reserve', 5, 'Equilíbrio perfeito entre o espresso e o caramelo artesanal!', $today->copy()->setTime($currentHour, 12)],
                [$client->id, 'Croissant Amanteigado de Pistache', 5, 'Massa super folhada e recheio de pistache generoso.', $today->copy()->setTime($currentHour, 18)],
                [$client->id, 'Fettuccine ao Pesto Esmeralda & Burrata', 4, 'Burrata impecável e molho muito aromático.', $today->copy()->subDays(2)->setTime(12, 50)],
                [$client2->id, 'Caramel Macchiato Reserve', 5, 'Meu café favorito da casa, sempre chega quentinho na mesa.', $today->copy()->setTime($currentHour, 28)],
                [$client2->id, 'Java Chip Frappuccino Emerald', 5, 'Refrescante e com bastante gotas de chocolate belga!', $today->copy()->setTime(15, 50)],
                [$client2->id, 'New York Cheesecake de Frutas Vermelhas', 4, 'Calda rústica deliciosa, doce na medida certa.', $today->copy()->subYear()->setTime(16, 25)],
                [$client3->id, 'Fettuccine ao Pesto Esmeralda & Burrata', 5, 'Prato digno de restaurante premiado, recomendo demais.', $today->copy()->setTime(13, 5)],
                [$client3->id, 'Avocado Toast & Ovos Pochê', 4, 'Ótima opção para brunch, ovos no ponto exato.', $today->copy()->subYear()->setTime(10, 20)],
                [$client4->id, 'Croissant Amanteigado de Pistache', 5, 'O melhor croissant que já provei!', $today->copy()->setTime($currentHour, 40)],
                [$client4->id, 'Matcha Green Tea Latte', 4, 'Matcha autêntico e bem cremoso.', $today->copy()->subDays(1)->setTime(9, 45)],
                [$client4->id, 'Sanduíche Ciabatta Caprese & Presunto Parma', 5, 'Ciabatta crocante e ingredientes super frescos.', $today->copy()->subDays(3)->setTime(19, 15)],
            ];

            foreach ($sampleReviews as [$uid, $dName, $stars, $comment, $dt]) {
                if (isset($dishMap[$dName])) {
                    DishReview::create([
                        'user_id' => $uid,
                        'dish_id' => $dishMap[$dName],
                        'rating' => $stars,
                        'comment' => $comment,
                        'created_at' => $dt,
                        'updated_at' => $dt,
                    ]);
                }
            }
        }
    }
}
