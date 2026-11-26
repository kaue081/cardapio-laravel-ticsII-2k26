<?php

namespace App\Livewire;

use App\Models\DiningTable;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('CARDAPIO • Localização & Fotos da Mesa')]
class TableLocationPage extends Component
{
    public DiningTable $table;

    public function mount(string $token): void
    {
        $this->table = DiningTable::with(['photos', 'reservedBy'])
            ->where('qr_token', $token)
            ->firstOrFail();
    }

    public function render()
    {
        return view('livewire.table-location-page');
    }
}
