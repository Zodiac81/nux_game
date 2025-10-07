<?php

namespace App\Actions;

use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class GenerateLinkAction
{
    public function handle(User $user): string
    {
        $token = Str::random(40);

        Cache::put("user_link:{$token}", ['user_id' => $user->id], now()->addDays(7));

        return config('app.url').'/lucky-game/'.$token;
    }
}
