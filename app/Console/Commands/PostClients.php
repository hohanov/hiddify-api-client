<?php

namespace App\Console\Commands;

use App\Models\Client;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Log;

class PostClients extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'hiddify:post-clients';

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
        Client::whereNull('uuid')->get()->each(function ($client) use ($url) {
            $response = Http::retry(3, 2000)
                ->withHeader('Hiddify-API-Key', env('HIDDIFY_API_TOKEN'))
                ->acceptJson()
                ->post($url, [
                    'name' => $client->name,
                    'usage_limit_GB' => 3000.0,
                    'package_days' => 3650,
                ]);
            if ($response->failed()) {
                Log::error('Failed to create client through API: ', [
                    'url' => $url,
                    'response' => $response->json(),
                ]);
                $this->fail('Failed to create client through API: ' . $response->json());
            }
            $client->update([
                'uuid' => $response->json()['uuid'],
            ]);
            $this->info('Client ' . $client->name . ' created');
            sleep(2);
        });
        $this->info('The command was successful!');
    }
}
