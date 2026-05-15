<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Auth;

abstract class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    protected function currentUser()
    {
        return Auth::user();
    }

    protected function isAdmin()
    {
        return $this->currentUser()?->role === 'admin';
    }

    protected function isTeacher()
    {
        return $this->currentUser()?->role === 'teacher';
    }

    protected function isStudent()
    {
        return $this->currentUser()?->role === 'student';
    }

    protected function isParent()
    {
        return $this->currentUser()?->role === 'parent';
    }

    protected function respondSuccess($message = 'Operation successful', $data = null)
    {
        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'data' => $data,
            ]);
        }

        return redirect()->back()->with('success', $message);
    }

    protected function respondError($message = 'Operation failed', $status = 422)
    {
        if (request()->expectsJson()) {
            return response()->json([
                'success' => false,
                'message' => $message,
            ], $status);
        }

        return redirect()->back()->with('error', $message)->withInput();
    }

    protected function respondUnauthorized($message = 'Unauthorized')
    {
        if (request()->expectsJson()) {
            return response()->json([
                'success' => false,
                'message' => $message,
            ], 401);
        }

        abort(403, $message);
    }

    protected function sanitizeInput($input)
    {
        if (is_array($input)) {
            return array_map([$this, 'sanitizeInput'], $input);
        }

        return strip_tags(trim($input));
    }
}
