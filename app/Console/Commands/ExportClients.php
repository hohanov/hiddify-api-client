<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class ExportClients extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'hiddify:export-clients';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Create markdown file with all clients
        // name - ```url``` 
        $clients = \App\Models\Client::all();
        $markdown = "";
        foreach ($clients as $client) {
            $markdown .= $client->name . " - \n```\n" . $client->url . "\n```\n\n";
        }
        Storage::disk('local')->put('clients.md', $markdown);    
        $this->info('The command was successful!');
    }
}
