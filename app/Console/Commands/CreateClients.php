<?php

namespace App\Console\Commands;

use App\Models\Client;
use Illuminate\Console\Command;

class CreateClients extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'hiddify:create-clients {prefix} {count}';

    /**
     * The console command description.
     *
     * @var string
     */
    // protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $prefix = $this->argument('prefix');
        $count = $this->argument('count');
        for ($i = 0; $i <= $count - 1; $i++) {
            $name = $prefix . sprintf("%02d", $i);
            if (Client::where('name', $name)->doesntExist()) {
                Client::create(['name' => $name]);
            }
        }
        $this->info('The command was successful!');
    }
}
