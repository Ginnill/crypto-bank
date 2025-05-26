<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Number;

class Transaction extends Component
{
    use WithPagination;

    public $type = '', $date = '', $all = true, $count = 10, $totalBalance = 0;

    public function mount()
    {
        $this->totalBalance = Number::format(Auth::user()->totalBalance->balance ?? 0, precision: 2, locale: 'pt_br');
    }

    public function updateType($type)
    {
        $this->type = $type;
        $this->all = false;
        $this->resetPage(); // reseta paginação ao filtrar
    }

    public function updateDate($date)
    {
        $this->date = $date;
        $this->all = false;
        $this->resetPage();
    }

    public function resetFilters()
    {
        $this->type = '';
        $this->date = '';
        $this->all = true;
        $this->resetPage();
    }


    // Formatando valores
    public function formatAmount($value)
    {
        return Number::format($value, precision: 2, locale: 'pt-br');
    }

    public function updateCount($count)
    {
        $this->count += $count;
        // $this->resetPage();
    }

    public function placeholder(array $params = [])
    {
        return view('livewire.placeholder.skeleton', $params);
    }

    public function render()
    {
        $transactions =
            Auth::user()->transactions()
            ->where('status', 'completed')
            ->when($this->type, fn($q) => $q->where('transaction_type', $this->type))
            ->when($this->date === 'week', fn($q) => $q->where('updated_at', '>=', now()->subWeek()))
            ->when($this->date === 'month', fn($q) => $q->where('updated_at', '>=', now()->subMonth()))
            ->paginate($this->count);

        return view('livewire.transaction', ['transactions' => $transactions]);
    }
}
