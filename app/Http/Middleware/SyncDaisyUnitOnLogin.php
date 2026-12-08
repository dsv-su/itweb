<?php

namespace App\Http\Middleware;

use App\Services\Daisy\UpdateUnitfromDaisy;
use Closure;
use Exception;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Response;

class SyncDaisyUnitOnLogin
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (!$request->routeIs('shibboleth-authenticate') || !$response instanceof RedirectResponse) {
            return $response;
        }

        $user = $request->user();
        if ($user === null) {
            return $response;
        }

        try {
            // Shibboleth updates existing users through a separate model instance.
            $user->refresh();
            app(UpdateUnitfromDaisy::class)->dsvUnit($request);
        } catch (Exception $exception) {
            report($exception);
        }

        return $response;
    }
}
