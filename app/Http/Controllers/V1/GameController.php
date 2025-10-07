<?php

namespace App\Http\Controllers\V1;

use App\Actions\AddToHistoryAction;
use App\Actions\CalculateAction;
use App\Http\Controllers\Controller;
use App\Services\UserService;
use Illuminate\Contracts\Container\BindingResolutionException;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cache;

class GameController extends Controller
{
    /**
     * @throws BindingResolutionException
     */
    public function show(Request $request): View
    {
        $link = $request->route('link');
        $data = Cache::get("user_link:{$link}");
        $userService = App::make(UserService::class);
        $user = $userService->findById($data['user_id']);

        return view('pages.dashboard', compact('user', 'link'));
    }

    /**
     * @return RedirectResponse
     */
    public function imFeelingLucky(Request $request)
    {
        $result = (new CalculateAction)->handle();
        (new AddToHistoryAction)->handle($result, $request->route('link'));

        return redirect()
            ->route('dashboard', ['link' => $request->route('link')])
            ->with('result', $result);
    }

    public function getHistory(Request $request): RedirectResponse
    {
        $data = Cache::get("user_link:{$request->route('link')}");
        $history = Cache::get("user_history:{$data['user_id']}", []);

        return redirect()
            ->route('dashboard', ['link' => $request->route('link')])
            ->with('history', $history);
    }
}
