<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Inertia\Response;

class PendingActivationController extends Controller
{
    public function __invoke(): Response
    {
        return Inertia::render('tenant/PendingActivation');
    }
}
