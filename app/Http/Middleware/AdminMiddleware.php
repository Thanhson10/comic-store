<?php

namespace App\Http\Middleware;
use App\Http\Controllers\Controller;
use Closure;
use Illuminate\Http\Request;

class AdminMiddleware extends Controller
{
    public function handle(Request $request, Closure $next)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        if (auth()->user()->role !== 'admin') {
            abort(403, 'Bạn không có quyền truy cập trang admin');
        }

        return $next($request);
    }
}