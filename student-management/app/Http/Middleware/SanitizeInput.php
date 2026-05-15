<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SanitizeInput
{
    public function handle(Request $request, Closure $next): Response
    {
        $sanitizeFields = ['name', 'title', 'description', 'remarks', 'address'];

        foreach ($sanitizeFields as $field) {
            if ($request->has($field)) {
                $value = $request->$field;
                if (is_string($value)) {
                    $request->merge([$field => strip_tags(trim($value))]);
                }
            }
        }

        return $next($request);
    }
}
