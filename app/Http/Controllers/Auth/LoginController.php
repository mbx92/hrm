<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\MessageBag;
use Inertia\Inertia;
use Laravel\Fortify\Features;
use Symfony\Component\HttpFoundation\Response;

class LoginController extends Controller
{
    public function store(Request $request): Response
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $attempt = Auth::attempt(
            $request->only('email', 'password'),
            $request->boolean('remember'),
        );

        if (! $attempt) {
            return Inertia::render('auth/Login', [
                'canResetPassword' => Features::enabled(Features::resetPasswords()),
                'status' => null,
            ])
                ->with('errors', new MessageBag([
                    'email' => trans('auth.failed'),
                ]))
                ->toResponse($request)
                ->setStatusCode(401);
        }

        $request->session()->regenerate();

        return redirect()->intended('/dashboard');
    }
}
