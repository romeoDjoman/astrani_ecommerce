<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class ClearFilamentCache extends Command
{
    protected $signature = 'app:clear-all';
    protected $description = 'Clear all caches for Filament and Laravel';

    public function handle()
    {
        $this->call('optimize:clear');
        $this->info('All caches cleared.');
    }
}
