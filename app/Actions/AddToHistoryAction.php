<?php

namespace App\Actions;

use Illuminate\Support\Facades\Cache;

class AddToHistoryAction
{
    public function handle(array $result, string $link): void
    {
        $data = Cache::get("user_link:{$link}");
        $historyKey = "user_history:{$data['user_id']}";
        $history = Cache::get($historyKey, []);
        array_unshift($history, $result);
        $history = array_slice($history, 0, 3);
        Cache::put($historyKey, $history, now()->addDays(7));
    }
}
