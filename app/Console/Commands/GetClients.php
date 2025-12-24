<?php

namespace App\Console\Commands;

use App\Models\Client;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GetClients extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'hiddify:get-clients';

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
        $url = env('HIDDIFY_API_URL') . 'user';
        $response = Http::retry(3, 2000)
            ->withHeader('Hiddify-API-Key', env('HIDDIFY_API_TOKEN'))
            ->acceptJson()
            ->get($url);

        if ($response->failed()) {
            Log::error('Failed to fetch clients from API: ', [
                'url' => $url,
                'response' => $response->json(),
            ]);
            $this->fail('Failed to fetch clients from API: ' . $response->json());
        }
        $clients = $response->json();
        foreach ($clients as $client) {
            Client::create(
                [
                    'name' => $client['name'],
                    'uuid' => $client['uuid'],
                ]
            );
        }
        $this->info('The command was successful!');
    }
}
