<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\TelegramFilmBotService;

class TelegramController extends Controller
{
    protected $telegramService;

    public function __construct(TelegramFilmBotService $telegramService)
    {
        $this->telegramService = $telegramService;
    }

    /**
     * Webhook pour recevoir les messages Telegram
     */
    public function webhook(Request $request)
    {
        return $this->telegramService->handleWebhook($request->all());
    }

    /**
     * Interface d'administration du bot
     */
    public function dashboard()
    {
        $stats = $this->telegramService->getBotStats();

        return view('telegram.dashboard', [
            'stats' => $stats,
            'pageTitle' => 'Dashboard Bot Telegram'
        ]);
    }
}
