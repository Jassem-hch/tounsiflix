<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Telegram\Bot\Api;

class TestTelegramBot extends Command
{
    protected $signature = 'telegram:test';
    protected $description = 'Test Telegram Bot';

    public function handle()
    {
        $telegram = new Api(env('TELEGRAM_BOT_TOKEN'));

        // Test 1: Get bot info
        $response = $telegram->getMe();
        $this->info('Bot Info:');
        $this->line('Username: ' . $response->getUsername());
        $this->line('Name: ' . $response->getFirstName());

        // Test 2: Send test message
        $telegram->sendMessage([
            'chat_id' => 'YOUR_CHAT_ID', // Remplacez par votre chat ID
            'text' => '✅ Bot Tounsiflix est opérationnel!',
        ]);

        $this->info('✅ Bot testé avec succès!');

        return 0;
    }
}
