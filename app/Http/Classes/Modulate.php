<?php

namespace App\Http\Classes;

use Illuminate\Support\Facades\URL;

abstract class Modulate
{
    /**
     * Links sent via email by the backend should be modulated 
     * and redirected to the Single Page Application (SPA) for the app.
     *
     * @param string $route
     * @param array $params
     * @return string
     */
    static public function signedLink(?string $route, ?array $params): string
    {
        $backendBase = rtrim(URL::to('/'), '/');
        $spaBase     = rtrim(config('app.client_url'), '/');

        $signed = URL::temporarySignedRoute(
            $route,
            now()->addMinutes(10800),
            $params
        );

        return preg_replace(
            '#^' . preg_quote($backendBase, '#') . '#',
            $spaBase,
            $signed
        );
    }


    /**
     * Sanitize link
     *
     * @param string|null $rawPath
     * @return string|null
     */
    static public function sanitizeLink(?string $rawPath): ?string
    {
        if (empty($rawPath)) {
            return null;
        }

        // Normalize the input, remove unwanted prefixes
        $string = preg_replace('/^.*?(https?:\/\/|www\.)/i', '', $rawPath);
        // $string = preg_replace('/^www\./i', '', $string);

        // Prepend https:// if missing
        $string = 'https://' . ltrim($string, '/');

        // Validate the sanitized URL
        return filter_var($string, FILTER_VALIDATE_URL) ?: null;
    }
}
