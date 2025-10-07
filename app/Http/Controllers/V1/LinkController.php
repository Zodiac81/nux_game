<?php

namespace App\Http\Controllers\V1;

use App\Actions\GenerateLinkAction;
use App\Http\Controllers\Controller;
use App\Services\UserService;
use Illuminate\Contracts\Container\BindingResolutionException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cache;

class LinkController extends Controller
{
    /**
     * @return RedirectResponse|Redirector
     *
     * @throws BindingResolutionException
     */
    public function regenerate(Request $request)
    {
        $data = Cache::get("user_link:{$request->route('link')}");
        $userService = App::make(UserService::class);

        if (! $user = $userService->findById($data['user_id'])) {
            abort(404, 'User not found');
        }

        $newLink = (new GenerateLinkAction)->handle($user);

        Cache::forget("user_link:{$request->route('link')}");

        return redirect($newLink)
            ->with([
                'message' => 'Link successfully regenerated',
            ]);
    }

    /**
     * @return RedirectResponse|Redirector
     */
    public function deactivate(Request $request)
    {
        Cache::forget("user_link:{$request->route('link')}");

        return redirect('/');
    }
}
