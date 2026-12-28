<?php

namespace App\Http\Controllers;

use App\Models\TeamInvitation;
use Illuminate\Contracts\Support\Responsable;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Laravel\Fortify\Contracts\CreatesNewUsers;
use Laravel\Fortify\Http\Controllers\AuthenticatedSessionController;
use Laravel\Fortify\Http\Controllers\RegisteredUserController;
use Laravel\Fortify\Http\Requests\LoginRequest;
use Symfony\Component\HttpFoundation\Response;

class AuthController extends Controller
{
    public function showLogin(Request $request): View
    {
        return view('auth.login', [
            'teamInvitation' => $this->teamInvitation($request),
        ]);
    }

    public function login(LoginRequest $request): Response
    {
        return app(AuthenticatedSessionController::class)->store($request);
    }

    public function showRegister(Request $request): View
    {
        return view('auth.register', [
            'teamInvitation' => $this->teamInvitation($request),
        ]);
    }

    public function register(Request $request, CreatesNewUsers $creator): Responsable
    {
        return app(RegisteredUserController::class)->store($request, $creator);
    }

    public function logout(Request $request): Responsable
    {
        return app(AuthenticatedSessionController::class)->destroy($request);
    }

    private function teamInvitation(Request $request): ?array
    {
        $code = $request->query('invitation');

        if (! is_string($code)) {
            return null;
        }

        $invitation = TeamInvitation::query()
            ->with('team')
            ->where('code', $code)
            ->whereNull('accepted_at')
            ->where(fn ($query) => $query
                ->whereNull('expires_at')
                ->orWhere('expires_at', '>=', now()))
            ->first();

        if (! $invitation) {
            return null;
        }

        return [
            'code' => $invitation->code,
            'teamName' => $invitation->team->name,
        ];
    }
}
