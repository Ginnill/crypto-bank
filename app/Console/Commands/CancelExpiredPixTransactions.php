<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Transaction;

class CancelExpiredPixTransactions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:cancel-expired-pix-transactions';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Cancela transações Pix pendentes com mais de 5 minutos';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $count = Transaction::where('status', 'pending')
            ->where('coin', 'BRL')
            ->where('created_at', '<', now()->subMinutes(5))
            ->update(['status' => 'canceled']);

        $this->info("Transações Pix canceladas: $count");
    }
}
