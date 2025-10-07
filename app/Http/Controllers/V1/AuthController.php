<?php

namespace App\Http\Controllers\V1;

use App\Actions\GenerateLinkAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserRequest;
use App\Services\UserService;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;

class AuthController extends Controller
{
    public function __construct(
        protected GenerateLinkAction $generateLinkAction,
        protected UserService $userService,
    ) {}

    public function showRegisterForm(): View
    {
        return view('pages.auth.register');
    }

    /**
     * @return Factory|View|\Illuminate\View\View
     */
    public function register(StoreUserRequest $request)
    {
        $user = $this->userService->store($request->validated());
        $link = $this->generateLinkAction->handle($user);

        return view('pages.auth.register', compact('link'));
    }
}
